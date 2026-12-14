<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PaymentMethod;
use App\Models\Payroll;
use App\Models\SalaryAdvance;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PayrollController extends Controller
{
    public function __construct(
        protected PayrollService $payrollService
    ) {}

    public function index(): Response
    {
        $employees = Employee::with(['salaryAdvances', 'payrolls'])->get();
        $salaryAdvances = SalaryAdvance::with('employee')->orderBy('created_at', 'desc')->get();
        $payrolls = Payroll::with('employee')->orderBy('created_at', 'desc')->get();
        $paymentMethods = PaymentMethod::all();

        return Inertia::render('Finance/Payroll/Index', [
            'employees' => $employees,
            'salaryAdvances' => $salaryAdvances,
            'payrolls' => $payrolls,
            'paymentMethods' => $paymentMethods,
        ]);
    }

    public function storeAdvance(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'reason' => 'nullable|string|max:500',
        ]);

        $advance = $this->payrollService->processSalaryAdvance($validated);

        return redirect()->back()->with('success', "Salary advance {$advance->advance_number} processed successfully.");
    }

    public function storePayroll(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2030',
            'basic_salary' => 'required|numeric|min:0',
            'total_allowances' => 'nullable|numeric|min:0',
            'total_deductions' => 'nullable|numeric|min:0',
            'advance_deducted' => 'nullable|numeric|min:0',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $payroll = $this->payrollService->processPayroll($validated);

        return redirect()->back()->with('success', "Payroll {$payroll->payroll_number} disbursed successfully.");
    }
}
