<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\EnrollmentResource;
use App\Models\Enrollment;
use App\Models\Semester;
use App\Services\GpaCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, GpaCalculationService $gpaCalculationService): JsonResponse
    {
        $studentId = $request->user()->id;

        $latestSemester = Semester::query()
            ->whereHas('courseSections.enrollments', fn ($query) => $query->where('student_id', $studentId))
            ->with('academicYear')
            ->newestFirst()
            ->first();

        if (! $latestSemester) {
            return $this->success([
                'current_semester' => null,
                'summary' => null,
                'latest_gpa' => null,
                'courses' => [],
            ], 'Student dashboard retrieved.');
        }

        $enrollments = Enrollment::query()
            ->with(['courseSection.course', 'courseSection.semester.academicYear'])
            ->where('student_id', $studentId)
            ->whereHas('courseSection', fn ($query) => $query->where('semester_id', $latestSemester->id))
            ->get();

        return $this->success([
            'current_semester' => $latestSemester,
            'summary' => $gpaCalculationService->semesterSummary($studentId, $latestSemester->id),
            'latest_gpa' => $gpaCalculationService->calculateSemesterGpa($studentId, $latestSemester->id),
            'cumulative_gpa' => $gpaCalculationService->calculateCumulativeGpa($studentId),
            'courses' => EnrollmentResource::collection($enrollments),
        ], 'Student dashboard retrieved.');
    }
}
