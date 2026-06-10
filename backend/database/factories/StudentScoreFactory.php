<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\ScoreComponent;
use App\Models\StudentScore;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentScore>
 */
class StudentScoreFactory extends Factory
{
    protected $model = StudentScore::class;

    public function definition(): array
    {
        return [
            'enrollment_id' => Enrollment::factory(),
            'score_component_id' => ScoreComponent::factory(),
            'raw_score' => fake()->randomFloat(2, 0, 100),
            'weighted_score' => fake()->randomFloat(2, 0, 100),
        ];
    }
}
