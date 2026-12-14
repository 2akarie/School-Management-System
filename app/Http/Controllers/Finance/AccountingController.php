<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountingController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    public function index(): Response
    {
        $accounts = ChartOfAccount::with(['generalLedgers.journalEntryLine.journalEntry'])
            ->orderBy('code')
            ->get();

        $cashAccounts = $accounts->where('type', 'asset');
        $revenueAccounts = $accounts->where('type', 'revenue');
        $expenseAccounts = $accounts->where('type', 'expense');

        $totalCash = $cashAccounts->sum('current_balance');
        $totalRevenue = $revenueAccounts->sum('current_balance');
        $totalExpenses = $expenseAccounts->sum('current_balance');

        return Inertia::render('Finance/Accounting/Index', [
            'accounts' => $accounts,
            'totals' => [
                'cash' => (float)$totalCash,
                'revenue' => (float)$totalRevenue,
                'expenses' => (float)$totalExpenses,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:chart_of_accounts,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'sub_category' => 'nullable|string|max:255',
            'initial_balance' => 'nullable|numeric|min:0',
        ]);

        $account = ChartOfAccount::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'type' => $validated['type'],
            'sub_category' => $validated['sub_category'] ?? null,
            'is_system' => false,
            'is_active' => true,
            'current_balance' => 0.00,
        ]);

        $initialBalance = (float)($validated['initial_balance'] ?? 0);
        if ($initialBalance > 0) {
            $equityAccount = ChartOfAccount::where('type', 'equity')->first() ?? $account;
            $this->accountingService->createAndPostJournalEntry([
                'entry_date' => now()->toDateString(),
                'reference' => 'INIT-' . $account->code,
                'description' => "Initial capital deposit for {$account->name}",
                'source_module' => 'manual',
                'lines' => [
                    [
                        'account_id' => $account->id,
                        'debit' => $initialBalance,
                        'credit' => 0.00,
                        'memo' => 'Opening balance deposit',
                    ],
                    [
                        'account_id' => $equityAccount->id,
                        'debit' => 0.00,
                        'credit' => $initialBalance,
                        'memo' => 'Opening equity capital',
                    ],
                ],
            ]);
        }

        return redirect()->back()->with('success', 'New vault account created successfully.');
    }

    public function deposit(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:chart_of_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:255',
        ]);

        $account = ChartOfAccount::findOrFail($validated['account_id']);
        $amount = (float)$validated['amount'];
        $equityAccount = ChartOfAccount::where('type', 'equity')->first() ?? $account;

        $this->accountingService->createAndPostJournalEntry([
            'entry_date' => now()->toDateString(),
            'reference' => 'DEP-' . date('Ymd-His'),
            'description' => $validated['description'],
            'source_module' => 'manual',
            'lines' => [
                [
                    'account_id' => $account->id,
                    'debit' => $amount,
                    'credit' => 0.00,
                    'memo' => 'Fund deposit to vault',
                ],
                [
                    'account_id' => $equityAccount->id,
                    'debit' => 0.00,
                    'credit' => $amount,
                    'memo' => 'Capital addition',
                ],
            ],
        ]);

        return redirect()->back()->with('success', "Deposited \${$amount} into {$account->name} successfully.");
    }
}
