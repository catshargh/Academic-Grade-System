<?php

namespace App\Services;

use App\Models\CourseSectionGradeScale;
use App\Models\Enrollment;
use App\Models\GradeScale;
use App\Models\StudentScore;
use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;

class GradeCalculationService
{
    public function calculateWeightedScore(float $rawScore, float $maxScore, float $weightPercentage): float
    {
        if ($maxScore <= 0) {
            throw new InvalidArgumentException('Max score must be greater than zero.');
        }

        return round(($rawScore / $maxScore) * $weightPercentage, 2);
    }

    public function calculateEnrollmentTotal(Enrollment $enrollment): float
    {
        $enrollment->loadMissing('studentScores.scoreComponent');

        $total = $enrollment->studentScores->sum(function (StudentScore $studentScore): float {
            $weightedScore = $this->calculateWeightedScore(
                (float) $studentScore->raw_score,
                (float) $studentScore->scoreComponent->max_score,
                (float) $studentScore->scoreComponent->weight_percentage
            );

            if ((float) $studentScore->weighted_score !== $weightedScore) {
                $studentScore->update(['weighted_score' => $weightedScore]);
            }

            return $weightedScore;
        });

        return round((float) $total, 2);
    }

    public function convertScoreToGrade(float $totalScore, ?int $courseSectionId = null): GradeScale|CourseSectionGradeScale|null
    {
        $scoreForGradeLookup = round($totalScore, 0, PHP_ROUND_HALF_UP);

        if ($courseSectionId !== null) {
            $sectionScaleQuery = CourseSectionGradeScale::query()->where('course_section_id', $courseSectionId);

            if ($sectionScaleQuery->exists()) {
                return $this->matchingScale(
                    CourseSectionGradeScale::query()->where('course_section_id', $courseSectionId),
                    $scoreForGradeLookup
                );
            }
        }

        return $this->matchingScale(GradeScale::query(), $scoreForGradeLookup);
    }

    public function updateEnrollmentGrade(Enrollment $enrollment): Enrollment
    {
        if ($enrollment->enrollment_status === 'withdrawn' || $enrollment->final_grade === 'W') {
            $withdrawnScale = $this->scaleByGrade('W', $enrollment->course_section_id);

            $enrollment->update([
                'enrollment_status' => 'withdrawn',
                'final_grade' => 'W',
                'grade_point' => null,
                'is_gpa_counted' => $withdrawnScale?->is_gpa_counted ?? false,
                'is_credit_earned' => $withdrawnScale?->is_credit_earned ?? false,
            ]);

            return $enrollment->refresh();
        }

        $totalScore = $this->calculateEnrollmentTotal($enrollment);
        $gradeScale = $this->convertScoreToGrade($totalScore, $enrollment->course_section_id);

        $enrollment->update([
            'enrollment_status' => 'completed',
            'total_score' => $totalScore,
            'final_grade' => $gradeScale?->grade,
            'grade_point' => $gradeScale?->grade_point,
            'is_gpa_counted' => $gradeScale?->is_gpa_counted ?? false,
            'is_credit_earned' => $gradeScale?->is_credit_earned ?? false,
        ]);

        return $enrollment->refresh();
    }

    private function matchingScale(Builder $query, float $score): GradeScale|CourseSectionGradeScale|null
    {
        return $query
            ->whereNotNull('min_score')
            ->whereNotNull('max_score')
            ->where('min_score', '<=', $score)
            ->where('max_score', '>=', $score)
            ->orderByDesc('min_score')
            ->first();
    }

    private function scaleByGrade(string $grade, int $courseSectionId): GradeScale|CourseSectionGradeScale|null
    {
        return CourseSectionGradeScale::query()
            ->where('course_section_id', $courseSectionId)
            ->where('grade', $grade)
            ->first()
            ?? GradeScale::where('grade', $grade)->first();
    }
}
