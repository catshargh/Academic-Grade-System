<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_code',
        'course_name_th',
        'course_name_en',
        'credits',
        'lecture_hours',
        'practice_hours',
        'self_study_hours',
        'evaluation_type',
    ];

    protected function casts(): array
    {
        return [
            'credits' => 'integer',
            'lecture_hours' => 'integer',
            'practice_hours' => 'integer',
            'self_study_hours' => 'integer',
        ];
    }

    public function courseSections(): HasMany
    {
        return $this->hasMany(CourseSection::class);
    }

    public function curriculumCourses(): HasMany
    {
        return $this->hasMany(CurriculumCourse::class);
    }
}
