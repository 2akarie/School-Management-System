<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\PaymentMethod;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    public function index(): Response
    {
        $expenses = Expense::with(['account', 'paymentMethod'])->orderBy('created_at', 'desc')->get();
        $expenseAccounts = ChartOfAccount::where('type', 'expense')->get();
        $paymentMethods = PaymentMethod::all();

        return Inertia::render('Finance/Expenses/Index', [
            'expenses' => $expenses,
            'expenseAccounts' => $expenseAccounts,
            'paymentMethods' => $paymentMethods,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:chart_of_accounts,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'vendor_name' => 'nullable|string|max:255',
            'description' => 'required|string|max:500',
        ]);

        $paymentMethod = PaymentMethod::findOrFail($validated['payment_method_id']);
        $cashAccountId = $paymentMethod->account_id ?? ChartOfAccount::where('type', 'asset')->first()->id;
        $expenseNumber = 'EXP-' . date('Y') . '-' . str_pad((string)(Expense::count() + 1), 5, '0', STR_PAD_LEFT);

        // Double-entry: Debit Expense Account, Credit Asset Cash Account
        $journalEntry = $this->accountingService->createAndPostJournalEntry([
            'entry_date' => $validated['expense_date'],
            'reference' => $expenseNumber,
            'description' => "Expense: {$validated['description']} (Vendor: " . ($validated['vendor_name'] ?? 'N/A') . ")",
            'source_module' => 'expense',
            'lines' => [
                [
                    'account_id' => $validated['account_id'],
                    'debit' => (float)$validated['amount'],
                    'credit' => 0.00,
                    'memo' => $validated['description'],
                ],
                [
                    'account_id' => $cashAccountId,
                    'debit' => 0.00,
                    'credit' => (float)$validated['amount'],
                    'memo' => "Disbursed via {$paymentMethod->name}",
                ],
            ],
        ]);

        Expense::create([
            'expense_number' => $expenseNumber,
            'account_id' => $validated['account_id'],
            'payment_method_id' => $paymentMethod->id,
            'paid_from_account_id' => $cashAccountId,
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'vendor_name' => $validated['vendor_name'] ?? null,
            'description' => $validated['description'],
            'status' => 'paid',
            'journal_entry_id' => $journalEntry->id,
        ]);

        return redirect()->back()->with('success', "Expense voucher {$expenseNumber} posted successfully.");
    }
}
