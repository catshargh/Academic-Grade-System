<?php

namespace Database\Factories;

use App\Models\CourseSection;
use App\Models\ScoreComponent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScoreComponent>
 */
class ScoreComponentFactory extends Factory
{
    protected $model = ScoreComponent::class;

    public function definition(): array
    {
        return [
            'course_section_id' => CourseSection::factory(),
            'component_name' => fake()->randomElement(['Quiz', 'Assignment', 'Midterm', 'Final']),
            'component_type' => fake()->randomElement(['QUIZ', 'ASSIGNMENT', 'MIDTERM', 'FINAL', 'ATTENDANCE', 'OTHER']),
            'max_score' => fake()->randomFloat(2, 10, 100),
            'weight_percentage' => fake()->randomFloat(2, 5, 40),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
