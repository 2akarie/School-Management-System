<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\Payment;
use App\Models\StudentFee;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        $totalDue = StudentFee::sum('due_amount');
        $netCash = ChartOfAccount::whereIn('code', ['1010', '1020', '1030'])
            ->orWhere('type', 'asset')
            ->sum('current_balance');

        $recentJournals = JournalEntry::with('lines')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($entry) {
                $totalAmount = $entry->lines->sum('debit');
                return [
                    'id' => $entry->id,
                    'entry_number' => $entry->entry_number,
                    'entry_date' => $entry->entry_date->format('Y-m-d'),
                    'description' => $entry->description,
                    'source_module' => $entry->source_module,
                    'amount' => $totalAmount,
                    'status' => $entry->status,
                ];
            });

        return Inertia::render('Dashboard/Index', [
            'stats' => [
                'total_revenue' => (float)$totalRevenue,
                'total_due' => (float)$totalDue,
                'total_expenses' => 0.00,
                'net_cash' => (float)$netCash,
            ],
            'recentJournals' => $recentJournals,
        ]);
    }
}
