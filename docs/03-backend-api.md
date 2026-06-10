# Backend API

## Backend Folder Structure

```text
backend/app/
|-- Http/
|   |-- Controllers/Api/      # Auth, admin, teacher, and student endpoints
|   |-- Middleware/           # Role and approved-user guards
|   |-- Requests/             # Form Request validation
|   `-- Resources/            # JSON response transformers
|-- Models/                   # Eloquent models and relationships
|-- Services/                 # Grade, GPA, and transcript business rules
`-- Policies/                 # Ownership and access policies
```

| Layer | Purpose |
| --- | --- |
| Controllers | Receive HTTP requests and return API responses. |
| Models | Define tables, casts, fillable columns, and Eloquent relationships. |
| Requests | Validate input payloads before controller actions run. |
| Resources | Shape Laravel models into stable JSON responses. |
| Services | Hold reusable score, grade, GPA, and transcript calculations. |
| Middleware | Enforce account approval and role-specific routes. |
| Policies | Express ownership rules for sections, enrollments, and score access. |

## Authentication Flow

1. A user registers with `POST /api/register`.
2. New accounts are stored with `status = pending`.
3. Admin approves or rejects accounts:
   - `PATCH /api/admin/users/{id}/approve`
   - `PATCH /api/admin/users/{id}/reject`
4. Approved users log in with `POST /api/login`.
5. Login returns a Laravel Sanctum bearer token.
6. Protected requests send `Authorization: Bearer <token>`.
7. Logout with `POST /api/logout` revokes the current token.

Pending or rejected users cannot log in and cannot access protected API routes.

## API Response Format

Success:

```json
{
  "success": true,
  "message": "Success message",
  "data": {}
}
```

Error:

```json
{
  "success": false,
  "message": "Error message",
  "errors": {}
}
```

## API Route List

| Method | Endpoint | Role | Description | Request body example | Response example |
| --- | --- | --- | --- | --- | --- |
| GET | `/api/v1/health` | Public | API health check. | none | `{"status":"ok"}` |
| POST | `/api/register` | Public | Register a pending user. | `{"name":"Demo Student","email":"new.student@example.com","password":"password","password_confirmation":"password","role":"student","student_code":"67000001","faculty":"Engineering","major":"Computer Engineering","curriculum_year":"2567"}` | `{"success":true,"message":"Registration submitted for approval."}` |
| POST | `/api/login` | Public | Login approved user and issue token. | `{"email":"student@example.com","password":"password"}` | `{"success":true,"data":{"token":"...","token_type":"Bearer","user":{}}}` |
| POST | `/api/logout` | Auth | Revoke current token. | none | `{"success":true}` |
| GET | `/api/me` | Auth | Return current user profile. | none | `{"success":true,"data":{"id":1,"role":"admin"}}` |
| GET | `/api/admin/dashboard` | Admin | Return totals for dashboard cards. | none | `{"success":true,"data":{"total_students":1,"total_courses":8}}` |
| GET | `/api/admin/users` | Admin | List users with optional `role` and `status` filters. | query params | paginated user resources |
| PATCH | `/api/admin/users/{id}/approve` | Admin | Approve user account. | none | user resource |
| PATCH | `/api/admin/users/{id}/reject` | Admin | Reject user account. | none | user resource |
| CRUD | `/api/admin/academic-years` | Admin | Manage academic years. | `{"year_name":"2567"}` | academic year |
| CRUD | `/api/admin/semesters` | Admin | Manage semesters. | `{"academic_year_id":1,"semester_no":1,"start_date":"2026-06-01","end_date":"2026-10-31"}` | semester |
| CRUD | `/api/admin/courses` | Admin | Manage course catalog. | `{"course_code":"226111","course_name_th":"Procedural Programming","credits":3,"lecture_hours":2,"practice_hours":2,"self_study_hours":5,"evaluation_type":"LETTER_GRADE"}` | course resource |
| CRUD | `/api/admin/course-sections` | Admin | Manage sections and assigned instructors. | `{"course_id":1,"semester_id":1,"teacher_ids":[2,3],"section_no":"001"}` | course section resource |
| PATCH | `/api/admin/course-sections/{id}/unlock-grades` | Admin | Unlock submitted grades for teacher edits. | none | course section resource |
| CRUD | `/api/admin/grade-scales` | Admin | Manage global grade scales. | `{"grade":"A","min_score":80,"max_score":100,"grade_point":4,"is_passed":true,"is_gpa_counted":true,"is_credit_earned":true}` | grade scale |
| CRUD | `/api/admin/curriculum-courses` | Admin | Manage curriculum membership. | `{"curriculum_year":"2566","course_id":1,"course_group":"CORE","is_required":true}` | curriculum course |
| GET | `/api/admin/reports/semester/{semesterId}` | Admin | Semester summary report. | none | GPA summaries |
| GET | `/api/admin/reports/student/{studentId}/transcript` | Admin | Full transcript for a student. | none | transcript |
| GET | `/api/teacher/course-sections` | Teacher | List sections assigned to current teacher. | none | section resources |
| GET | `/api/teacher/course-sections/{sectionId}` | Teacher owner | Section detail with course, students, components, and grade criteria. | none | section resource |
| GET | `/api/teacher/course-sections/{sectionId}/grade-criteria` | Teacher owner | List section-level grade criteria. | none | criteria resources |
| POST | `/api/teacher/course-sections/{sectionId}/grade-criteria` | Teacher owner | Create grade criterion. | same fields as grade scale | criterion |
| PUT | `/api/teacher/course-sections/{sectionId}/grade-criteria/{criterionId}` | Teacher owner | Update grade criterion. | same fields as grade scale | criterion |
| DELETE | `/api/teacher/course-sections/{sectionId}/grade-criteria/{criterionId}` | Teacher owner | Delete grade criterion. | none | success |
| POST | `/api/teacher/course-sections/{sectionId}/grade-criteria/reset-defaults` | Teacher owner | Replace section criteria with global defaults. | none | criteria resources |
| POST | `/api/teacher/course-sections/{sectionId}/score-components` | Teacher owner | Create score component. | `{"component_name":"Midterm","component_type":"MIDTERM","max_score":50,"weight_percentage":25,"sort_order":1}` | component |
| PUT | `/api/teacher/score-components/{componentId}` | Teacher owner | Update score component. | same as create | component |
| DELETE | `/api/teacher/score-components/{componentId}` | Teacher owner | Delete score component. | none | success |
| GET | `/api/teacher/course-sections/{sectionId}/score-grid` | Teacher owner | Return score entry grid. | none | students, components, scores |
| POST | `/api/teacher/course-sections/{sectionId}/scores` | Teacher owner | Bulk save raw scores. | `{"scores":[{"enrollment_id":1,"score_component_id":1,"raw_score":49}]}` | saved scores |
| POST | `/api/teacher/course-sections/{sectionId}/calculate-grades` | Teacher owner | Calculate weighted scores and final grades. | none | enrollments |
| POST | `/api/teacher/course-sections/{sectionId}/submit-grades` | Teacher owner | Submit and lock final grades. | none | lock state |
| GET | `/api/student/dashboard` | Student | Latest semester summary. | none | GPA and courses |
| GET | `/api/student/semesters` | Student | Semesters where student has enrollments. | none | semesters |
| GET | `/api/student/semesters/{semesterId}/transcript` | Student owner | Selected semester transcript. | none | transcript |
| GET | `/api/student/courses/{enrollmentId}/scores` | Student owner | Score details for one enrollment. | none | scores |
| GET | `/api/student/transcript` | Student | Full transcript and cumulative GPA. | none | transcript |

