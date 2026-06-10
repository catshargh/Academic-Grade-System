<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TeacherCourseSectionAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_only_access_assigned_course_sections(): void
    {
        $this->seed();

        $teacher = User::where('email', 'teacher.one@example.com')->firstOrFail();
        $ownSection = CourseSection::where('teacher_id', $teacher->id)->firstOrFail();
        $otherSection = CourseSection::where('teacher_id', '!=', $teacher->id)->firstOrFail();

        Sanctum::actingAs($teacher);

        $this->getJson("/api/teacher/course-sections/{$ownSection->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson("/api/teacher/course-sections/{$otherSection->id}")
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_section_can_have_multiple_instructors_and_each_can_access_it(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $primaryTeacher = User::where('email', 'teacher.one@example.com')->firstOrFail();
        $coTeacher = User::where('email', 'teacher.two@example.com')->firstOrFail();
        $section = CourseSection::where('teacher_id', $primaryTeacher->id)->firstOrFail();

        Sanctum::actingAs($admin);

        $this->putJson("/api/admin/course-sections/{$section->id}", [
            'course_id' => $section->course_id,
            'semester_id' => $section->semester_id,
            'teacher_ids' => [$primaryTeacher->id, $coTeacher->id],
            'section_no' => $section->section_no,
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data.teachers');

        Sanctum::actingAs($coTeacher);

        $this->getJson("/api/teacher/course-sections/{$section->id}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data.teachers');

        $this->getJson('/api/teacher/course-sections')
            ->assertOk()
            ->assertJsonFragment(['id' => $section->id]);
    }

    public function test_teacher_list_includes_legacy_primary_teacher_assignment_without_pivot_row(): void
    {
        $this->seed();

        $teacher = User::where('email', 'teacher.one@example.com')->firstOrFail();
        $section = CourseSection::where('teacher_id', $teacher->id)->firstOrFail();
        $section->teachers()->detach($teacher->id);

        Sanctum::actingAs($teacher);

        $this->getJson('/api/teacher/course-sections')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['id' => $section->id]);

        $this->getJson("/api/teacher/course-sections/{$section->id}")
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_admin_cannot_save_course_section_without_an_instructor(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $section = CourseSection::firstOrFail();

        Sanctum::actingAs($admin);

        $this->putJson("/api/admin/course-sections/{$section->id}", [
            'course_id' => $section->course_id,
            'semester_id' => $section->semester_id,
            'teacher_ids' => [],
            'section_no' => $section->section_no,
        ])->assertUnprocessable()
            ->assertJsonPath('success', false);
    }
}
