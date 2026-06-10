<?php

namespace App\Http\Controllers\Api\Student;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $semesters = Semester::query()
            ->with('academicYear')
            ->whereHas('courseSections.enrollments', fn ($query) => $query->where('student_id', $request->user()->id))
            ->newestFirst()
            ->get();

        return $this->success($semesters, 'Student semesters retrieved.');
    }
}
