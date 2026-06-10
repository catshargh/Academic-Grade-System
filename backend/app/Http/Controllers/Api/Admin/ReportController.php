<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\TranscriptResource;
use App\Models\Enrollment;
use App\Models\Semester;
use App\Services\GpaCalculationService;
use App\Services\TranscriptService;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    use ApiResponse;

    public function semester(int $semesterId, GpaCalculationService $gpaCalculationService): JsonResponse
    {
        $semester = Semester::with('academicYear')->findOrFail($semesterId);

        $studentIds = Enrollment::query()
            ->whereHas('courseSection', fn ($query) => $query->where('semester_id', $semesterId))
            ->distinct()
            ->pluck('student_id');

        $studentSummaries = $studentIds->map(fn (int $studentId): array => [
            'student_id' => $studentId,
            ...$gpaCalculationService->semesterSummary($studentId, $semesterId),
        ]);

        return $this->success([
            'semester' => $semester,
            'total_students' => $studentIds->count(),
            'total_enrollments' => Enrollment::whereHas('courseSection', fn ($query) => $query->where('semester_id', $semesterId))->count(),
            'students' => $studentSummaries,
        ], 'Semester report retrieved.');
    }

    public function studentTranscript(int $studentId, TranscriptService $transcriptService): JsonResponse
    {
        return $this->success(new TranscriptResource($transcriptService->getFullTranscript($studentId)), 'Student transcript retrieved.');
    }
}
