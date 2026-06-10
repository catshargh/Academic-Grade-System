<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Semester>
 */
class SemesterFactory extends Factory
{
    protected $model = Semester::class;

    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'semester_no' => fake()->numberBetween(1, 3),
            'start_date' => now()->startOfYear()->toDateString(),
            'end_date' => now()->startOfYear()->addMonths(4)->toDateString(),
        ];
    }
}
