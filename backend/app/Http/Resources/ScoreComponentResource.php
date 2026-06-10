<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScoreComponentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_section_id' => $this->course_section_id,
            'component_name' => $this->component_name,
            'component_type' => $this->component_type,
            'max_score' => $this->max_score,
            'weight_percentage' => $this->weight_percentage,
            'sort_order' => $this->sort_order,
            'student_scores' => StudentScoreResource::collection($this->whenLoaded('studentScores')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
