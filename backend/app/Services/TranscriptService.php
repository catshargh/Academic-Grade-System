<?php

namespace App\Services;

use App\Models\CurriculumCourse;
use App\Models\Enrollment;
use App\Models\Semester;
use App\Models\User;

class TranscriptService
{
    public function __construct(private readonly GpaCalculationService $gpaCalculationService)
    {
    }

    public function getSemesterTranscript(int $studentId, int $semesterId): array
    {
        $student = User::with('studentProfile')->findOrFail($studentId);
        $semester = Semester::with('academicYear')->findOrFail($semesterId);

        $enrollments = Enrollment::query()
            ->with(['courseSection.course', 'courseSection.semester.academicYear'])
            ->where('student_id', $studentId)
            ->whereHas('courseSection', fn ($query) => $query->where('semester_id', $semesterId))
            ->get()
            ->map(fn (Enrollment $enrollment): array => $this->formatEnrollmentLine($enrollment))
            ->values();

        return [
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'student_code' => $student->studentProfile?->student_code,
                'faculty' => $student->studentProfile?->faculty,
                'major' => $student->studentProfile?->major,
                'curriculum_year' => $student->studentProfile?->curriculum_year,
            ],
            'semester' => [
                'id' => $semester->id,
                'semester_no' => $semester->semester_no,
                'academic_year' => $semester->academicYear?->year_name,
            ],
            'courses' => $enrollments,
            'summary' => $this->gpaCalculationService->semesterSummary($studentId, $semesterId),
        ];
    }

    public function getFullTranscript(int $studentId): array
    {
        $semesterIds = Semester::query()
            ->whereHas('courseSections.enrollments', fn ($query) => $query->where('student_id', $studentId))
            ->newestFirst()
            ->pluck('semesters.id');

        $semesters = $semesterIds
            ->map(fn (int $semesterId): array => $this->getSemesterTranscript($studentId, $semesterId))
            ->values();

        return [
            'student_id' => $studentId,
            'semesters' => $semesters,
            'cumulative_gpa' => $this->gpaCalculationService->calculateCumulativeGpa($studentId),
        ];
    }

    public function getGraduationCheck(int $studentId): array
    {
        $student = User::with('studentProfile')->findOrFail($studentId);
        $curriculumYear = $student->studentProfile?->curriculum_year;

        if ($curriculumYear === null) {
            return [
                'curriculum_year' => null,
                'required_courses' => 0,
                'completed_required_courses' => 0,
                'missing_courses' => [],
            ];
        }

        $requiredCourses = CurriculumCourse::with('course')
            ->where('curriculum_year', $curriculumYear)
            ->where('is_required', true)
            ->get();

        $completedCourseIds = Enrollment::query()
            ->where('student_id', $studentId)
            ->where('is_credit_earned', true)
            ->join('course_sections', 'course_sections.id', '=', 'enrollments.course_section_id')
            ->pluck('course_sections.course_id')
            ->unique();

        $missing = $requiredCourses
            ->reject(fn (CurriculumCourse $curriculumCourse): bool => $completedCourseIds->contains($curriculumCourse->course_id))
            ->map(fn (CurriculumCourse $curriculumCourse): array => [
                'course_code' => $curriculumCourse->course?->course_code,
                'course_name_th' => $curriculumCourse->course?->course_name_th,
                'course_group' => $curriculumCourse->course_group,
            ])
            ->values();

        return [
            'curriculum_year' => $curriculumYear,
            'required_courses' => $requiredCourses->count(),
            'completed_required_courses' => $requiredCourses->count() - $missing->count(),
            'missing_courses' => $missing,
        ];
    }

    private function formatEnrollmentLine(Enrollment $enrollment): array
    {
        $course = $enrollment->courseSection->course;

        return [
            'enrollment_id' => $enrollment->id,
            'course_code' => $course->course_code,
            'course_name_th' => $course->course_name_th,
            'course_name_en' => $course->course_name_en,
            'credits' => $course->credits,
            'enrollment_status' => $enrollment->enrollment_status,
            'total_score' => $enrollment->total_score,
            'final_grade' => $enrollment->final_grade,
            'grade_point' => $enrollment->grade_point,
            'is_gpa_counted' => $enrollment->is_gpa_counted,
            'is_credit_earned' => $enrollment->is_credit_earned,
        ];
    }
}
