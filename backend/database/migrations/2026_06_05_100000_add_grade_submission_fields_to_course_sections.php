<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('course_sections', function (Blueprint $table) {
            $table->timestamp('grades_submitted_at')->nullable()->after('section_no');
            $table->foreignId('grades_submitted_by')->nullable()->after('grades_submitted_at')->constrained('users')->nullOnDelete();
            $table->timestamp('grades_unlocked_at')->nullable()->after('grades_submitted_by');
            $table->foreignId('grades_unlocked_by')->nullable()->after('grades_unlocked_at')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_sections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('grades_unlocked_by');
            $table->dropColumn('grades_unlocked_at');
            $table->dropConstrainedForeignId('grades_submitted_by');
            $table->dropColumn('grades_submitted_at');
        });
    }
};
