<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'course_section_id' => $this->course_section_id,
            'enrollment_status' => $this->enrollment_status,
            'total_score' => $this->total_score,
            'final_grade' => $this->final_grade,
            'grade_point' => $this->grade_point,
            'is_gpa_counted' => $this->is_gpa_counted,
            'is_credit_earned' => $this->is_credit_earned,
            'student' => new UserResource($this->whenLoaded('student')),
            'course_section' => new CourseSectionResource($this->whenLoaded('courseSection')),
            'student_scores' => StudentScoreResource::collection($this->whenLoaded('studentScores')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
