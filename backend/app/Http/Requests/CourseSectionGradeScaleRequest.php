<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class CourseSectionGradeScaleRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $courseSection = $this->route('course_section');
        $gradeCriterion = $this->route('grade_criterion');

        return [
            'grade' => [
                'required',
                'string',
                'max:5',
                Rule::unique('course_section_grade_scales', 'grade')
                    ->where('course_section_id', $courseSection?->id)
                    ->ignore($gradeCriterion?->id),
            ],
            'min_score' => ['nullable', 'numeric', 'between:0,100'],
            'max_score' => ['nullable', 'numeric', 'between:0,100', 'gte:min_score'],
            'grade_point' => ['nullable', 'numeric', 'between:0,4'],
            'is_passed' => ['required', 'boolean'],
            'is_gpa_counted' => ['required', 'boolean'],
            'is_credit_earned' => ['required', 'boolean'],
        ];
    }
}
