<?php

namespace Database\Factories;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeacherProfile>
 */
class TeacherProfileFactory extends Factory
{
    protected $model = TeacherProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->teacher(),
            'teacher_code' => fake()->unique()->bothify('T#####'),
            'department' => fake()->randomElement(['Computer Engineering', 'General Education', 'Physics']),
        ];
    }
}
