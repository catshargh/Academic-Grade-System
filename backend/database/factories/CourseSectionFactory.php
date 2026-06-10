<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseSection;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseSection>
 */
class CourseSectionFactory extends Factory
{
    protected $model = CourseSection::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'semester_id' => Semester::factory(),
            'teacher_id' => User::factory()->teacher(),
            'section_no' => fake()->numerify('###'),
            'grades_submitted_at' => null,
            'grades_submitted_by' => null,
            'grades_unlocked_at' => null,
            'grades_unlocked_by' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (CourseSection $courseSection): void {
            $courseSection->teachers()->syncWithoutDetaching([
                $courseSection->teacher_id => ['is_primary' => true],
            ]);
        });
    }
}
