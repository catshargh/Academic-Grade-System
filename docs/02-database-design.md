# Database Design

## ER Concept

The database separates identity, academic structure, course delivery, enrollment results, score breakdowns, grade conversion rules, and curriculum membership.

Core flow:

```text
User(student) -> Enrollment -> CourseSection -> Course
                                      |
                                      `-> ScoreComponent -> StudentScore

AcademicYear -> Semester -> CourseSection
CourseSection -> CourseSectionGradeScale
Course -> CurriculumCourse
```

Laravel Sanctum also adds `personal_access_tokens` for API token authentication.

## Table Purposes

| Table | Purpose |
| --- | --- |
| `users` | Authentication accounts with role and approval status. |
| `student_profiles` | Student identity and curriculum information. |
| `teacher_profiles` | Teacher identity and department information. |
| `academic_years` | Academic years such as `2566`. |
| `semesters` | Semester periods within an academic year. |
| `courses` | Course catalog and credit/hour data. |
| `course_sections` | Course offerings in a semester with primary teacher and grade lock state. |
| `course_section_teachers` | All teachers assigned to a course section. |
| `enrollments` | Student registrations and final grade/GPA outcomes. |
| `score_components` | Weighted scoring components for a course section. |
| `student_scores` | Student raw and weighted score for each component. |
| `grade_scales` | Global default grade conversion rules. |
| `course_section_grade_scales` | Section-level grade conversion rules editable by assigned teachers. |
| `curriculum_courses` | Curriculum course membership by year and group. |

## Column Summary

### users

- `id`: primary key
- `name`: display name
- `email`: unique login email
- `password`: hashed password
- `role`: `admin`, `teacher`, or `student`
- `status`: `pending`, `approved`, or `rejected`
- `email_verified_at`: nullable verification timestamp
- `remember_token`: Laravel remember token
- `created_at`, `updated_at`, `deleted_at`: lifecycle timestamps

### student_profiles

- `user_id`: unique FK to `users.id`
- `student_code`: unique student code
- `faculty`: faculty name
- `major`: major/program name
- `curriculum_year`: curriculum year, for example `2566`

### teacher_profiles

- `user_id`: unique FK to `users.id`
- `teacher_code`: unique teacher code
- `department`: department name

### academic_years

- `year_name`: unique academic year label such as `2566`

### semesters

- `academic_year_id`: FK to `academic_years.id`
- `semester_no`: semester number, constrained to `1`, `2`, or `3`
- `start_date`, `end_date`: date range, constrained so `start_date <= end_date`
- Unique key: `academic_year_id` + `semester_no`

### courses

- `course_code`: unique course code
- `course_name_th`: Thai course name
- `course_name_en`: nullable English course name
- `credits`: positive integer credit value
- `lecture_hours`, `practice_hours`, `self_study_hours`: hour breakdown
- `evaluation_type`: `LETTER_GRADE` or `PASS_FAIL`
- `deleted_at`: soft delete support

### course_sections

- `course_id`: FK to `courses.id`
- `semester_id`: FK to `semesters.id`
- `teacher_id`: FK to `users.id`, kept as the primary instructor
- `section_no`: section number
- `grades_submitted_at`, `grades_submitted_by`: grade submission lock metadata
- `grades_unlocked_at`, `grades_unlocked_by`: admin unlock metadata
- Unique key: `course_id` + `semester_id` + `section_no`

### course_section_teachers

- `course_section_id`: FK to `course_sections.id`
- `teacher_id`: FK to `users.id`
- `is_primary`: marks the teacher copied from `course_sections.teacher_id`
- Unique key: `course_section_id` + `teacher_id`

### enrollments

- `student_id`: FK to `users.id`
- `course_section_id`: FK to `course_sections.id`
- `enrollment_status`: `enrolled`, `withdrawn`, or `completed`
- `total_score`: nullable decimal from `0` to `100`
- `final_grade`: nullable grade string such as `A`, `B+`, or `W`
- `grade_point`: nullable decimal from `0.00` to `4.00`
- `is_gpa_counted`: whether credits count in GPA denominator
- `is_credit_earned`: whether credits count as earned
- Unique key: `student_id` + `course_section_id`

### score_components

- `course_section_id`: FK to `course_sections.id`
- `component_name`: display name
- `component_type`: `QUIZ`, `ASSIGNMENT`, `MIDTERM`, `FINAL`, `ATTENDANCE`, or `OTHER`
- `max_score`: positive decimal raw maximum
- `weight_percentage`: decimal from `0` to `100`
- `sort_order`: display order

### student_scores

- `enrollment_id`: FK to `enrollments.id`
- `score_component_id`: FK to `score_components.id`
- `raw_score`: non-negative decimal
- `weighted_score`: nullable decimal from `0` to `100`
- Unique key: `enrollment_id` + `score_component_id`

### grade_scales

- `grade`: unique grade such as `A`, `B+`, `W`, or `P`
- `min_score`, `max_score`: nullable score range from `0` to `100`
- `grade_point`: nullable GPA point from `0.00` to `4.00`
- `is_passed`: pass flag
- `is_gpa_counted`: GPA inclusion flag
- `is_credit_earned`: earned-credit flag

### course_section_grade_scales

- `course_section_id`: FK to `course_sections.id`
- `grade`: grade such as `A`, `B+`, `W`, or `P`
- `min_score`, `max_score`: nullable score range from `0` to `100`
- `grade_point`: nullable GPA point from `0.00` to `4.00`
- `is_passed`, `is_gpa_counted`, `is_credit_earned`: grade behavior flags
- Unique key: `course_section_id` + `grade`

### curriculum_courses

- `curriculum_year`: curriculum year such as `2566`
- `course_id`: FK to `courses.id`
- `course_group`: group such as `GENERAL`, `CORE`, or `ELECTIVE`
- `is_required`: required/elective flag
- Unique key: `curriculum_year` + `course_id`

## Relationships

- `User` has one `StudentProfile`.
- `User` has one `TeacherProfile`.
- `User` has many `Enrollment` records as a student.
- `User` has many primary `CourseSection` records through `course_sections.teacher_id`.
- `User` belongs to many `CourseSection` records through `course_section_teachers`.
- `StudentProfile` belongs to `User`.
- `TeacherProfile` belongs to `User`.
- `AcademicYear` has many `Semester` records.
- `Semester` belongs to `AcademicYear`.
- `Semester` has many `CourseSection` records.
- `Course` has many `CourseSection` records.
- `Course` has many `CurriculumCourse` records.
- `CourseSection` belongs to `Course`.
- `CourseSection` belongs to `Semester`.
- `CourseSection` belongs to `User` as primary `teacher`.
- `CourseSection` belongs to many `User` records as assigned `teachers`.
- `CourseSection` has many `Enrollment` records.
- `CourseSection` has many `ScoreComponent` records.
- `CourseSection` has many `CourseSectionGradeScale` records as `gradeCriteria`.
- `Enrollment` belongs to `User` as `student`.
- `Enrollment` belongs to `CourseSection`.
- `Enrollment` has many `StudentScore` records.
- `ScoreComponent` belongs to `CourseSection`.
- `ScoreComponent` has many `StudentScore` records.
- `StudentScore` belongs to `Enrollment`.
- `StudentScore` belongs to `ScoreComponent`.
- `GradeScale` is a global lookup table.
- `CourseSectionGradeScale` belongs to `CourseSection`.
- `CurriculumCourse` belongs to `Course`.

## GPA Calculation Rules

Score calculation:

```text
weighted_score = raw_score / max_score * weight_percentage
total_score = sum(weighted_score)
```

Grade lookup:

- Section-level criteria in `course_section_grade_scales` are used first.
- If a section has no criteria, global `grade_scales` are used.
- Total score is rounded half-up before grade lookup.

Credit calculation:

```text
registered_credits = sum(course.credits for all enrollments)
earned_credits = sum(course.credits where enrollment.is_credit_earned = true)
gpa_credits = sum(course.credits where enrollment.is_gpa_counted = true)
```

GPA:

```text
semester_gpa = sum(course.credits * enrollment.grade_point)
             / sum(course.credits for GPA-counted enrollments)
