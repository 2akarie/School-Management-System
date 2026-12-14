<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_index_page_returns_successful_response(): void
    {
        $academicYear = AcademicYear::create([
            'name' => '2025/2026',
            'start_date' => '2025-09-01',
            'end_date' => '2026-06-30',
            'is_current' => true,
        ]);

        $schoolClass = SchoolClass::create([
            'name' => 'Grade 1',
            'code' => 'G1',
            'numeric_grade' => 1,
        ]);

        Student::create([
            'student_id_number' => 'STU-001',
            'admission_number' => 'ADM-001',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'gender' => 'male',
            'dob' => '2015-01-01',
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
            'admission_date' => '2025-09-01',
            'status' => 'active',
        ]);

        $response = $this->get('/students');

        $response->assertStatus(200);
    }
}
