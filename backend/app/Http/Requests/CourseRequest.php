<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class CourseRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'course_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses', 'course_code')->ignore($course?->id),
            ],
            'course_name_th' => ['required', 'string', 'max:255'],
            'course_name_en' => ['nullable', 'string', 'max:255'],
            'credits' => ['required', 'integer', 'min:1'],
            'lecture_hours' => ['required', 'integer', 'min:0'],
            'practice_hours' => ['required', 'integer', 'min:0'],
            'self_study_hours' => ['required', 'integer', 'min:0'],
            'evaluation_type' => ['required', 'in:LETTER_GRADE,PASS_FAIL'],
        ];
    }
}
