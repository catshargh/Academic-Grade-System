<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'course_code' => fake()->unique()->numerify('######'),
            'course_name_th' => fake()->sentence(3),
            'course_name_en' => fake()->sentence(3),
            'credits' => fake()->numberBetween(1, 3),
            'lecture_hours' => fake()->numberBetween(1, 3),
            'practice_hours' => fake()->numberBetween(0, 3),
            'self_study_hours' => fake()->numberBetween(1, 6),
            'evaluation_type' => 'LETTER_GRADE',
        ];
    }
}
