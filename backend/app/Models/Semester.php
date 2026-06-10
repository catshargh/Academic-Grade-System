<?php

namespace App\Models;

use Database\Factories\SemesterFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model
{
    /** @use HasFactory<SemesterFactory> */
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'semester_no',
        'start_date',
        'end_date',
    ];

    protected function casts(): array
    {
        return [
            'semester_no' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function scopeNewestFirst(Builder $query): Builder
    {
        return $query
            ->orderByDesc(
                AcademicYear::query()
                    ->select('year_name')
                    ->whereColumn('academic_years.id', 'semesters.academic_year_id')
                    ->limit(1)
            )
            ->orderByDesc('semesters.semester_no')
            ->orderByDesc('semesters.start_date')
            ->orderByDesc('semesters.id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function courseSections(): HasMany
    {
        return $this->hasMany(CourseSection::class);
    }
}
