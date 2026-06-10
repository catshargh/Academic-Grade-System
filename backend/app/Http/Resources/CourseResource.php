<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course_code' => $this->course_code,
            'course_name_th' => $this->course_name_th,
            'course_name_en' => $this->course_name_en,
            'credits' => $this->credits,
            'lecture_hours' => $this->lecture_hours,
            'practice_hours' => $this->practice_hours,
            'self_study_hours' => $this->self_study_hours,
            'evaluation_type' => $this->evaluation_type,
            'course_sections' => CourseSectionResource::collection($this->whenLoaded('courseSections')),
            'curriculum_courses' => $this->whenLoaded('curriculumCourses'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
