<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\TranscriptResource;
use App\Models\Semester;
use App\Services\TranscriptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TranscriptController extends Controller
{
    use ApiResponse;

    public function semester(Request $request, int $semesterId, TranscriptService $transcriptService): JsonResponse
    {
        $hasEnrollment = Semester::whereKey($semesterId)
            ->whereHas('courseSections.enrollments', fn ($query) => $query->where('student_id', $request->user()->id))
            ->exists();

        if (! $hasEnrollment) {
            return $this->error('You can only view your own enrolled semester transcript.', [], 403);
        }

        return $this->success(
            new TranscriptResource($transcriptService->getSemesterTranscript($request->user()->id, $semesterId)),
            'Semester transcript retrieved.'
        );
    }

    public function full(Request $request, TranscriptService $transcriptService): JsonResponse
    {
        return $this->success(
            new TranscriptResource($transcriptService->getFullTranscript($request->user()->id)),
            'Full transcript retrieved.'
        );
    }
}
