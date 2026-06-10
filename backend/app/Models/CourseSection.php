<?php

namespace App\Models;

use Database\Factories\CourseSectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseSection extends Model
{
    /** @use HasFactory<CourseSectionFactory> */
    use HasFactory;

    protected $fillable = [
        'course_id',
        'semester_id',
        'teacher_id',
        'section_no',
        'grades_submitted_at',
        'grades_submitted_by',
        'grades_unlocked_at',
        'grades_unlocked_by',
    ];

    protected function casts(): array
    {
        return [
            'grades_submitted_at' => 'datetime',
            'grades_unlocked_at' => 'datetime',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_section_teachers', 'course_section_id', 'teacher_id')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function hasTeacher(User|int $teacher): bool
    {
        $teacherId = $teacher instanceof User ? $teacher->id : $teacher;

        if ((int) $this->teacher_id === $teacherId) {
            return true;
        }

        if ($this->relationLoaded('teachers')) {
            return $this->teachers->contains('id', $teacherId);
        }

        return $this->teachers()->whereKey($teacherId)->exists();
    }

    public function gradeSubmitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'grades_submitted_by');
    }

    public function gradeUnlocker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'grades_unlocked_by');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function scoreComponents(): HasMany
    {
        return $this->hasMany(ScoreComponent::class)->orderBy('sort_order');
    }

    public function gradeCriteria(): HasMany
    {
        return $this->hasMany(CourseSectionGradeScale::class)->orderBy('id');
    }

    public function gradesAreLocked(): bool
    {
        if ($this->grades_submitted_at === null) {
            return false;
        }

        if ($this->grades_unlocked_at === null) {
            return true;
        }

        return $this->grades_unlocked_at->lessThanOrEqualTo($this->grades_submitted_at);
    }
}
