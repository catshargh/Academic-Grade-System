<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class CourseSectionRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        $teacherIds = $this->input('teacher_ids');

        if ($teacherIds === null && $this->filled('teacher_id')) {
            $teacherIds = [$this->input('teacher_id')];
        }

        if (is_array($teacherIds)) {
            $teacherIds = collect($teacherIds)
                ->filter(fn ($teacherId): bool => $teacherId !== null && $teacherId !== '')
                ->map(fn ($teacherId): int => (int) $teacherId)
                ->unique()
                ->values()
                ->all();
        }

        $this->merge([
            'teacher_ids' => $teacherIds,
            'teacher_id' => $this->input('teacher_id') ?: (is_array($teacherIds) ? ($teacherIds[0] ?? null) : null),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $courseSection = $this->route('course_section');

        return [
            'course_id' => ['required', 'exists:courses,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'teacher_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
            'teacher_ids' => ['required', 'array', 'min:1'],
            'teacher_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
            'section_no' => [
                'required',
                'string',
                'max:255',
                Rule::unique('course_sections')
                    ->where('course_id', $this->input('course_id'))
                    ->where('semester_id', $this->input('semester_id'))
                    ->ignore($courseSection?->id),
            ],
        ];
    }
}
