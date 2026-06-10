<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseSectionGradeScaleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_section_id' => $this->course_section_id,
            'grade' => $this->grade,
            'min_score' => $this->min_score,
            'max_score' => $this->max_score,
            'grade_point' => $this->grade_point,
            'is_passed' => $this->is_passed,
            'is_gpa_counted' => $this->is_gpa_counted,
            'is_credit_earned' => $this->is_credit_earned,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
