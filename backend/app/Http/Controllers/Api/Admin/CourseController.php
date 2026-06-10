<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $courses = Course::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $query->where('course_code', 'like', '%'.$request->input('search').'%')
                    ->orWhere('course_name_th', 'like', '%'.$request->input('search').'%')
                    ->orWhere('course_name_en', 'like', '%'.$request->input('search').'%');
            })
            ->orderBy('course_code')
            ->paginate((int) $request->input('per_page', 15));

        return $this->success(CourseResource::collection($courses), 'Courses retrieved.');
    }

    public function store(CourseRequest $request): JsonResponse
    {
        $course = Course::create($request->validated());

        return $this->success(new CourseResource($course), 'Course created.', 201);
    }

    public function show(Course $course): JsonResponse
    {
        return $this->success(new CourseResource($course->load(['courseSections.semester.academicYear', 'curriculumCourses'])), 'Course retrieved.');
    }

    public function update(CourseRequest $request, Course $course): JsonResponse
    {
        $course->update($request->validated());

        return $this->success(new CourseResource($course->refresh()), 'Course updated.');
    }

    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return $this->success(null, 'Course deleted.');
    }
}
