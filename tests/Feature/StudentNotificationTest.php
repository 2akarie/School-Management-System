<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_send_and_log_notification_to_guardian(): void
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

        $guardian = Guardian::create([
            'first_name' => 'Hassan',
            'last_name' => 'Ali',
            'phone' => '0615112233',
            'email' => 'parent@gmail.com',
            'relationship' => 'Parent',
        ]);

        $student = Student::create([
            'student_id_number' => 'STU-2001',
            'admission_number' => 'ADM-2001',
            'first_name' => 'Mohamed',
            'last_name' => 'Hassan',
            'gender' => 'male',
            'dob' => '2016-05-10',
            'guardian_id' => $guardian->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
            'admission_date' => '2025-09-01',
            'status' => 'active',
        ]);

        $response = $this->post("/students/{$student->id}/notify", [
            'channel' => 'whatsapp',
            'recipient' => '0615112233',
            'subject' => 'Admission Notice',
            'message' => 'Asc Hassan Ali, ardaygaaga Mohamed waa la diwaangeliyay.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('guardian_messages', [
            'student_id' => $student->id,
            'guardian_id' => $guardian->id,
            'channel' => 'whatsapp',
            'recipient' => '0615112233',
        ]);
    }
}
