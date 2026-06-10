<?php

namespace Database\Factories;

use App\Models\GradeScale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GradeScale>
 */
class GradeScaleFactory extends Factory
{
    protected $model = GradeScale::class;

    public function definition(): array
    {
        return [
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
