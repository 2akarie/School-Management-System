<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\SchoolClass;
use App\Models\StudentFee;
use App\Models\Term;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentRegistrationFeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_newly_registered_student_automatically_creates_fee_billing_record(): void
    {
        $academicYear = AcademicYear::create([
            'name' => '2025/2026',
            'start_date' => '2025-09-01',
            'end_date' => '2026-06-30',
            'is_current' => true,
        ]);

        Term::create([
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

        FeeType::create([
            'name' => 'Tuition Fee',
            'code' => 'TUI',
        ]);

        $response = $this->post('/students', [
            'first_name' => 'Ali',
            'last_name' => 'Farah',
            'gender' => 'male',
            'dob' => '2016-01-01',
            'school_class_id' => $schoolClass->id,
            'fee_type' => 'full',
            'guardian_name' => 'Farah Ali',
            'guardian_phone' => '0615998877',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('students', [
            'first_name' => 'Ali',
            'last_name' => 'Farah',
        ]);

        $this->assertDatabaseHas('student_fees', [
            'net_amount' => 450.00,
            'due_amount' => 450.00,
            'status' => 'unpaid',
        ]);
    }
}
