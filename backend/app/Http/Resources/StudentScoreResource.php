<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentScoreResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'enrollment_id' => $this->enrollment_id,
            'score_component_id' => $this->score_component_id,
            'raw_score' => $this->raw_score,
            'weighted_score' => $this->weighted_score,
            'score_component' => new ScoreComponentResource($this->whenLoaded('scoreComponent')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
