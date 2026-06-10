<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\CurriculumCourseRequest;
use App\Models\CurriculumCourse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurriculumCourseController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $curriculumCourses = CurriculumCourse::query()
            ->with('course')
            ->when($request->filled('curriculum_year'), fn ($query) => $query->where('curriculum_year', $request->input('curriculum_year')))
            ->when($request->filled('course_group'), fn ($query) => $query->where('course_group', $request->input('course_group')))
            ->orderBy('curriculum_year')
            ->paginate((int) $request->input('per_page', 15));

        return $this->success($curriculumCourses, 'Curriculum courses retrieved.');
    }

    public function store(CurriculumCourseRequest $request): JsonResponse
    {
        $curriculumCourse = CurriculumCourse::create($request->validated());

        return $this->success($curriculumCourse->load('course'), 'Curriculum course created.', 201);
    }

    public function show(CurriculumCourse $curriculumCourse): JsonResponse
    {
        return $this->success($curriculumCourse->load('course'), 'Curriculum course retrieved.');
    }

    public function update(CurriculumCourseRequest $request, CurriculumCourse $curriculumCourse): JsonResponse
    {
        $curriculumCourse->update($request->validated());

        return $this->success($curriculumCourse->refresh()->load('course'), 'Curriculum course updated.');
    }

    public function destroy(CurriculumCourse $curriculumCourse): JsonResponse
    {
        $curriculumCourse->delete();

        return $this->success(null, 'Curriculum course deleted.');
    }
}
