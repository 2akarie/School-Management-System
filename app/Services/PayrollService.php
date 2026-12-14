<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\Employee;
use App\Models\PaymentMethod;
use App\Models\Payroll;
use App\Models\SalaryAdvance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PayrollService
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    /**
     * Process a salary advance request and disburse funds via Double-Entry Accounting.
     */
    public function processSalaryAdvance(array $data): SalaryAdvance
    {
        return DB::transaction(function () use ($data) {
            $employee = Employee::findOrFail($data['employee_id']);
            $amount = (float)$data['amount'];

            if ($amount <= 0) {
                throw new InvalidArgumentException('Salary advance amount must be greater than zero.');
            }

            $advanceNumber = $data['advance_number'] ?? $this->generateAdvanceNumber();
            $paymentMethod = PaymentMethod::findOrFail($data['payment_method_id']);

            // Cash/Bank Asset Account (Paid Out From)
            $cashAccountId = $paymentMethod->account_id;
            if (!$cashAccountId) {
                $defaultCash = ChartOfAccount::where('code', '1010')->first();
                $cashAccountId = $defaultCash?->id ?? ChartOfAccount::where('type', 'asset')->firstOrFail()->id;
            }

            // Salary Advance Receivable Asset Account (Debit Asset)
            $advanceReceivableAccount = ChartOfAccount::where('code', '1050')
                ->orWhere('name', 'like', '%Salary Advance%')
                ->first();
            
            if (!$advanceReceivableAccount) {
                $advanceReceivableAccount = ChartOfAccount::create([
                    'code' => '1050',
                    'name' => 'Salary Advances Receivable',
                    'type' => 'asset',
                    'sub_category' => 'Current Asset',
                    'is_system' => true,
                    'is_active' => true,
                    'current_balance' => 0.00,
                ]);
            }

            // Journal Entry: Debit Salary Advance Asset (+), Credit Cash/Bank Asset (-)
            $journalEntry = $this->accountingService->createAndPostJournalEntry([
                'entry_date' => $data['request_date'] ?? now()->toDateString(),
                'reference' => $advanceNumber,
                'description' => "Salary advance to employee #{$employee->employee_code} - {$employee->first_name} {$employee->last_name}",
                'source_module' => 'payroll',
                'lines' => [
                    [
                        'account_id' => $advanceReceivableAccount->id,
                        'debit' => $amount,
                        'credit' => 0.00,
                        'memo' => "Salary advance issued to {$employee->first_name}",
                        'reference_type' => Employee::class,
                        'reference_id' => $employee->id,
                    ],
                    [
                        'account_id' => $cashAccountId,
                        'debit' => 0.00,
                        'credit' => $amount,
                        'memo' => "Disbursed advance via {$paymentMethod->name}",
                        'reference_type' => Employee::class,
                        'reference_id' => $employee->id,
                    ],
                ],
            ]);

            $salaryAdvance = SalaryAdvance::create([
                'advance_number' => $advanceNumber,
                'employee_id' => $employee->id,
                'amount' => $amount,
                'request_date' => $data['request_date'] ?? now()->toDateString(),
                'reason' => $data['reason'] ?? 'Salary advance request',
                'approved_by' => Auth::id(),
                'status' => 'paid',
                'payment_method_id' => $paymentMethod->id,
                'journal_entry_id' => $journalEntry->id,
            ]);

            AuditLogService::log(
                action: 'salary_advance_processed',
                module: 'payroll',
                recordType: SalaryAdvance::class,
                recordId: (string)$salaryAdvance->id,
                newValues: [
                    'advance_number' => $advanceNumber,
                    'employee_id' => $employee->id,
                    'amount' => $amount,
                ]
            );

            return $salaryAdvance;
        });
    }

    /**
     * Process payroll disbursement for an employee with full double-entry ledger integration.
     */
    public function processPayroll(array $data): Payroll
    {
        return DB::transaction(function () use ($data) {
            $employee = Employee::findOrFail($data['employee_id']);
            $basicSalary = (float)($data['basic_salary'] ?? $employee->basic_salary);
            $totalAllowances = (float)($data['total_allowances'] ?? 0);
            $totalDeductions = (float)($data['total_deductions'] ?? 0);
            $advanceDeducted = (float)($data['advance_deducted'] ?? 0);

            $grossSalary = $basicSalary + $totalAllowances;
            $totalDeductionAmount = $totalDeductions + $advanceDeducted;
            $netSalary = max(0, $grossSalary - $totalDeductionAmount);

            $payrollNumber = $data['payroll_number'] ?? $this->generatePayrollNumber();
            $paymentDate = $data['payment_date'] ?? now()->toDateString();
            $paymentMethod = PaymentMethod::findOrFail($data['payment_method_id']);

            // Cash/Bank Account for net payout
            $cashAccountId = $paymentMethod->account_id;
            if (!$cashAccountId) {
                $defaultCash = ChartOfAccount::where('code', '1010')->first();
                $cashAccountId = $defaultCash?->id ?? ChartOfAccount::where('type', 'asset')->firstOrFail()->id;
            }

            // Salary Expense Account (Debit Expense)
            $salaryExpenseAccount = ChartOfAccount::where('code', '5010')
                ->orWhere('type', 'expense')
                ->firstOrFail();

            // Advance Receivable Account (Credit Asset to clear employee advance balance)
            $advanceReceivableAccount = ChartOfAccount::where('code', '1050')
                ->orWhere('name', 'like', '%Salary Advance%')
                ->first();

            $journalLines = [
                // Debit Salary Expense (Gross Salary)
                [
                    'account_id' => $salaryExpenseAccount->id,
                    'debit' => $grossSalary,
                    'credit' => 0.00,
                    'memo' => "Payroll salary expense for {$employee->first_name} {$employee->last_name} ({$data['month']}/{$data['year']})",
                    'reference_type' => Employee::class,
                    'reference_id' => $employee->id,
                ],
            ];

            // If advance deducted, Credit Advance Receivable
            if ($advanceDeducted > 0 && $advanceReceivableAccount) {
                $journalLines[] = [
                    'account_id' => $advanceReceivableAccount->id,
                    'debit' => 0.00,
                    'credit' => $advanceDeducted,
                    'memo' => "Recouped salary advance deduction",
                    'reference_type' => Employee::class,
                    'reference_id' => $employee->id,
                ];
            }

            // Credit Cash/Bank for Net Salary Paid Out
            $journalLines[] = [
                'account_id' => $cashAccountId,
                'debit' => 0.00,
                'credit' => $netSalary,
                'memo' => "Net salary disbursed via {$paymentMethod->name}",
                'reference_type' => Employee::class,
                'reference_id' => $employee->id,
            ];

            // Verify double-entry balance: Debit == Credit
            $journalEntry = $this->accountingService->createAndPostJournalEntry([
                'entry_date' => $paymentDate,
                'reference' => $payrollNumber,
                'description' => "Payroll Disbursement: {$employee->first_name} {$employee->last_name} ({$data['month']}/{$data['year']})",
                'source_module' => 'payroll',
                'lines' => $journalLines,
            ]);

            $payroll = Payroll::create([
                'payroll_number' => $payrollNumber,
                'month' => $data['month'],
                'year' => $data['year'],
                'employee_id' => $employee->id,
                'basic_salary' => $basicSalary,
                'total_allowances' => $totalAllowances,
                'total_deductions' => $totalDeductions,
                'advance_deducted' => $advanceDeducted,
                'net_salary' => $netSalary,
                'paid_amount' => $netSalary,
                'remaining_amount' => 0.00,
                'status' => 'fully_paid',
                'payment_date' => $paymentDate,
                'journal_entry_id' => $journalEntry->id,
            ]);

            // Mark employee salary advances as repaid if deducted
            if ($advanceDeducted > 0) {
                SalaryAdvance::where('employee_id', $employee->id)
                    ->whereIn('status', ['paid', 'approved'])
                    ->update(['status' => 'repaid']);
            }

            AuditLogService::log(
                action: 'payroll_processed',
                module: 'payroll',
                recordType: Payroll::class,
                recordId: (string)$payroll->id,
                newValues: [
                    'payroll_number' => $payrollNumber,
                    'employee_id' => $employee->id,
                    'net_salary' => $netSalary,
                ]
            );

            return $payroll;
        });
    }

    private function generateAdvanceNumber(): string
    {
        $prefix = 'ADV-' . date('Y') . '-';
        $count = SalaryAdvance::where('advance_number', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad((string)$count, 5, '0', STR_PAD_LEFT);
    }

    private function generatePayrollNumber(): string
    {
        $prefix = 'PAY-' . date('Y') . '-';
        $count = Payroll::where('payroll_number', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad((string)$count, 5, '0', STR_PAD_LEFT);
    }
}
