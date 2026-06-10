<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Semester;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StudentTranscriptAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_own_full_transcript(): void
    {
        $this->seed();

        $student = User::where('email', 'student@example.com')->firstOrFail();

        Sanctum::actingAs($student);

        $this->getJson('/api/student/transcript')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.cumulative_gpa', 4);
    }

    public function test_student_full_transcript_orders_semesters_newest_first(): void
    {
        $student = User::factory()->student()->create();
        $academicYear = AcademicYear::factory()->create(['year_name' => '2566']);

        $semesterOne = Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'semester_no' => 1,
            'start_date' => '2026-04-01',
            'end_date' => '2026-07-31',
        ]);
        $semesterTwo = Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'semester_no' => 2,
            'start_date' => '2026-01-01',
            'end_date' => '2026-03-31',
        ]);
        $semesterThree = Semester::factory()->create([
            'academic_year_id' => $academicYear->id,
            'semester_no' => 3,
            'start_date' => '2025-08-01',
            'end_date' => '2025-11-30',
        ]);

        foreach ([$semesterOne, $semesterTwo, $semesterThree] as $semester) {
            $section = CourseSection::factory()->create(['semester_id' => $semester->id]);

            Enrollment::factory()->completedA()->create([
                'student_id' => $student->id,
                'course_section_id' => $section->id,
            ]);
        }

        Sanctum::actingAs($student);

        $this->getJson('/api/student/transcript')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.semesters.0.semester.semester_no', 3)
            ->assertJsonPath('data.semesters.1.semester.semester_no', 2)
            ->assertJsonPath('data.semesters.2.semester.semester_no', 1);
    }

    public function test_student_cannot_view_another_students_course_scores(): void
    {
        $this->seed();

        $otherStudent = User::factory()->student()->create([
            'status' => 'approved',
            'email' => 'other.student@example.com',
        ]);

        StudentProfile::factory()->create([
            'user_id' => $otherStudent->id,
            'student_code' => '67000002',
        ]);

        $demoEnrollment = Enrollment::firstOrFail();

        Sanctum::actingAs($otherStudent);

        $this->getJson("/api/student/courses/{$demoEnrollment->id}/scores")
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }
}
