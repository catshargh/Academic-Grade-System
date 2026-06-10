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
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('student_code')->unique();
            $table->string('faculty');
            $table->string('major');
            $table->string('curriculum_year');
            $table->timestamps();
        });

        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('teacher_code')->unique();
            $table->string('department');
            $table->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('year_name')->unique();
            $table->timestamps();
        });

        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('semester_no');
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();

            $table->unique(['academic_year_id', 'semester_no']);
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('course_code')->unique();
            $table->string('course_name_th');
            $table->string('course_name_en')->nullable();
            $table->unsignedTinyInteger('credits');
            $table->unsignedTinyInteger('lecture_hours');
            $table->unsignedTinyInteger('practice_hours');
            $table->unsignedTinyInteger('self_study_hours');
            $table->enum('evaluation_type', ['LETTER_GRADE', 'PASS_FAIL'])->default('LETTER_GRADE');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('course_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->restrictOnDelete();
            $table->string('section_no');
            $table->timestamps();

            $table->unique(['course_id', 'semester_id', 'section_no']);
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('course_section_id')->constrained()->cascadeOnDelete();
            $table->enum('enrollment_status', ['enrolled', 'withdrawn', 'completed'])->default('enrolled');
            $table->decimal('total_score', 5, 2)->nullable();
            $table->string('final_grade', 5)->nullable();
            $table->decimal('grade_point', 3, 2)->nullable();
            $table->boolean('is_gpa_counted')->default(true);
            $table->boolean('is_credit_earned')->default(false);
            $table->timestamps();

            $table->unique(['student_id', 'course_section_id']);
        });

        Schema::create('score_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_section_id')->constrained()->cascadeOnDelete();
            $table->string('component_name');
            $table->enum('component_type', ['QUIZ', 'ASSIGNMENT', 'MIDTERM', 'FINAL', 'ATTENDANCE', 'OTHER']);
            $table->decimal('max_score', 6, 2);
            $table->decimal('weight_percentage', 5, 2);
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('student_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('score_component_id')->constrained()->cascadeOnDelete();
            $table->decimal('raw_score', 6, 2);
            $table->decimal('weighted_score', 6, 2)->nullable();
            $table->timestamps();

            $table->unique(['enrollment_id', 'score_component_id']);
        });

        Schema::create('grade_scales', function (Blueprint $table) {
            $table->id();
            $table->string('grade', 5)->unique();
            $table->decimal('min_score', 5, 2)->nullable();
            $table->decimal('max_score', 5, 2)->nullable();
            $table->decimal('grade_point', 3, 2)->nullable();
            $table->boolean('is_passed');
            $table->boolean('is_gpa_counted');
            $table->boolean('is_credit_earned');
            $table->timestamps();
        });

        Schema::create('curriculum_courses', function (Blueprint $table) {
            $table->id();
            $table->string('curriculum_year');
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('course_group');
            $table->boolean('is_required')->default(true);
            $table->timestamps();

            $table->unique(['curriculum_year', 'course_id']);
        });

        $this->addPostgresCheckConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_courses');
        Schema::dropIfExists('grade_scales');
        Schema::dropIfExists('student_scores');
        Schema::dropIfExists('score_components');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('course_sections');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('teacher_profiles');
        Schema::dropIfExists('student_profiles');
    }

    private function addPostgresCheckConstraints(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE semesters ADD CONSTRAINT semesters_semester_no_range CHECK (semester_no BETWEEN 1 AND 3)');
        DB::statement('ALTER TABLE semesters ADD CONSTRAINT semesters_date_order CHECK (start_date <= end_date)');
        DB::statement('ALTER TABLE courses ADD CONSTRAINT courses_credits_positive CHECK (credits > 0)');
        DB::statement('ALTER TABLE enrollments ADD CONSTRAINT enrollments_total_score_range CHECK (total_score IS NULL OR (total_score >= 0 AND total_score <= 100))');
        DB::statement('ALTER TABLE enrollments ADD CONSTRAINT enrollments_grade_point_range CHECK (grade_point IS NULL OR (grade_point >= 0 AND grade_point <= 4))');
        DB::statement('ALTER TABLE score_components ADD CONSTRAINT score_components_max_score_positive CHECK (max_score > 0)');
        DB::statement('ALTER TABLE score_components ADD CONSTRAINT score_components_weight_percentage_range CHECK (weight_percentage >= 0 AND weight_percentage <= 100)');
        DB::statement('ALTER TABLE student_scores ADD CONSTRAINT student_scores_raw_score_non_negative CHECK (raw_score >= 0)');
        DB::statement('ALTER TABLE student_scores ADD CONSTRAINT student_scores_weighted_score_range CHECK (weighted_score IS NULL OR (weighted_score >= 0 AND weighted_score <= 100))');
        DB::statement('ALTER TABLE grade_scales ADD CONSTRAINT grade_scales_score_range CHECK ((min_score IS NULL OR (min_score >= 0 AND min_score <= 100)) AND (max_score IS NULL OR (max_score >= 0 AND max_score <= 100)) AND (min_score IS NULL OR max_score IS NULL OR min_score <= max_score))');
        DB::statement('ALTER TABLE grade_scales ADD CONSTRAINT grade_scales_grade_point_range CHECK (grade_point IS NULL OR (grade_point >= 0 AND grade_point <= 4))');
    }
};
