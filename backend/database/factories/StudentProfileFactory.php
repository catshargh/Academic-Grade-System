<?php

namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    protected $model = StudentProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'student_code' => fake()->unique()->numerify('########'),
            'faculty' => fake()->randomElement(['Engineering', 'Science', 'Business']),
            'major' => fake()->randomElement(['Computer Engineering', 'Software Engineering', 'Information Technology']),
            'curriculum_year' => (string) fake()->numberBetween(2560, 2570),
        ];
    }
}
