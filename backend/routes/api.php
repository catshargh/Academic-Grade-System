<?php

use App\Http\Controllers\Api\Admin\AcademicYearController;
use App\Http\Controllers\Api\Admin\CourseController;
use App\Http\Controllers\Api\Admin\CourseSectionController as AdminCourseSectionController;
use App\Http\Controllers\Api\Admin\CurriculumCourseController;
use App\Http\Controllers\Api\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\Admin\GradeScaleController;
use App\Http\Controllers\Api\Admin\ReportController;
use App\Http\Controllers\Api\Admin\SemesterController as AdminSemesterController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Api\Student\ScoreController as StudentScoreController;
use App\Http\Controllers\Api\Student\SemesterController as StudentSemesterController;
use App\Http\Controllers\Api\Student\TranscriptController as StudentTranscriptController;
use App\Http\Controllers\Api\Teacher\CourseSectionController as TeacherCourseSectionController;
use App\Http\Controllers\Api\Teacher\GradeCriteriaController;
use App\Http\Controllers\Api\Teacher\ScoreComponentController;
use App\Http\Controllers\Api\Teacher\ScoreController as TeacherScoreController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'status' => 'ok',
        'service' => 'academic-grade-system-api',
    ]));
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'approved'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::prefix('admin')->middleware('role:admin')->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class);
        Route::get('/users', [UserController::class, 'index']);
        Route::patch('/users/{user}/approve', [UserController::class, 'approve']);
        Route::patch('/users/{user}/reject', [UserController::class, 'reject']);

        Route::patch('/course-sections/{course_section}/unlock-grades', [AdminCourseSectionController::class, 'unlockGrades']);

        Route::apiResource('academic-years', AcademicYearController::class)
            ->parameters(['academic-years' => 'academic_year']);
        Route::apiResource('semesters', AdminSemesterController::class);
        Route::apiResource('courses', CourseController::class);
        Route::apiResource('course-sections', AdminCourseSectionController::class)
            ->parameters(['course-sections' => 'course_section']);
        Route::apiResource('grade-scales', GradeScaleController::class)
            ->parameters(['grade-scales' => 'grade_scale']);
        Route::apiResource('curriculum-courses', CurriculumCourseController::class)
            ->parameters(['curriculum-courses' => 'curriculum_course']);

        Route::get('/reports/semester/{semesterId}', [ReportController::class, 'semester']);
        Route::get('/reports/student/{studentId}/transcript', [ReportController::class, 'studentTranscript']);
    });

    Route::prefix('teacher')->middleware('role:teacher')->group(function (): void {
        Route::get('/course-sections', [TeacherCourseSectionController::class, 'index']);
        Route::get('/course-sections/{course_section}', [TeacherCourseSectionController::class, 'show']);
        Route::get('/course-sections/{course_section}/grade-criteria', [GradeCriteriaController::class, 'index']);
        Route::post('/course-sections/{course_section}/grade-criteria', [GradeCriteriaController::class, 'store']);
        Route::put('/course-sections/{course_section}/grade-criteria/{grade_criterion}', [GradeCriteriaController::class, 'update']);
        Route::delete('/course-sections/{course_section}/grade-criteria/{grade_criterion}', [GradeCriteriaController::class, 'destroy']);
        Route::post('/course-sections/{course_section}/grade-criteria/reset-defaults', [GradeCriteriaController::class, 'resetDefaults']);
        Route::post('/course-sections/{course_section}/score-components', [ScoreComponentController::class, 'store']);
        Route::put('/score-components/{score_component}', [ScoreComponentController::class, 'update']);
        Route::delete('/score-components/{score_component}', [ScoreComponentController::class, 'destroy']);
        Route::get('/course-sections/{course_section}/score-grid', [TeacherScoreController::class, 'grid']);
        Route::post('/course-sections/{course_section}/scores', [TeacherScoreController::class, 'save']);
        Route::post('/course-sections/{course_section}/calculate-grades', [TeacherScoreController::class, 'calculateGrades']);
        Route::post('/course-sections/{course_section}/submit-grades', [TeacherScoreController::class, 'submitGrades']);
    });

    Route::prefix('student')->middleware('role:student')->group(function (): void {
        Route::get('/dashboard', StudentDashboardController::class);
        Route::get('/semesters', [StudentSemesterController::class, 'index']);
        Route::get('/semesters/{semesterId}/transcript', [StudentTranscriptController::class, 'semester']);
        Route::get('/courses/{enrollment}/scores', [StudentScoreController::class, 'show']);
        Route::get('/transcript', [StudentTranscriptController::class, 'full']);
    });
});
