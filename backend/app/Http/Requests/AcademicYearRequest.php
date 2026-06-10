<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AcademicYearRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $academicYear = $this->route('academic_year');

        return [
            'year_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('academic_years', 'year_name')->ignore($academicYear?->id),
            ],
        ];
    }
}
