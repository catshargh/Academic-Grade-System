<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\SemesterRequest;
use App\Models\Semester;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        return $this->success(
            Semester::with('academicYear')->newestFirst()->paginate((int) $request->input('per_page', 15)),
            'Semesters retrieved.'
        );
    }

    public function store(SemesterRequest $request): JsonResponse
    {
        $semester = Semester::create($request->validated());

        return $this->success($semester->load('academicYear'), 'Semester created.', 201);
    }

    public function show(Semester $semester): JsonResponse
    {
        return $this->success($semester->load(['academicYear', 'courseSections.course']), 'Semester retrieved.');
    }

    public function update(SemesterRequest $request, Semester $semester): JsonResponse
    {
        $semester->update($request->validated());

        return $this->success($semester->refresh()->load('academicYear'), 'Semester updated.');
    }

    public function destroy(Semester $semester): JsonResponse
    {
        $semester->delete();

        return $this->success(null, 'Semester deleted.');
    }
}
