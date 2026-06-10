<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CurriculumCourse;
use App\Models\Enrollment;
use App\Models\ScoreComponent;
use App\Models\Semester;
use App\Models\StudentProfile;
use App\Models\StudentScore;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Services\CourseSectionGradeCriteriaService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAcademicSemesterSeeder extends Seeder
{
    /**
     * Seed one demo semester based on the sample transcript.
     */
    public function run(): void
    {
        $gradeCriteriaService = app(CourseSectionGradeCriteriaService::class);

        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'approved',
                'email_verified_at' => now(),
            ],
        );

        $teacherOne = User::updateOrCreate(
            ['email' => 'teacher.one@example.com'],
            [
                'name' => 'Demo Teacher One',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'status' => 'approved',
                'email_verified_at' => now(),
            ],
        );

        $teacherTwo = User::updateOrCreate(
            ['email' => 'teacher.two@example.com'],
            [
                'name' => 'Demo Teacher Two',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'status' => 'approved',
                'email_verified_at' => now(),
            ],
        );

        $student = User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => 'approved',
                'email_verified_at' => now(),
            ],
        );

        TeacherProfile::updateOrCreate(
            ['teacher_code' => 'T00001'],
            [
                'user_id' => $teacherOne->id,
                'department' => 'General Education',
            ],
        );

        TeacherProfile::updateOrCreate(
            ['teacher_code' => 'T00002'],
            [
                'user_id' => $teacherTwo->id,
                'department' => 'Computer Engineering',
            ],
        );

        StudentProfile::updateOrCreate(
            ['student_code' => '66000001'],
            [
                'user_id' => $student->id,
                'faculty' => 'Engineering',
                'major' => 'Computer Engineering',
                'curriculum_year' => '2566',
            ],
        );

        $academicYear = AcademicYear::updateOrCreate(
            ['year_name' => '2566'],
            [],
        );

        $semester = Semester::updateOrCreate(
            [
                'academic_year_id' => $academicYear->id,
                'semester_no' => 1,
            ],
            [
                'start_date' => '2023-06-01',
                'end_date' => '2023-10-31',
            ],
        );

        $courses = collect([
            ['course_code' => '001101', 'course_name_th' => 'Thai Language in Daily Life', 'course_name_en' => 'Thai Language in Daily Life', 'credits' => 2, 'lecture_hours' => 2, 'practice_hours' => 0, 'self_study_hours' => 4, 'course_group' => 'GENERAL', 'teacher_id' => $teacherOne->id, 'total_score' => 79.50, 'final_grade' => 'A', 'grade_point' => 4.00, 'enrollment_status' => 'completed', 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['course_code' => '001103', 'course_name_th' => 'English for Daily Life', 'course_name_en' => 'English for Daily Life', 'credits' => 3, 'lecture_hours' => 3, 'practice_hours' => 0, 'self_study_hours' => 6, 'course_group' => 'GENERAL', 'teacher_id' => $teacherOne->id, 'total_score' => 85.00, 'final_grade' => 'A', 'grade_point' => 4.00, 'enrollment_status' => 'completed', 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['course_code' => '002101', 'course_name_th' => 'Technology Usage for Digital Life', 'course_name_en' => 'Technology Usage for Digital Life', 'credits' => 1, 'lecture_hours' => 1, 'practice_hours' => 0, 'self_study_hours' => 2, 'course_group' => 'GENERAL', 'teacher_id' => $teacherOne->id, 'total_score' => 90.00, 'final_grade' => 'A', 'grade_point' => 4.00, 'enrollment_status' => 'completed', 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['course_code' => '003101', 'course_name_th' => 'Aesthetics for Life Management', 'course_name_en' => 'Aesthetics for Life Management', 'credits' => 3, 'lecture_hours' => 3, 'practice_hours' => 0, 'self_study_hours' => 6, 'course_group' => 'GENERAL', 'teacher_id' => $teacherOne->id, 'total_score' => 90.00, 'final_grade' => 'A', 'grade_point' => 4.00, 'enrollment_status' => 'completed', 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['course_code' => '226111', 'course_name_th' => 'Procedural Programming', 'course_name_en' => 'Procedural Programming', 'credits' => 3, 'lecture_hours' => 2, 'practice_hours' => 2, 'self_study_hours' => 5, 'course_group' => 'CORE', 'teacher_id' => $teacherTwo->id, 'total_score' => null, 'final_grade' => 'W', 'grade_point' => null, 'enrollment_status' => 'withdrawn', 'is_gpa_counted' => false, 'is_credit_earned' => false],
            ['course_code' => '226192', 'course_name_th' => 'Computer Engineering Exploration', 'course_name_en' => 'Computer Engineering Exploration', 'credits' => 1, 'lecture_hours' => 1, 'practice_hours' => 0, 'self_study_hours' => 2, 'course_group' => 'CORE', 'teacher_id' => $teacherTwo->id, 'total_score' => 90.00, 'final_grade' => 'A', 'grade_point' => 4.00, 'enrollment_status' => 'completed', 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['course_code' => '241161', 'course_name_th' => 'Computational Fundamentals', 'course_name_en' => 'Computational Fundamentals', 'credits' => 3, 'lecture_hours' => 3, 'practice_hours' => 0, 'self_study_hours' => 6, 'course_group' => 'CORE', 'teacher_id' => $teacherTwo->id, 'total_score' => 90.00, 'final_grade' => 'A', 'grade_point' => 4.00, 'enrollment_status' => 'completed', 'is_gpa_counted' => true, 'is_credit_earned' => true],
            ['course_code' => '244107', 'course_name_th' => 'Electrical Physics', 'course_name_en' => 'Electrical Physics', 'credits' => 3, 'lecture_hours' => 3, 'practice_hours' => 0, 'self_study_hours' => 6, 'course_group' => 'CORE', 'teacher_id' => $teacherTwo->id, 'total_score' => 90.00, 'final_grade' => 'A', 'grade_point' => 4.00, 'enrollment_status' => 'completed', 'is_gpa_counted' => true, 'is_credit_earned' => true],
        ]);

        $sections = [];
        $enrollments = [];

        foreach ($courses as $courseData) {
            $course = Course::updateOrCreate(
                ['course_code' => $courseData['course_code']],
                [
                    'course_name_th' => $courseData['course_name_th'],
                    'course_name_en' => $courseData['course_name_en'],
                    'credits' => $courseData['credits'],
                    'lecture_hours' => $courseData['lecture_hours'],
                    'practice_hours' => $courseData['practice_hours'],
                    'self_study_hours' => $courseData['self_study_hours'],
                    'evaluation_type' => 'LETTER_GRADE',
                ],
            );

            CurriculumCourse::updateOrCreate(
                [
                    'curriculum_year' => '2566',
                    'course_id' => $course->id,
                ],
                [
                    'course_group' => $courseData['course_group'],
                    'is_required' => true,
                ],
            );

            $section = CourseSection::updateOrCreate(
                [
                    'course_id' => $course->id,
                    'semester_id' => $semester->id,
                    'section_no' => '001',
                ],
                [
                    'teacher_id' => $courseData['teacher_id'],
                ],
            );
            $section->teachers()->sync([
                $courseData['teacher_id'] => ['is_primary' => true],
            ]);

            $gradeCriteriaService->copyDefaults($section);

            $enrollment = Enrollment::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'course_section_id' => $section->id,
                ],
                [
                    'enrollment_status' => $courseData['enrollment_status'],
                    'total_score' => $courseData['total_score'],
                    'final_grade' => $courseData['final_grade'],
                    'grade_point' => $courseData['grade_point'],
                    'is_gpa_counted' => $courseData['is_gpa_counted'],
                    'is_credit_earned' => $courseData['is_credit_earned'],
                ],
            );

            $sections[$courseData['course_code']] = $section;
            $enrollments[$courseData['course_code']] = $enrollment;
        }

        ScoreComponent::whereIn('course_section_id', [
            $sections['001101']->id,
            $sections['001103']->id,
        ])->delete();

        $this->seedStudentScores($enrollments['001101'], $sections['001101'], [
            ['component_name' => 'คะแนนเก็บประจำรายวิชา', 'component_type' => 'OTHER', 'max_score' => 70.00, 'weight_percentage' => 70.00, 'raw_score' => 61.00],
            ['component_name' => 'สอบปลายภาค', 'component_type' => 'FINAL', 'max_score' => 60.00, 'weight_percentage' => 30.00, 'raw_score' => 37.00],
        ]);

        $this->seedStudentScores($enrollments['001103'], $sections['001103'], [
            ['component_name' => 'Exercise unit1', 'component_type' => 'ASSIGNMENT', 'max_score' => 10.00, 'weight_percentage' => 5.00, 'raw_score' => 10.00],
            ['component_name' => 'Exercise unit2', 'component_type' => 'ASSIGNMENT', 'max_score' => 10.00, 'weight_percentage' => 5.00, 'raw_score' => 10.00],
            ['component_name' => 'Exercise unit3', 'component_type' => 'ASSIGNMENT', 'max_score' => 10.00, 'weight_percentage' => 5.00, 'raw_score' => 10.00],
            ['component_name' => 'Exercise unit4', 'component_type' => 'ASSIGNMENT', 'max_score' => 10.00, 'weight_percentage' => 5.00, 'raw_score' => 10.00],
            ['component_name' => 'Exercise unit5', 'component_type' => 'ASSIGNMENT', 'max_score' => 10.00, 'weight_percentage' => 5.00, 'raw_score' => 10.00],
            ['component_name' => 'Exercise unit6', 'component_type' => 'ASSIGNMENT', 'max_score' => 10.00, 'weight_percentage' => 5.00, 'raw_score' => 10.00],
            ['component_name' => 'Neo+', 'component_type' => 'OTHER', 'max_score' => 20.00, 'weight_percentage' => 20.00, 'raw_score' => 7.00],
            ['component_name' => 'Midterm', 'component_type' => 'MIDTERM', 'max_score' => 50.00, 'weight_percentage' => 25.00, 'raw_score' => 49.00],
            ['component_name' => 'Final', 'component_type' => 'FINAL', 'max_score' => 50.00, 'weight_percentage' => 25.00, 'raw_score' => 47.00],
        ]);

        unset($admin);
    }

    /**
     * @param  array<int, array<string, float|string>>  $scores
     */
    private function seedStudentScores(Enrollment $enrollment, CourseSection $section, array $scores): void
    {
        foreach ($scores as $index => $score) {
            $component = ScoreComponent::create([
                'course_section_id' => $section->id,
                'component_name' => $score['component_name'],
                'component_type' => $score['component_type'],
                'max_score' => $score['max_score'],
                'weight_percentage' => $score['weight_percentage'],
                'sort_order' => $index + 1,
            ]);

            StudentScore::create([
                'enrollment_id' => $enrollment->id,
                'score_component_id' => $component->id,
                'raw_score' => $score['raw_score'],
                'weighted_score' => round(($score['raw_score'] / $score['max_score']) * $score['weight_percentage'], 2),
            ]);
        }
    }
}
