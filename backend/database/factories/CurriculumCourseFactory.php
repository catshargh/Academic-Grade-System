<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CurriculumCourse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CurriculumCourse>
 */
class CurriculumCourseFactory extends Factory
{
    protected $model = CurriculumCourse::class;

    public function definition(): array
    {
        return [
            'curriculum_year' => (string) fake()->numberBetween(2560, 2570),
            'course_id' => Course::factory(),
            'course_group' => fake()->randomElement(['GENERAL', 'CORE', 'ELECTIVE']),
            'is_required' => true,
        ];
    }
}
