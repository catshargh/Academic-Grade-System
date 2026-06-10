<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_section_grade_scales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_section_id')->constrained()->cascadeOnDelete();
            $table->string('grade', 5);
            $table->decimal('min_score', 5, 2)->nullable();
            $table->decimal('max_score', 5, 2)->nullable();
            $table->decimal('grade_point', 3, 2)->nullable();
            $table->boolean('is_passed');
            $table->boolean('is_gpa_counted');
            $table->boolean('is_credit_earned');
            $table->timestamps();

            $table->unique(['course_section_id', 'grade']);
        });

        $this->copyExistingGlobalScalesToSections();
        $this->addPostgresCheckConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_section_grade_scales');
    }

    private function copyExistingGlobalScalesToSections(): void
    {
        $courseSections = DB::table('course_sections')->pluck('id');
        $gradeScales = DB::table('grade_scales')->orderBy('id')->get();

        if ($courseSections->isEmpty() || $gradeScales->isEmpty()) {
            return;
        }

        $now = now();
        $rows = [];

        foreach ($courseSections as $courseSectionId) {
            foreach ($gradeScales as $gradeScale) {
                $rows[] = [
                    'course_section_id' => $courseSectionId,
                    'grade' => $gradeScale->grade,
                    'min_score' => $gradeScale->min_score,
                    'max_score' => $gradeScale->max_score,
                    'grade_point' => $gradeScale->grade_point,
                    'is_passed' => $gradeScale->is_passed,
                    'is_gpa_counted' => $gradeScale->is_gpa_counted,
                    'is_credit_earned' => $gradeScale->is_credit_earned,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('course_section_grade_scales')->insert($chunk);
        }
    }

    private function addPostgresCheckConstraints(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE course_section_grade_scales ADD CONSTRAINT course_section_grade_scales_score_range CHECK ((min_score IS NULL OR (min_score >= 0 AND min_score <= 100)) AND (max_score IS NULL OR (max_score >= 0 AND max_score <= 100)) AND (min_score IS NULL OR max_score IS NULL OR min_score <= max_score))');
        DB::statement('ALTER TABLE course_section_grade_scales ADD CONSTRAINT course_section_grade_scales_grade_point_range CHECK (grade_point IS NULL OR (grade_point >= 0 AND grade_point <= 4))');
    }
};
