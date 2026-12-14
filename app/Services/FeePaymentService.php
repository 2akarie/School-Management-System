<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\StudentFee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class FeePaymentService
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Process a student fee payment with double-entry accounting integration.
     */
    public function processPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $studentFee = StudentFee::with('feeType')->findOrFail($data['student_fee_id']);
            $amount = (float)$data['amount'];

            if ($amount <= 0) {
                throw new InvalidArgumentException('Payment amount must be greater than zero.');
            }

            if ($amount > (float)$studentFee->due_amount) {
                throw new InvalidArgumentException('Payment amount exceeds remaining fee due balance.');
            }

            $paymentMethod = PaymentMethod::findOrFail($data['payment_method_id']);
            $receiptNumber = $data['receipt_number'] ?? $this->generateReceiptNumber();
            $paymentDate = $data['payment_date'] ?? now()->toDateString();

            // Asset Account (Cash / Bank / Mobile Money)
            $assetAccountId = $paymentMethod->account_id;
            if (!$assetAccountId) {
                $defaultCash = ChartOfAccount::where('code', '1010')->first();
                $assetAccountId = $defaultCash?->id ?? ChartOfAccount::where('type', 'asset')->firstOrFail()->id;
            }

            // Revenue Account (Tuition / Registration Revenue)
            $revenueAccountId = $studentFee->feeType?->account_id;
            if (!$revenueAccountId) {
                $defaultRevenue = ChartOfAccount::where('code', '4010')->first();
                $revenueAccountId = $defaultRevenue?->id ?? ChartOfAccount::where('type', 'revenue')->firstOrFail()->id;
            }

            // Create Double-Entry Journal Transaction: Debit Asset, Credit Revenue
            $journalEntry = $this->accountingService->createAndPostJournalEntry([
                'entry_date' => $paymentDate,
                'reference' => $receiptNumber,
                'description' => "Student Fee Payment: {$studentFee->feeType?->name} for Student ID #{$studentFee->student_id}",
                'source_module' => 'fee_payment',
                'lines' => [
                    [
                        'account_id' => $assetAccountId,
                        'debit' => $amount,
                        'credit' => 0.00,
                        'memo' => "Received fee payment via {$paymentMethod->name}",
                        'reference_type' => StudentFee::class,
                        'reference_id' => $studentFee->id,
                    ],
                    [
                        'account_id' => $revenueAccountId,
                        'debit' => 0.00,
                        'credit' => $amount,
                        'memo' => "Recognized fee revenue",
                        'reference_type' => StudentFee::class,
                        'reference_id' => $studentFee->id,
                    ],
                ],
            ]);

            // Update Student Fee balance
            $newPaidAmount = (float)$studentFee->paid_amount + $amount;
            $newDueAmount = (float)$studentFee->due_amount - $amount;
            $newStatus = $newDueAmount <= 0.001 ? 'paid' : 'partial';

            $studentFee->update([
                'paid_amount' => $newPaidAmount,
                'due_amount' => max(0, $newDueAmount),
                'status' => $newStatus,
            ]);

            // Create Payment record
            $payment = Payment::create([
                'receipt_number' => $receiptNumber,
                'student_id' => $studentFee->student_id,
                'student_fee_id' => $studentFee->id,
                'amount' => $amount,
                'payment_method_id' => $paymentMethod->id,
                'account_id' => $assetAccountId,
                'payment_date' => $paymentDate,
                'reference_number' => $data['reference_number'] ?? null,
                'description' => $data['description'] ?? 'Student fee payment',
                'received_by' => Auth::id(),
                'status' => 'completed',
                'journal_entry_id' => $journalEntry->id,
            ]);

            AuditLogService::log(
                action: 'payment_processed',
                module: 'fee_payment',
                recordType: Payment::class,
                recordId: (string)$payment->id,
                newValues: [
                    'receipt_number' => $receiptNumber,
                    'amount' => $amount,
                    'student_id' => $studentFee->student_id,
                ]
            );

            return $payment;
        }
    );
    }

    /**
     * Void a payment and reverse financial balances non-destructively.
     */
    public function voidPayment(Payment $payment, string $reason): Payment
    {
        if ($payment->status === 'voided') {
            return $payment;
        }

        return DB::transaction(function () use ($payment, $reason) {
            $studentFee = $payment->studentFee;
            $amount = (float)$payment->amount;

            // Revert Student Fee balance
            $newPaidAmount = max(0, (float)$studentFee->paid_amount - $amount);
            $newDueAmount = (float)$studentFee->due_amount + $amount;
            $newStatus = $newPaidAmount <= 0.001 ? 'unpaid' : 'partial';

            $studentFee->update([
                'paid_amount' => $newPaidAmount,
                'due_amount' => $newDueAmount,
                'status' => $newStatus,
            ]);

            // Void associated Journal Entry
            if ($payment->journalEntry) {
                $this->accountingService->voidJournalEntry($payment->journalEntry, $reason);
            }

            $payment->update([
                'status' => 'voided',
                'description' => $payment->description . " [VOIDED: {$reason}]",
            ]);

            AuditLogService::log(
                action: 'payment_voided',
                module: 'fee_payment',
                recordType: Payment::class,
                recordId: (string)$payment->id,
                newValues: ['reason' => $reason]
            );

            return $payment;
        });
    }

    /**
     * Update an existing payment amount or method with dynamic balance recalculation and journal adjustment.
     */
    public function updatePayment(Payment $payment, array $data): Payment
    {
        if ($payment->status === 'voided') {
            throw new InvalidArgumentException('Cannot update a voided payment.');
        }

        return DB::transaction(function () use ($payment, $data) {
            $studentFee = $payment->studentFee;
            $oldAmount = (float)$payment->amount;
            $newAmount = (float)$data['amount'];

            if ($newAmount <= 0) {
                throw new InvalidArgumentException('Payment amount must be greater than zero.');
            }

            $maxAllowed = (float)$studentFee->due_amount + $oldAmount;
            if ($newAmount > $maxAllowed) {
                throw new InvalidArgumentException('New payment amount exceeds maximum available fee balance.');
            }

            // 1. Void old journal entry
            if ($payment->journalEntry) {
                $this->accountingService->voidJournalEntry($payment->journalEntry, 'Adjusting payment record');
            }

            // 2. Recalculate StudentFee balances
            $amountDiff = $newAmount - $oldAmount;
            $newPaidAmount = max(0, (float)$studentFee->paid_amount + $amountDiff);
            $newDueAmount = max(0, (float)$studentFee->due_amount - $amountDiff);
            $newStatus = $newDueAmount <= 0.001 ? 'paid' : ($newPaidAmount > 0 ? 'partial' : 'unpaid');

            $studentFee->update([
                'paid_amount' => $newPaidAmount,
                'due_amount' => $newDueAmount,
                'status' => $newStatus,
            ]);

            // 3. Re-post new balanced journal entry
            $paymentMethod = PaymentMethod::findOrFail($data['payment_method_id'] ?? $payment->payment_method_id);
            $assetAccountId = $paymentMethod->account_id ?? ChartOfAccount::where('type', 'asset')->first()->id;
            $revenueAccountId = $studentFee->feeType?->account_id ?? ChartOfAccount::where('type', 'revenue')->first()->id;

            $newJournalEntry = $this->accountingService->createAndPostJournalEntry([
                'entry_date' => $data['payment_date'] ?? $payment->payment_date->format('Y-m-d'),
                'reference' => $payment->receipt_number,
                'description' => "Updated Fee Payment: {$studentFee->feeType?->name} for Student ID #{$studentFee->student_id}",
                'source_module' => 'fee_payment',
                'lines' => [
                    [
                        'account_id' => $assetAccountId,
                        'debit' => $newAmount,
                        'credit' => 0.00,
                        'memo' => "Adjusted payment via {$paymentMethod->name}",
                        'reference_type' => StudentFee::class,
                        'reference_id' => $studentFee->id,
                    ],
                    [
                        'account_id' => $revenueAccountId,
                        'debit' => 0.00,
                        'credit' => $newAmount,
                        'memo' => "Adjusted fee revenue",
                        'reference_type' => StudentFee::class,
                        'reference_id' => $studentFee->id,
                    ],
                ],
            ]);

            // 4. Update Payment record
            $payment->update([
                'amount' => $newAmount,
                'payment_method_id' => $paymentMethod->id,
                'account_id' => $assetAccountId,
                'reference_number' => $data['reference_number'] ?? $payment->reference_number,
                'description' => $data['description'] ?? $payment->description,
                'journal_entry_id' => $newJournalEntry->id,
            ]);

            AuditLogService::log(
                action: 'payment_updated',
                module: 'fee_payment',
                recordType: Payment::class,
                recordId: (string)$payment->id,
                oldValues: ['amount' => $oldAmount],
                newValues: ['amount' => $newAmount]
            );

            return $payment;
        });
    }

    private function generateReceiptNumber(): string
    {
        $prefix = 'REC-' . date('Y') . '-';
        $count = Payment::where('receipt_number', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad((string)$count, 5, '0', STR_PAD_LEFT);
    }
}