## Score Calculation

A score component defines one scored part of a course section.

| Term | Meaning |
| --- | --- |
| Raw score | Student's entered score for a component. |
| Max score | Full raw score available for the component. |
| Weight percentage | Component contribution to final course score. |
| Weighted score | Normalized contribution after applying weight. |
| Total score | Sum of all weighted component scores for an enrollment. |
| Final grade | Grade converted from total score using section criteria or global defaults. |

Formula:

```text
weighted_score = (raw_score / max_score) * weight_percentage
total_score = sum(weighted_score)
```

Grade conversion:

1. The service first checks `course_section_grade_scales` for the section.
2. If section criteria exist, those criteria are used.
3. If no section criteria exist, global `grade_scales` are used.
4. Total score is rounded half-up for grade lookup.

Teachers can calculate grades only when score component weights total exactly `100%`.

## GPA Calculation

Credit rules:

- Registered credits include every enrollment, including `W`.
- Earned credits include enrollments where `is_credit_earned = true`.
- GPA credits include enrollments where `is_gpa_counted = true`.

Formula:

```text
semester_gpa = sum(course.credits * enrollment.grade_point)
             / sum(course.credits counted in GPA)
```

Cumulative GPA uses the same formula across all GPA-counted enrollments in every semester.

Grade behavior:

| Grade | GPA Point | GPA Counted | Credit Earned |
| --- | ---: | --- | --- |
| A | 4.00 | yes | yes |
| B+ | 3.50 | yes | yes |
| B | 3.00 | yes | yes |
| C+ | 2.50 | yes | yes |
| C | 2.00 | yes | yes |
| D+ | 1.50 | yes | yes |
| D | 1.00 | yes | yes |
| F | 0.00 | yes | no |
| W | null | no | no |
| I | null | no | no |
| P | null | no | yes |

## Authorization Rules

- Admin can access all admin endpoints.
- Teacher can access only course sections assigned through `course_section_teachers` or the primary `teacher_id`.
- Teacher cannot edit grade criteria, score components, or scores after grades are submitted unless admin unlocks the section.
- Student can view only their own scores and transcript.
- Pending and rejected users are blocked by middleware.

## Testing Guide

Backend commands:

```bash
cd backend
php artisan route:list
php artisan test
php artisan migrate:fresh --seed
```

Docker commands:

```bash
docker exec academic-grade-app php artisan route:list --path=api
docker exec academic-grade-app php artisan test
docker exec academic-grade-app php artisan migrate:fresh --seed
```

### Postman

1. Call `POST http://localhost:8000/api/login`.
2. Copy `data.token`.
3. Set Authorization type to `Bearer Token`.
4. Call a role-specific endpoint.

### VSCode REST Client

```http
POST http://localhost:8000/api/login
Content-Type: application/json

{
  "email": "teacher.one@example.com",
  "password": "password"
}
```

```http
GET http://localhost:8000/api/teacher/course-sections
Authorization: Bearer {{token}}
```

### curl

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"student@example.com\",\"password\":\"password\"}"
```

```bash
curl http://localhost:8000/api/student/transcript \
  -H "Authorization: Bearer TOKEN_HERE"
```
