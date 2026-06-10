<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseSectionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_id' => $this->course_id,
            'semester_id' => $this->semester_id,
            'teacher_id' => $this->teacher_id,
            'teacher_ids' => $this->when(
                $this->relationLoaded('teachers'),
                fn () => $this->teachers->pluck('id')->values()
            ),
            'section_no' => $this->section_no,
            'grades_submitted_at' => $this->grades_submitted_at,
            'grades_unlocked_at' => $this->grades_unlocked_at,
            'grades_locked' => $this->gradesAreLocked(),
            'course' => new CourseResource($this->whenLoaded('course')),
            'semester' => $this->whenLoaded('semester'),
            'teacher' => new UserResource($this->whenLoaded('teacher')),
            'teachers' => UserResource::collection($this->whenLoaded('teachers')),
            'enrollments' => EnrollmentResource::collection($this->whenLoaded('enrollments')),
            'score_components' => ScoreComponentResource::collection($this->whenLoaded('scoreComponents')),
            'grade_criteria' => CourseSectionGradeScaleResource::collection($this->whenLoaded('gradeCriteria')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
