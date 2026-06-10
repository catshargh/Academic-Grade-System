<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\CourseSectionGradeScale;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TeacherGradeCriteriaTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_update_assigned_section_grade_criteria_and_calculation_uses_them(): void
    {
        $this->seed();

        $section = CourseSection::whereHas('course', fn ($query) => $query->where('course_code', '001101'))->firstOrFail();
        $teacher = User::findOrFail($section->teacher_id);

        Sanctum::actingAs($teacher);

        $this->getJson("/api/teacher/course-sections/{$section->id}/grade-criteria")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(11, 'data');

        $aCriterion = CourseSectionGradeScale::where('course_section_id', $section->id)
            ->where('grade', 'A')
            ->firstOrFail();
        $bPlusCriterion = CourseSectionGradeScale::where('course_section_id', $section->id)
            ->where('grade', 'B+')
            ->firstOrFail();

        $this->putJson("/api/teacher/course-sections/{$section->id}/grade-criteria/{$aCriterion->id}", [
            'grade' => 'A',
            'min_score' => 90,
            'max_score' => 100,
            'grade_point' => 4,
            'is_passed' => true,
            'is_gpa_counted' => true,
            'is_credit_earned' => true,
        ])->assertOk()
            ->assertJsonPath('data.min_score', '90.00');

        $this->putJson("/api/teacher/course-sections/{$section->id}/grade-criteria/{$bPlusCriterion->id}", [
            'grade' => 'B+',
            'min_score' => 75,
            'max_score' => 89.99,
            'grade_point' => 3.5,
            'is_passed' => true,
            'is_gpa_counted' => true,
            'is_credit_earned' => true,
        ])->assertOk();

        $this->postJson("/api/teacher/course-sections/{$section->id}/calculate-grades")
            ->assertOk()
            ->assertJsonPath('success', true);

        $enrollment = Enrollment::where('course_section_id', $section->id)->firstOrFail()->refresh();

        $this->assertSame('79.50', $enrollment->total_score);
        $this->assertSame('B+', $enrollment->final_grade);
        $this->assertSame('3.50', $enrollment->grade_point);
    }

    public function test_teacher_cannot_manage_grade_criteria_for_another_teachers_section(): void
    {
        $this->seed();

        $teacher = User::where('email', 'teacher.one@example.com')->firstOrFail();
        $otherSection = CourseSection::where('teacher_id', '!=', $teacher->id)->firstOrFail();
        $gradeCriterion = CourseSectionGradeScale::where('course_section_id', $otherSection->id)->firstOrFail();

        Sanctum::actingAs($teacher);

        $this->putJson("/api/teacher/course-sections/{$otherSection->id}/grade-criteria/{$gradeCriterion->id}", [
            'grade' => $gradeCriterion->grade,
            'min_score' => $gradeCriterion->min_score,
            'max_score' => $gradeCriterion->max_score,
            'grade_point' => $gradeCriterion->grade_point,
            'is_passed' => $gradeCriterion->is_passed,
            'is_gpa_counted' => $gradeCriterion->is_gpa_counted,
            'is_credit_earned' => $gradeCriterion->is_credit_earned,
        ])->assertForbidden()
            ->assertJsonPath('success', false);
    }
}
