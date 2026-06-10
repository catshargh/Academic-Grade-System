<?php

namespace Database\Seeders;

use App\Models\GradeScale;
use Illuminate\Database\Seeder;

class GradeScaleSeeder extends Seeder
{
    /**
     * Seed grade conversion rules.
     */
    public function run(): void
    {
        $gradeScales = [
            ['grade' => 'A', 'min_score' => 80.00, 'max_score' => 100.00, 'grade_point' => 4.00, 'is_passed' => true, 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['grade' => 'B+', 'min_score' => 75.00, 'max_score' => 79.99, 'grade_point' => 3.50, 'is_passed' => true, 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['grade' => 'B', 'min_score' => 70.00, 'max_score' => 74.99, 'grade_point' => 3.00, 'is_passed' => true, 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['grade' => 'C+', 'min_score' => 65.00, 'max_score' => 69.99, 'grade_point' => 2.50, 'is_passed' => true, 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['grade' => 'C', 'min_score' => 60.00, 'max_score' => 64.99, 'grade_point' => 2.00, 'is_passed' => true, 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['grade' => 'D+', 'min_score' => 55.00, 'max_score' => 59.99, 'grade_point' => 1.50, 'is_passed' => true, 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['grade' => 'D', 'min_score' => 50.00, 'max_score' => 54.99, 'grade_point' => 1.00, 'is_passed' => true, 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['grade' => 'F', 'min_score' => 0.00, 'max_score' => 49.99, 'grade_point' => 0.00, 'is_passed' => false, 'is_gpa_counted' => true, 'is_credit_earned' => false],
            ['grade' => 'W', 'min_score' => null, 'max_score' => null, 'grade_point' => null, 'is_passed' => false, 'is_gpa_counted' => false, 'is_credit_earned' => false],
            ['grade' => 'I', 'min_score' => null, 'max_score' => null, 'grade_point' => null, 'is_passed' => false, 'is_gpa_counted' => false, 'is_credit_earned' => false],
            ['grade' => 'P', 'min_score' => null, 'max_score' => null, 'grade_point' => null, 'is_passed' => true, 'is_gpa_counted' => false, 'is_credit_earned' => true],
        ];

        foreach ($gradeScales as $gradeScale) {
            GradeScale::updateOrCreate(
                ['grade' => $gradeScale['grade']],
                $gradeScale
            );
        }
    }
}
