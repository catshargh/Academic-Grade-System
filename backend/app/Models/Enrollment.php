<?php

namespace App\Models;

use Database\Factories\EnrollmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    /** @use HasFactory<EnrollmentFactory> */
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_section_id',
        'enrollment_status',
        'total_score',
        'final_grade',
        'grade_point',
        'is_gpa_counted',
        'is_credit_earned',
    ];

    protected function casts(): array
    {
        return [
            'total_score' => 'decimal:2',
            'grade_point' => 'decimal:2',
            'is_gpa_counted' => 'boolean',
            'is_credit_earned' => 'boolean',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function courseSection(): BelongsTo
    {
        return $this->belongsTo(CourseSection::class);
    }

    public function studentScores(): HasMany
    {
        return $this->hasMany(StudentScore::class);
    }
}
