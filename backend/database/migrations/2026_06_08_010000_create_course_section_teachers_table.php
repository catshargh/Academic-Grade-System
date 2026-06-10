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
        Schema::create('course_section_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->restrictOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['course_section_id', 'teacher_id']);
        });

        $this->copyExistingPrimaryTeachers();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_section_teachers');
    }

    private function copyExistingPrimaryTeachers(): void
    {
        $now = now();

        DB::table('course_sections')
            ->whereNotNull('teacher_id')
            ->orderBy('id')
            ->chunkById(500, function ($sections) use ($now): void {
                $rows = $sections->map(fn ($section): array => [
                    'course_section_id' => $section->id,
                    'teacher_id' => $section->teacher_id,
                    'is_primary' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();

                DB::table('course_section_teachers')->insertOrIgnore($rows);
            });
    }
};
