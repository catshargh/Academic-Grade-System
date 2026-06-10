<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\StudentScoreResource;
use App\Models\Enrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    use ApiResponse;

    public function show(Request $request, Enrollment $enrollment): JsonResponse
    {
        if ((int) $enrollment->student_id !== (int) $request->user()->id) {
            return $this->error('You can only view your own scores.', [], 403);
        }

        $enrollment->load([
            'courseSection.course',
            'courseSection.semester.academicYear',
            'studentScores.scoreComponent',
        ]);

        return $this->success([
            'enrollment' => [
                'id' => $enrollment->id,
                'course' => $enrollment->courseSection->course,
                'semester' => $enrollment->courseSection->semester,
                'total_score' => $enrollment->total_score,
                'final_grade' => $enrollment->final_grade,
                'grade_point' => $enrollment->grade_point,
            ],
            'scores' => StudentScoreResource::collection($enrollment->studentScores),
        ], 'Course score detail retrieved.');
    }
}
