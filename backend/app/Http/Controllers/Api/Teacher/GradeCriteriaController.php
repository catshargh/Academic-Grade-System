<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\CourseSectionGradeScaleRequest;
use App\Http\Resources\CourseSectionGradeScaleResource;
use App\Models\CourseSection;
use App\Models\CourseSectionGradeScale;
use App\Services\CourseSectionGradeCriteriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GradeCriteriaController extends Controller
{
    use ApiResponse;

    public function index(Request $request, CourseSection $courseSection): JsonResponse
    {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only access your assigned course sections.', [], 403);
        }

        return $this->success(
            CourseSectionGradeScaleResource::collection($courseSection->gradeCriteria()->get()),
            'Course section grade criteria retrieved.'
        );
    }

    public function store(CourseSectionGradeScaleRequest $request, CourseSection $courseSection): JsonResponse
    {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ($courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $gradeCriterion = $courseSection->gradeCriteria()->create($request->validated());

        return $this->success(new CourseSectionGradeScaleResource($gradeCriterion), 'Grade criterion created.', 201);
    }

    public function update(
        CourseSectionGradeScaleRequest $request,
        CourseSection $courseSection,
        CourseSectionGradeScale $gradeCriterion
    ): JsonResponse {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ((int) $gradeCriterion->course_section_id !== (int) $courseSection->id) {
            return $this->error('Grade criterion does not belong to this course section.', [], 422);
        }

        if ($courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $gradeCriterion->update($request->validated());

        return $this->success(new CourseSectionGradeScaleResource($gradeCriterion->refresh()), 'Grade criterion updated.');
    }

    public function destroy(
        Request $request,
        CourseSection $courseSection,
        CourseSectionGradeScale $gradeCriterion
    ): JsonResponse {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ((int) $gradeCriterion->course_section_id !== (int) $courseSection->id) {
            return $this->error('Grade criterion does not belong to this course section.', [], 422);
        }

        if ($courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $gradeCriterion->delete();

        return $this->success(null, 'Grade criterion deleted.');
    }

    public function resetDefaults(
        Request $request,
        CourseSection $courseSection,
        CourseSectionGradeCriteriaService $gradeCriteriaService
    ): JsonResponse {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ($courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $gradeCriteriaService->copyDefaults($courseSection, true);

        return $this->success(
            CourseSectionGradeScaleResource::collection($courseSection->gradeCriteria()->get()),
            'Grade criteria reset to global defaults.'
        );
    }
}
