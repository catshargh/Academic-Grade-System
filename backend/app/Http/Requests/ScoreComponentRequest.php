<?php

namespace App\Http\Requests;

class ScoreComponentRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'component_name' => ['required', 'string', 'max:255'],
            'component_type' => ['required', 'in:QUIZ,ASSIGNMENT,MIDTERM,FINAL,ATTENDANCE,OTHER'],
            'max_score' => ['required', 'numeric', 'gt:0', 'max:9999.99'],
            'weight_percentage' => ['required', 'numeric', 'between:0,100'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
