<?php

namespace Database\Factories;

use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'student_id' => User::factory()->student(),
            'course_section_id' => CourseSection::factory(),
            'enrollment_status' => 'enrolled',
            'total_score' => null,
            'final_grade' => null,
            'grade_point' => null,
            'is_gpa_counted' => true,
            'is_credit_earned' => false,
        ];
    }

    public function completedA(): static
    {
        return $this->state(fn (array $attributes) => [
            'enrollment_status' => 'completed',
            'total_score' => fake()->randomFloat(2, 80, 100),
            'final_grade' => 'A',
            'grade_point' => 4.00,
            'is_gpa_counted' => true,
            'is_credit_earned' => true,
        ]);
    }
}
