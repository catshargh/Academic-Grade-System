<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Http\Controllers\Api\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveScoresRequest;
use App\Http\Resources\EnrollmentResource;
use App\Http\Resources\ScoreComponentResource;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\StudentScore;
use App\Services\GradeCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    use ApiResponse;

    public function grid(Request $request, CourseSection $courseSection): JsonResponse
    {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only access your assigned course sections.', [], 403);
        }

        $courseSection->load([
            'course',
            'semester.academicYear',
            'teacher',
            'teachers',
            'scoreComponents',
            'enrollments.student.studentProfile',
            'enrollments.studentScores.scoreComponent',
        ]);

        return $this->success([
            'course_section' => [
                'id' => $courseSection->id,
                'course' => $courseSection->course,
                'semester' => $courseSection->semester,
                'section_no' => $courseSection->section_no,
                'grades_locked' => $courseSection->gradesAreLocked(),
            ],
            'score_components' => ScoreComponentResource::collection($courseSection->scoreComponents),
            'enrollments' => EnrollmentResource::collection($courseSection->enrollments),
        ], 'Score grid retrieved.');
    }

    public function save(SaveScoresRequest $request, CourseSection $courseSection, GradeCalculationService $gradeCalculationService): JsonResponse
    {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ($courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $savedScores = collect();

        foreach ($request->validated('scores') as $scorePayload) {
            $enrollment = Enrollment::where('course_section_id', $courseSection->id)->find($scorePayload['enrollment_id']);

            if (! $enrollment) {
                return $this->error('Enrollment does not belong to this course section.', [], 422);
            }

            $component = $courseSection->scoreComponents()->find($scorePayload['score_component_id']);

            if (! $component) {
                return $this->error('Score component does not belong to this course section.', [], 422);
            }

            if ((float) $scorePayload['raw_score'] > (float) $component->max_score) {
                return $this->error('Raw score cannot exceed the component max score.', [
                    'score_component_id' => [$component->id],
                ], 422);
            }

            $studentScore = StudentScore::updateOrCreate(
                [
                    'enrollment_id' => $enrollment->id,
                    'score_component_id' => $component->id,
                ],
                [
                    'raw_score' => $scorePayload['raw_score'],
                    'weighted_score' => $gradeCalculationService->calculateWeightedScore(
                        (float) $scorePayload['raw_score'],
                        (float) $component->max_score,
                        (float) $component->weight_percentage
                    ),
                ],
            );

            $savedScores->push($studentScore->load('scoreComponent'));
        }

        return $this->success($savedScores, 'Scores saved.');
    }

    public function calculateGrades(Request $request, CourseSection $courseSection, GradeCalculationService $gradeCalculationService): JsonResponse
    {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ($courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $weightTotal = round((float) $courseSection->scoreComponents()->sum('weight_percentage'), 2);

        if ($weightTotal !== 100.00) {
            return $this->error('Score component weight must total 100%.', [
                'weight_percentage' => ['Current total is '.$weightTotal.'%.'],
            ], 422);
        }

        $enrollments = $courseSection->enrollments()->with('studentScores.scoreComponent')->get();
        $updated = $enrollments->map(fn (Enrollment $enrollment): Enrollment => $gradeCalculationService->updateEnrollmentGrade($enrollment));

        return $this->success(EnrollmentResource::collection($updated), 'Grades calculated.');
    }

    public function submitGrades(Request $request, CourseSection $courseSection, GradeCalculationService $gradeCalculationService): JsonResponse
    {
        if (! $courseSection->hasTeacher($request->user())) {
            return $this->error('You can only manage your assigned course sections.', [], 403);
        }

        if ($courseSection->gradesAreLocked()) {
            return $this->error('Grades are submitted and locked for this course section.', [], 409);
        }

        $components = $courseSection->scoreComponents()->get();

        if ($components->isEmpty()) {
            return $this->error('At least one score component is required before submitting grades.', [], 422);
        }

        $weightTotal = round((float) $components->sum('weight_percentage'), 2);

        if ($weightTotal !== 100.00) {
            return $this->error('Score component weight must total 100%.', [
                'weight_percentage' => ['Current total is '.$weightTotal.'%.'],
            ], 422);
        }

        $requiredComponentIds = $components->pluck('id')->all();
        $activeEnrollments = $courseSection->enrollments()->where('enrollment_status', '!=', 'withdrawn')->get();

        foreach ($activeEnrollments as $enrollment) {
            $scoreCount = StudentScore::where('enrollment_id', $enrollment->id)
                ->whereIn('score_component_id', $requiredComponentIds)
                ->count();

            if ($scoreCount !== count($requiredComponentIds)) {
                return $this->error('All active enrollments must have scores for every component before submission.', [
                    'enrollment_id' => [$enrollment->id],
                ], 422);
            }
        }

        $courseSection->enrollments()->with('studentScores.scoreComponent')->get()
            ->each(fn (Enrollment $enrollment) => $gradeCalculationService->updateEnrollmentGrade($enrollment));

        $courseSection->update([
            'grades_submitted_at' => now(),
            'grades_submitted_by' => $request->user()->id,
        ]);

        return $this->success([
            'course_section_id' => $courseSection->id,
            'grades_submitted_at' => $courseSection->refresh()->grades_submitted_at,
            'grades_locked' => $courseSection->gradesAreLocked(),
        ], 'Grades submitted.');
    }
}
