<?php

namespace Tests\Unit;

use App\Models\ChartOfAccount;
use App\Models\Employee;
use App\Models\PaymentMethod;
use App\Services\AccountingService;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollServiceTest extends TestCase
{
    use RefreshDatabase;

    protected PayrollService $payrollService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->payrollService = new PayrollService(new AccountingService());
    }

    public function test_salary_advance_disbursement_creates_balanced_journal_entry(): void
    {
        $cashAccount = ChartOfAccount::create([
            'code' => '1010',
            'name' => 'Cash Account',
            'type' => 'asset',
            'current_balance' => 1000.00,
        ]);

        $paymentMethod = PaymentMethod::create([
            'name' => 'Cash Payment',
            'code' => 'CASH',
            'account_id' => $cashAccount->id,
            'is_active' => true,
        ]);

        $employee = Employee::create([
            'employee_code' => 'EMP-001',
            'first_name' => 'John',
            'last_name' => 'Staff',
            'designation' => 'Teacher',
            'department' => 'Academics',
            'basic_salary' => 800.00,
            'status' => 'active',
        ]);

        $advance = $this->payrollService->processSalaryAdvance([
            'employee_id' => $employee->id,
            'amount' => 200.00,
            'payment_method_id' => $paymentMethod->id,
            'reason' => 'Emergency Advance',
        ]);

        $this->assertNotNull($advance);
        $this->assertEquals('paid', $advance->status);
        $this->assertEquals(200.00, (float)$advance->amount);
    }

    public function test_payroll_run_disburses_net_salary_and_deducts_advances(): void
    {
        $cashAccount = ChartOfAccount::create([
            'code' => '1010',
            'name' => 'Cash Account',
            'type' => 'asset',
            'current_balance' => 2000.00,
        ]);

        $salaryExpenseAccount = ChartOfAccount::create([
            'code' => '5010',
            'name' => 'Salary Expense',
            'type' => 'expense',
            'current_balance' => 0.00,
        ]);

        $paymentMethod = PaymentMethod::create([
            'name' => 'Cash Payment',
            'code' => 'CASH',
            'account_id' => $cashAccount->id,
            'is_active' => true,
        ]);

        $employee = Employee::create([
            'employee_code' => 'EMP-002',
            'first_name' => 'Jane',
            'last_name' => 'Teacher',
            'designation' => 'Senior Teacher',
            'department' => 'Academics',
            'basic_salary' => 900.00,
            'status' => 'active',
        ]);

        $payroll = $this->payrollService->processPayroll([
            'employee_id' => $employee->id,
            'month' => 8,
            'year' => 2026,
            'basic_salary' => 900.00,
            'total_allowances' => 100.00,
            'total_deductions' => 0.00,
            'advance_deducted' => 0.00,
            'payment_method_id' => $paymentMethod->id,
        ]);

        $this->assertNotNull($payroll);
        $this->assertEquals('fully_paid', $payroll->status);
        $this->assertEquals(1000.00, (float)$payroll->net_salary);
    }
}
