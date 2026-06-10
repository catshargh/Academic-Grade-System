<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class CurriculumCourseRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $curriculumCourse = $this->route('curriculum_course');

        return [
            'curriculum_year' => ['required', 'string', 'max:255'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('curriculum_courses')
                    ->where('curriculum_year', $this->input('curriculum_year'))
                    ->ignore($curriculumCourse?->id),
            ],
            'course_group' => ['required', 'string', 'max:255'],
            'is_required' => ['required', 'boolean'],
        ];
    }
}
