<?php

namespace Database\Factories;

use App\Models\CourseSection;
use App\Models\CourseSectionGradeScale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseSectionGradeScale>
 */
class CourseSectionGradeScaleFactory extends Factory
{
    protected $model = CourseSectionGradeScale::class;

    public function definition(): array
    {
        return [
            'course_section_id' => CourseSection::factory(),
            'grade' => fake()->unique()->randomElement(['A', 'B+', 'B', 'C+', 'C', 'D+', 'D', 'F', 'W', 'I', 'P']),
            'min_score' => null,
            'max_score' => null,
            'grade_point' => null,
            'is_passed' => false,
            'is_gpa_counted' => false,
            'is_credit_earned' => false,
        ];
    }
}
