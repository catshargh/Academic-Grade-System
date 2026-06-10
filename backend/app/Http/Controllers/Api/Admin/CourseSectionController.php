<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\CourseSectionRequest;
use App\Http\Resources\CourseSectionResource;
use App\Models\CourseSection;
use App\Services\CourseSectionGradeCriteriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class CourseSectionController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $sections = CourseSection::query()
            ->with(['course', 'semester.academicYear', 'teacher.teacherProfile', 'teachers.teacherProfile'])
            ->when($request->filled('semester_id'), fn ($query) => $query->where('semester_id', $request->input('semester_id')))
            ->when($request->filled('teacher_id'), function ($query) use ($request) {
                $teacherId = (int) $request->input('teacher_id');

                $query->where(function ($query) use ($teacherId): void {
                    $query->where('teacher_id', $teacherId)
                        ->orWhereHas('teachers', fn ($query) => $query->whereKey($teacherId));
                });
            })
            ->orderByDesc('id')
            ->paginate((int) $request->input('per_page', 15));

        return $this->success(CourseSectionResource::collection($sections), 'Course sections retrieved.');
    }

    public function store(CourseSectionRequest $request, CourseSectionGradeCriteriaService $gradeCriteriaService): JsonResponse
    {
        $validated = $request->validated();
        $section = CourseSection::create(Arr::except($validated, ['teacher_ids']));
        $this->syncTeachers($section, $validated['teacher_ids']);
        $gradeCriteriaService->copyDefaults($section);

        return $this->success(new CourseSectionResource($section->load(['course', 'semester.academicYear', 'teacher', 'teachers'])), 'Course section created.', 201);
    }

    public function show(CourseSection $courseSection): JsonResponse
    {
        return $this->success(
            new CourseSectionResource($courseSection->load(['course', 'semester.academicYear', 'teacher', 'teachers', 'enrollments.student.studentProfile', 'scoreComponents', 'gradeCriteria'])),
            'Course section retrieved.'
        );
    }

    public function update(CourseSectionRequest $request, CourseSection $courseSection): JsonResponse
    {
        $validated = $request->validated();
        $courseSection->update(Arr::except($validated, ['teacher_ids']));
        $this->syncTeachers($courseSection, $validated['teacher_ids']);

        return $this->success(new CourseSectionResource($courseSection->refresh()->load(['course', 'semester.academicYear', 'teacher', 'teachers'])), 'Course section updated.');
    }

    public function destroy(CourseSection $courseSection): JsonResponse
    {
        $courseSection->delete();

        return $this->success(null, 'Course section deleted.');
    }

    public function unlockGrades(Request $request, CourseSection $courseSection): JsonResponse
    {
        $courseSection->update([
            'grades_unlocked_at' => now(),
            'grades_unlocked_by' => $request->user()->id,
        ]);

        return $this->success(new CourseSectionResource($courseSection->refresh()), 'Grades unlocked.');
    }

    /**
     * @param  array<int, int>  $teacherIds
     */
    private function syncTeachers(CourseSection $courseSection, array $teacherIds): void
    {
        $teacherIds = collect($teacherIds)->unique()->values()->all();
        $primaryTeacherId = $teacherIds[0];

        if ((int) $courseSection->teacher_id !== $primaryTeacherId) {
            $courseSection->update(['teacher_id' => $primaryTeacherId]);
        }

        $courseSection->teachers()->sync(
            collect($teacherIds)->mapWithKeys(fn (int $teacherId): array => [
                $teacherId => ['is_primary' => $teacherId === $primaryTeacherId],
            ])->all()
        );
    }
}
