<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\CourseSectionResource;
use App\Models\CourseSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseSectionController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $sections = CourseSection::query()
            ->with(['course', 'semester.academicYear', 'teacher', 'teachers'])
            ->where(function ($query) use ($request): void {
                $query->where('teacher_id', $request->user()->id)
                    ->orWhereHas('teachers', fn ($query) => $query->whereKey($request->user()->id));
            })
            ->orderByDesc('id')
            ->get();

        return $this->success(CourseSectionResource::collection($sections), 'Teacher course sections retrieved.');
    }

    public function show(Request $request, CourseSection $courseSection): JsonResponse
    {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only access your assigned course sections.', [], 403);
        }

        return $this->success(
            new CourseSectionResource($courseSection->load([
                'course',
                'semester.academicYear',
                'teacher',
                'teachers',
                'enrollments.student.studentProfile',
                'scoreComponents',
                'gradeCriteria',
            ])),
            'Course section detail retrieved.'
        );
    }
}
