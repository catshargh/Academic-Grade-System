<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class SemesterRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $semester = $this->route('semester');

        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'semester_no' => [
                'required',
                'integer',
                'between:1,3',
                Rule::unique('semesters')
                    ->where('academic_year_id', $this->input('academic_year_id'))
                    ->ignore($semester?->id),
            ],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }
}