```

Cumulative GPA uses the same formula across all semesters.

Special grades:

- `W`: registered credits count; GPA credits and earned credits do not.
- `I`: registered credits count; GPA credits and earned credits do not.
- `P`: registered and earned credits count; GPA credits do not.
- `F`: GPA credits count with grade point `0.00`; earned credits do not.

## Seed Data Summary

Seeders create one demo semester:

- Academic year `2566`
- Semester `1/2566`
- 1 admin user
- 2 teacher users with profiles
- 1 student user with profile:
  - Student code: `66000001`
  - Name: `Demo Student`
  - Faculty: `Engineering`
  - Major: `Computer Engineering`
  - Curriculum year: `2566`
- 8 courses and 8 course sections
- 8 enrollments for the demo student
- Global grade scales for `A`, `B+`, `B`, `C+`, `C`, `D+`, `D`, `F`, `W`, `I`, and `P`
- Section-level grade criteria copied from global grade scales
- Course section teacher assignments

Demo transcript expectation:

| Metric | Value |
| --- | ---: |
| Registered credits | 19 |
| Earned credits | 16 |
| GPA credits | 16 |
| Semester GPA | 4.00 |

Important W rule:

- `226111 Procedural Programming` has grade `W`.
- Its credits are registered credits.
- Its credits are not earned credits.
- Its credits are not GPA-counted credits.

Score examples:

| Course | Components | Expected Total | Expected Grade |
| --- | --- | ---: | --- |
| `001101 Thai Language in Daily Life` | Coursework `61/70` at `70%`, final `37/60` at `30%` | 79.50 | A |
| `001103 English for Daily Life` | Six exercises, Neo+, midterm, final | 85.00 | A |

## Run Migrations

Docker:

```bash
docker exec academic-grade-app php artisan migrate
```

Local backend directory:

```bash
cd backend
php artisan migrate
```

## Run Seeders

Docker:

```bash
docker exec academic-grade-app php artisan db:seed
```

Fresh rebuild:

```bash
docker exec academic-grade-app php artisan migrate:fresh --seed
```

## Inspect Database In DBeaver

Connection settings:

| Field | Value |
| --- | --- |
| Host | `localhost` |
| Port | `5432` |
| Database | `academic_grade_db` |
| Username | `postgres` |
| Password | `postgres` |

Useful inspection queries:

```sql
select * from users order by id;
select * from student_profiles;
select * from teacher_profiles;
select * from courses order by course_code;
select * from course_sections order by id;
select * from course_section_teachers order by course_section_id, teacher_id;
select * from grade_scales order by id;
select * from course_section_grade_scales order by course_section_id, id;
select * from enrollments order by id;
```

Demo GPA check:

```sql
select
    sum(c.credits) as registered_credits,
    sum(case when e.is_credit_earned then c.credits else 0 end) as earned_credits,
    sum(case when e.is_gpa_counted then c.credits else 0 end) as gpa_credits,
    round(
        sum(case when e.is_gpa_counted then c.credits * e.grade_point else 0 end)
        / nullif(sum(case when e.is_gpa_counted then c.credits else 0 end), 0),
        2
    ) as semester_gpa
from enrollments e
join course_sections cs on cs.id = e.course_section_id
join courses c on c.id = cs.course_id;
```
