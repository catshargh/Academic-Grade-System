<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class GradeScaleRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $gradeScale = $this->route('grade_scale');

        return [
            'grade' => [
                'required',
                'string',
                'max:5',
                Rule::unique('grade_scales', 'grade')->ignore($gradeScale?->id),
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
