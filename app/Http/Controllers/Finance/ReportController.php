<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\StudentFee;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function index(): Response
    {
        $accounts = ChartOfAccount::orderBy('code')->get();

        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $totalExpenses = Expense::where('status', 'paid')->sum('amount');
        $netProfit = $totalRevenue - $totalExpenses;

        $unpaidFees = StudentFee::with('student')->where('due_amount', '>', 0)->get();

        return Inertia::render('Finance/Reports/Index', [
            'accounts' => $accounts,
            'summary' => [
                'total_revenue' => (float)$totalRevenue,
                'total_expenses' => (float)$totalExpenses,
                'net_profit' => (float)$netProfit,
            ],
            'unpaidFees' => $unpaidFees,
        ]);
    }
}
