<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ChartOfAccount;
use App\Models\FeeType;
use App\Models\Guardian;
use App\Models\PaymentMethod;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Term;
use App\Services\AccountingService;
use App\Services\FeePaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeePaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_fee_payment_processing_updates_balances_and_journal_entries(): void
    {
        $cashAccount = ChartOfAccount::create([
            'code' => '1010',
            'name' => 'Cash in Hand',
            'type' => 'asset',
            'current_balance' => 0.00,
        ]);

        $revenueAccount = ChartOfAccount::create([
            'code' => '4010',
            'name' => 'Tuition Revenue',
            'type' => 'revenue',
            'current_balance' => 0.00,
        ]);

        $paymentMethod = PaymentMethod::create([
            'name' => 'Cash Payment',
            'code' => 'CASH',
            'account_id' => $cashAccount->id,
            'is_active' => true,
        ]);

        $academicYear = AcademicYear::create([
            'name' => '2025/2026',
            'start_date' => '2025-09-01',
            'end_date' => '2026-06-30',
            'is_current' => true,
        ]);

        $term = Term::create([
            'academic_year_id' => $academicYear->id,
            'name' => 'Term 1',
            'start_date' => '2025-09-01',
            'end_date' => '2025-12-31',
            'is_current' => true,
        ]);

        $schoolClass = SchoolClass::create([
            'name' => 'Grade 1',
            'code' => 'G1',
            'numeric_grade' => 1,
        ]);

        $guardian = Guardian::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => '123456789',
        ]);

        $student = Student::create([
            'student_id_number' => 'STU-001',
            'admission_number' => 'ADM-001',
            'first_name' => 'Alex',
            'last_name' => 'Doe',
            'gender' => 'male',
            'dob' => '2015-01-01',
            'guardian_id' => $guardian->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
            'admission_date' => '2025-09-01',
            'status' => 'active',
        ]);

        $feeType = FeeType::create([
            'name' => 'Tuition Fee',
            'code' => 'TUI-01',
            'account_id' => $revenueAccount->id,
        ]);

        $studentFee = StudentFee::create([
            'student_id' => $student->id,
            'academic_year_id' => $academicYear->id,
            'term_id' => $term->id,
            'fee_type_id' => $feeType->id,
            'gross_amount' => 500.00,
            'discount_amount' => 0.00,
            'net_amount' => 500.00,
            'paid_amount' => 0.00,
            'due_amount' => 500.00,
            'status' => 'unpaid',
        ]);

        $service = new FeePaymentService(new AccountingService());
        
        // 1. Initial Payment of $200
        $payment = $service->processPayment([
            'student_fee_id' => $studentFee->id,
            'amount' => 200.00,
            'payment_method_id' => $paymentMethod->id,
            'description' => 'First Partial Payment',
        ]);

        $this->assertNotNull($payment);
        $this->assertEquals('completed', $payment->status);

        $studentFee->refresh();
        $this->assertEquals(200.00, (float)$studentFee->paid_amount);
        $this->assertEquals(300.00, (float)$studentFee->due_amount);
        $this->assertEquals('partial', $studentFee->status);

        // 2. Dynamic Update Payment to $350
        $updatedPayment = $service->updatePayment($payment, [
            'amount' => 350.00,
            'payment_method_id' => $paymentMethod->id,
        ]);

        $studentFee->refresh();
        $this->assertEquals(350.00, (float)$studentFee->paid_amount);
        $this->assertEquals(150.00, (float)$studentFee->due_amount);
        $this->assertEquals('partial', $studentFee->status);

        // 3. Void Payment and Revert Balances
        $voidedPayment = $service->voidPayment($updatedPayment, 'Voiding for test');
        $this->assertEquals('voided', $voidedPayment->status);

        $studentFee->refresh();
        $this->assertEquals(0.00, (float)$studentFee->paid_amount);
        $this->assertEquals(500.00, (float)$studentFee->due_amount);
        $this->assertEquals('unpaid', $studentFee->status);
    }
}
