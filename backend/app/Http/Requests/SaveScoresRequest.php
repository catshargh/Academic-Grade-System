<?php

namespace App\Http\Requests;

class SaveScoresRequest extends ApiFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'scores' => ['required', 'array', 'min:1'],
            'scores.*.enrollment_id' => ['required', 'exists:enrollments,id'],
            'scores.*.score_component_id' => ['required', 'exists:score_components,id'],
            'scores.*.raw_score' => ['required', 'numeric', 'min:0'],
        ];
    }
}
