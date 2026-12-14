<?php

namespace App\Services;

use App\Enums\AccountType;
use App\Exceptions\UnbalancedJournalEntryException;
use App\Models\ChartOfAccount;
use App\Models\GeneralLedger;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    /**
     * Create and post a balanced double-entry journal transaction.
     *
     * @param array $data Structure:
     * [
     *    'entry_number'  => 'JE-2026-00001', (optional, generated if missing)
     *    'entry_date'    => '2026-08-08',
     *    'reference'     => 'REC-2026-00001',
     *    'description'   => 'Student tuition fee payment',
     *    'source_module' => 'fee_payment',
     *    'lines' => [
     *       ['account_id' => 1, 'debit' => 100.00, 'credit' => 0.00, 'memo' => 'Cash received'],
     *       ['account_id' => 4, 'debit' => 0.00, 'credit' => 100.00, 'memo' => 'Tuition revenue'],
     *    ]
     * ]
     * @return JournalEntry
     * @throws UnbalancedJournalEntryException
     */
    public function createAndPostJournalEntry(array $data): JournalEntry
    {
        $linesData = $data['lines'] ?? [];
        if (empty($linesData)) {
            throw new \InvalidArgumentException('Journal entry must contain at least 2 entry lines.');
        }

        // Calculate sum of debits and credits
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        foreach ($linesData as $line) {
            $totalDebit += (float)($line['debit'] ?? 0);
            $totalCredit += (float)($line['credit'] ?? 0);
        }

        // Enforce strict Double-Entry balancing rule: Total Debit MUST equal Total Credit
        if (abs($totalDebit - $totalCredit) > 0.001) {
            throw new UnbalancedJournalEntryException($totalDebit, $totalCredit);
        }

        return DB::transaction(function () use ($data, $linesData) {
            $entryNumber = $data['entry_number'] ?? $this->generateJournalNumber();

            $journalEntry = JournalEntry::create([
                'entry_number' => $entryNumber,
                'entry_date' => $data['entry_date'] ?? now()->toDateString(),
                'reference' => $data['reference'] ?? null,
                'description' => $data['description'] ?? 'System Journal Entry',
                'source_module' => $data['source_module'] ?? 'manual',
                'status' => 'posted',
                'created_by' => Auth::id(),
                'approved_by' => Auth::id(),
            ]);

            foreach ($linesData as $line) {
                $debit = (float)($line['debit'] ?? 0);
                $credit = (float)($line['credit'] ?? 0);

                $journalLine = JournalEntryLine::create([
                    'journal_entry_id' => $journalEntry->id,
                    'account_id' => $line['account_id'],
                    'debit' => $debit,
                    'credit' => $credit,
                    'memo' => $line['memo'] ?? null,
                    'reference_type' => $line['reference_type'] ?? null,
                    'reference_id' => $line['reference_id'] ?? null,
                ]);

                // Update Chart of Account balance according to Account Type rules
                $account = ChartOfAccount::findOrFail($line['account_id']);
                
                // Normal Balance Rules:
                // Assets & Expenses: Debit increases balance (+), Credit decreases (-)
                // Liabilities, Equity & Revenue: Credit increases balance (+), Debit decreases (-)
                $accountType = $account->type instanceof AccountType ? $account->type : AccountType::from($account->type);

                if (in_array($accountType, [AccountType::ASSET, AccountType::EXPENSE])) {
                    $newBalance = (float)$account->current_balance + $debit - $credit;
                } else {
                    $newBalance = (float)$account->current_balance + $credit - $debit;
                }

                $account->update(['current_balance' => $newBalance]);

                // Record General Ledger entry
                GeneralLedger::create([
                    'account_id' => $account->id,
                    'journal_entry_line_id' => $journalLine->id,
                    'transaction_date' => $journalEntry->entry_date,
                    'debit' => $debit,
                    'credit' => $credit,
                    'running_balance' => $newBalance,
                ]);
            }

            return $journalEntry;
        });
    }

    /**
     * Reverse/Void a posted journal entry by creating an opposite reversing journal entry.
     */
    public function voidJournalEntry(JournalEntry $entry, string $reason = 'Voided transaction'): JournalEntry
    {
        if ($entry->status === 'voided') {
            return $entry;
        }

        $entry->load('lines');
        $reversingLines = [];

        foreach ($entry->lines as $line) {
            $reversingLines[] = [
                'account_id' => $line->account_id,
                'debit' => (float)$line->credit, // Swap Debit and Credit
                'credit' => (float)$line->debit,
                'memo' => 'Reversal of ' . $entry->entry_number . ': ' . $reason,
                'reference_type' => $line->reference_type,
                'reference_id' => $line->reference_id,
            ];
        }

        $reversingEntry = $this->createAndPostJournalEntry([
            'entry_date' => now()->toDateString(),
            'reference' => 'VOID-' . $entry->entry_number,
            'description' => 'Reversal: ' . $reason,
            'source_module' => $entry->source_module,
            'lines' => $reversingLines,
        ]);

        $entry->update(['status' => 'voided']);

        return $reversingEntry;
    }

    /**
     * Generate unique journal entry number.
     */
    private function generateJournalNumber(): string
    {
        $prefix = 'JE-' . date('Y') . '-';
        $count = JournalEntry::where('entry_number', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad((string)$count, 5, '0', STR_PAD_LEFT);
    }
}
