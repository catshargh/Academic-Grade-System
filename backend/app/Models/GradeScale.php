<?php

namespace App\Models;

use Database\Factories\GradeScaleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeScale extends Model
{
    /** @use HasFactory<GradeScaleFactory> */
    use HasFactory;

    protected $fillable = [
        'grade',
        'min_score',
        'max_score',
        'grade_point',
        'is_passed',
        'is_gpa_counted',
        'is_credit_earned',
    ];

    protected function casts(): array
    {
        return [
            'min_score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'grade_point' => 'decimal:2',
            'is_passed' => 'boolean',
            'is_gpa_counted' => 'boolean',
            'is_credit_earned' => 'boolean',
        ];
    }
}
