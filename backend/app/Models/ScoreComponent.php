<?php

namespace App\Models;

use Database\Factories\ScoreComponentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScoreComponent extends Model
{
    /** @use HasFactory<ScoreComponentFactory> */
    use HasFactory;

    protected $fillable = [
        'course_section_id',
        'component_name',
        'component_type',
        'max_score',
        'weight_percentage',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'max_score' => 'decimal:2',
            'weight_percentage' => 'decimal:2',
            'sort_order' => 'integer',
        ];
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
