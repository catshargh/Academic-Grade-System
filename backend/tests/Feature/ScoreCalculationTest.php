<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ScoreCalculationTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_calculate_weighted_scores_and_final_grade(): void
    {
        $this->seed();

        $section = CourseSection::whereHas('course', fn ($query) => $query->where('course_code', '001101'))->firstOrFail();
        $teacher = User::findOrFail($section->teacher_id);

        Sanctum::actingAs($teacher);

        $this->postJson("/api/teacher/course-sections/{$section->id}/calculate-grades")
            ->assertOk()
            ->assertJsonPath('success', true);

        $enrollment = Enrollment::where('course_section_id', $section->id)->firstOrFail()->refresh();

        $this->assertSame('79.50', $enrollment->total_score);
        $this->assertSame('A', $enrollment->final_grade);
        $this->assertSame('4.00', $enrollment->grade_point);
    }
}
