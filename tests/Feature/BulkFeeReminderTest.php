<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Term;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulkFeeReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_send_bulk_fee_reminders_to_parents(): void
    {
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

        $feeType = FeeType::create([
            'name' => 'Tuition Fee',
            'code' => 'TUI',
        ]);

        $guardian = Guardian::create([
            'first_name' => 'Abdi',
            'last_name' => 'Hassan',
            'phone' => '0615887766',
            'email' => 'abdi@gmail.com',
            'relationship' => 'Parent',
        ]);

        $student = Student::create([
            'student_id_number' => 'STU-3001',
            'admission_number' => 'ADM-3001',
            'first_name' => 'Mohamed',
            'last_name' => 'Abdi',
            'gender' => 'male',
            'dob' => '2016-01-01',
            'guardian_id' => $guardian->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
            'admission_date' => '2025-09-01',
            'status' => 'active',
        ]);

        StudentFee::create([
            'student_id' => $student->id,
            'academic_year_id' => $academicYear->id,
            'term_id' => $term->id,
            'fee_type_id' => $feeType->id,
            'gross_amount' => 450.00,
            'discount_amount' => 0.00,
            'net_amount' => 450.00,
            'paid_amount' => 0.00,
            'due_amount' => 450.00,
            'status' => 'unpaid',
        ]);

        $response = $this->post('/finance/fees/bulk-notify', [
            'channel' => 'whatsapp',
            'due_date' => '10/09/2026',
            'message_template' => 'Asc {guardian_name}, ardaygaaga {student_name} waxaa ku dhiman {due_amount}.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('guardian_messages', [
            'student_id' => $student->id,
            'guardian_id' => $guardian->id,
            'channel' => 'whatsapp',
        ]);
    }
}
