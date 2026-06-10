<?php

namespace App\Models;

use Database\Factories\CurriculumCourseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumCourse extends Model
{
    /** @use HasFactory<CurriculumCourseFactory> */
    use HasFactory;

    protected $fillable = [
        'curriculum_year',
        'course_id',
        'course_group',
        'is_required',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
