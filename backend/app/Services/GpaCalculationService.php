<?php

namespace App\Services;

use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Builder;

class GpaCalculationService
{
    public function calculateSemesterGpa(int $studentId, int $semesterId): ?float
    {
        $enrollments = $this->baseEnrollmentQuery($studentId, $semesterId)
            ->where('enrollments.is_gpa_counted', true)
            ->whereNotNull('enrollments.grade_point')
            ->get(['courses.credits', 'enrollments.grade_point']);

        $credits = $enrollments->sum('credits');

        if ($credits <= 0) {
            return null;
        }

        $points = $enrollments->sum(fn ($row): float => (float) $row->credits * (float) $row->grade_point);

        return round($points / $credits, 2);
    }

    public function calculateCumulativeGpa(int $studentId): ?float
    {
        $enrollments = $this->baseEnrollmentQuery($studentId)
            ->where('enrollments.is_gpa_counted', true)
            ->whereNotNull('enrollments.grade_point')
            ->get(['courses.credits', 'enrollments.grade_point']);

        $credits = $enrollments->sum('credits');

        if ($credits <= 0) {
            return null;
        }

        $points = $enrollments->sum(fn ($row): float => (float) $row->credits * (float) $row->grade_point);

        return round($points / $credits, 2);
    }

    public function calculateRegisteredCredits(int $studentId, int $semesterId): int
    {
        return (int) $this->baseEnrollmentQuery($studentId, $semesterId)->sum('courses.credits');
    }

    public function calculateEarnedCredits(int $studentId, int $semesterId): int
    {
        return (int) $this->baseEnrollmentQuery($studentId, $semesterId)
            ->where('enrollments.is_credit_earned', true)
            ->sum('courses.credits');
    }

    public function calculateGpaCredits(int $studentId, int $semesterId): int
    {
        return (int) $this->baseEnrollmentQuery($studentId, $semesterId)
            ->where('enrollments.is_gpa_counted', true)
            ->sum('courses.credits');
    }

    public function semesterSummary(int $studentId, int $semesterId): array
    {
        return [
            'registered_credits' => $this->calculateRegisteredCredits($studentId, $semesterId),
            'earned_credits' => $this->calculateEarnedCredits($studentId, $semesterId),
            'gpa_credits' => $this->calculateGpaCredits($studentId, $semesterId),
            'semester_gpa' => $this->calculateSemesterGpa($studentId, $semesterId),
        ];
    }

    /**
     * @return Builder<Enrollment>
     */
    private function baseEnrollmentQuery(int $studentId, ?int $semesterId = null): Builder
    {
        $query = Enrollment::query()
            ->where('enrollments.student_id', $studentId)
            ->join('course_sections', 'course_sections.id', '=', 'enrollments.course_section_id')
            ->join('courses', 'courses.id', '=', 'course_sections.course_id');

        if ($semesterId !== null) {
            $query->where('course_sections.semester_id', $semesterId);
        }

        return $query;
    }
}
