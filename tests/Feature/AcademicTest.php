<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_new_class_with_sections(): void
    {
        $response = $this->post('/academics/classes', [
            'name' => 'Grade 4',
            'code' => 'G4',
            'numeric_grade' => 4,
            'sections' => 'A, B',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('school_classes', [
            'name' => 'Grade 4',
            'code' => 'G4',
            'numeric_grade' => 4,
        ]);

        $this->assertDatabaseHas('sections', [
            'name' => 'Section A',
        ]);
        $this->assertDatabaseHas('sections', [
            'name' => 'Section B',
        ]);
    }

    public function test_can_create_and_delete_curriculum_subject(): void
    {
        $response = $this->post('/academics/subjects', [
            'name' => 'Islamic Studies',
            'code' => 'ISL-01',
            'type' => 'core',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('subjects', [
            'name' => 'Islamic Studies',
            'code' => 'ISL-01',
            'type' => 'core',
        ]);

        $subject = Subject::where('code', 'ISL-01')->first();
        $deleteResponse = $this->delete("/academics/subjects/{$subject->id}");
        $deleteResponse->assertRedirect();

        $this->assertDatabaseMissing('subjects', [
            'code' => 'ISL-01',
        ]);
    }
}
