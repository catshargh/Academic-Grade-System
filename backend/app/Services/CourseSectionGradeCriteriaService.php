<?php

namespace App\Services;

use App\Models\CourseSection;
use App\Models\GradeScale;

class CourseSectionGradeCriteriaService
{
    public function copyDefaults(CourseSection $courseSection, bool $replace = false): void
    {
        if ($replace) {
            $courseSection->gradeCriteria()->delete();
        }

        $existingGrades = $courseSection->gradeCriteria()->pluck('grade')->all();

        GradeScale::orderBy('id')->get()->each(function (GradeScale $gradeScale) use ($courseSection, $existingGrades): void {
            if (in_array($gradeScale->grade, $existingGrades, true)) {
                return;
            }

            $courseSection->gradeCriteria()->create([
                'grade' => $gradeScale->grade,
                'min_score' => $gradeScale->min_score,
                'max_score' => $gradeScale->max_score,
                'grade_point' => $gradeScale->grade_point,
                'is_passed' => $gradeScale->is_passed,
                'is_gpa_counted' => $gradeScale->is_gpa_counted,
                'is_credit_earned' => $gradeScale->is_credit_earned,
            ]);
        });
    }
}
