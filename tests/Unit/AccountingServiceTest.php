<?php

namespace Tests\Unit;

use App\Exceptions\UnbalancedJournalEntryException;
use App\Models\ChartOfAccount;
use App\Services\AccountingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AccountingService $accountingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->accountingService = new AccountingService();
    }

    public function test_balanced_journal_entry_posts_successfully(): void
    {
        $cashAccount = ChartOfAccount::create([
            'code' => '1010',
            'name' => 'Cash Account',
            'type' => 'asset',
            'current_balance' => 0.00,
        ]);

        $revenueAccount = ChartOfAccount::create([
            'code' => '4010',
            'name' => 'Tuition Revenue',
            'type' => 'revenue',
            'current_balance' => 0.00,
        ]);

        $entry = $this->accountingService->createAndPostJournalEntry([
            'entry_date' => '2026-08-15',
            'description' => 'Test Balanced Entry',
            'source_module' => 'test',
            'lines' => [
                ['account_id' => $cashAccount->id, 'debit' => 150.00, 'credit' => 0.00],
                ['account_id' => $revenueAccount->id, 'debit' => 0.00, 'credit' => 150.00],
            ],
        ]);

        $this->assertNotNull($entry);
        $this->assertEquals('posted', $entry->status);

        $cashAccount->refresh();
        $revenueAccount->refresh();

        $this->assertEquals(150.00, (float)$cashAccount->current_balance);
        $this->assertEquals(150.00, (float)$revenueAccount->current_balance);
    }

    public function test_unbalanced_journal_entry_throws_exception(): void
    {
        $cashAccount = ChartOfAccount::create([
            'code' => '1010',
            'name' => 'Cash Account',
            'type' => 'asset',
            'current_balance' => 0.00,
        ]);

        $revenueAccount = ChartOfAccount::create([
            'code' => '4010',
            'name' => 'Tuition Revenue',
            'type' => 'revenue',
            'current_balance' => 0.00,
        ]);

        $this->expectException(UnbalancedJournalEntryException::class);

        $this->accountingService->createAndPostJournalEntry([
            'entry_date' => '2026-08-15',
            'description' => 'Test Unbalanced Entry',
            'source_module' => 'test',
            'lines' => [
                ['account_id' => $cashAccount->id, 'debit' => 150.00, 'credit' => 0.00],
                ['account_id' => $revenueAccount->id, 'debit' => 0.00, 'credit' => 100.00], // Unbalanced!
            ],
        ]);
    }
}
