# Frontend Guide

## Frontend Folder Structure

The Vue application lives in `frontend/src`.

```text
frontend/src/
|-- assets/                  # Static frontend assets
|-- components/
|   |-- common/              # Buttons, modal, alerts, sidebar, topbar, badges
|   |-- dashboard/           # GPA and credit summary cards
|   |-- forms/               # Base input/select controls
|   `-- tables/              # DataTable
|-- i18n/                    # Translation messages
|-- layouts/                 # Auth, admin, teacher, student shells
|-- pages/
|   |-- auth/                # Login and register
|   |-- admin/               # Admin management screens
|   |-- teacher/             # Teacher grading workflows
|   `-- student/             # Student course and transcript screens
|-- router/                  # Vue Router and role guards
|-- services/                # Axios API modules
|-- stores/                  # Pinia auth and UI stores
|-- utils/                   # Formatters and grade helpers
|-- App.vue
`-- main.js
```

## Core Components

| Component | Purpose |
| --- | --- |
| `BaseButton` | Consistent button styles and loading state. |
| `BaseInput` | Shared text, number, password, and date input wrapper. |
| `BaseSelect` | Shared select wrapper with `v-model` support. |
| `BaseModal` | Reusable modal shell. |
| `DataTable` | Table-heavy layout for admin, teacher, and student data. |
| `LoadingSpinner` | Inline spinner for loading actions. |
| `AlertMessage` | Success, info, warning, and error messages. |
| `GradeBadge` | Grade labels with color by grade. |
| `GpaCard` | GPA dashboard value card. |
| `CreditSummaryCard` | Credit summary value card. |
| `Sidebar` | Role navigation menu. |
| `Topbar` | User info, logout, language/theme controls, and mobile menu toggle. |

## Page List By Role

| Role | Page | Path | Description |
| --- | --- | --- | --- |
| Public | Login | `/login` | Authenticates approved users and redirects by role. |
| Public | Register | `/register` | Creates pending teacher or student accounts. |
| Admin | Dashboard | `/admin/dashboard` | Shows total students, teachers, courses, semesters, and enrollments. |
| Admin | Users | `/admin/users` | Filters users by role/status and approves or rejects accounts. |
| Admin | Academic Years | `/admin/academic-years` | Creates, edits, and deletes academic years. |
| Admin | Semesters | `/admin/semesters` | Creates, edits, and deletes semesters. |
| Admin | Courses | `/admin/courses` | Manages course catalog records. |
| Admin | Course Sections | `/admin/course-sections` | Assigns courses, semesters, section numbers, and one or more instructors. |
| Admin | Grade Scales | `/admin/grade-scales` | Manages global grade conversion settings. |
| Admin | Curriculum | `/admin/curriculum` | Assigns courses to curriculum years and groups. |
| Admin | Reports | `/admin/reports` | Views semester reports and student transcripts. |
| Teacher | Dashboard | `/teacher/dashboard` | Shows assigned sections and grade submission status. |
| Teacher | Course Sections | `/teacher/course-sections` | Lists sections assigned to the current teacher. |
| Teacher | Section Detail | `/teacher/course-sections/:id` | Shows course, students, components, and criteria links. |
| Teacher | Score Components | `/teacher/course-sections/:id/components` | Creates and edits weighted score components. |
| Teacher | Grade Criteria | `/teacher/course-sections/:id/grade-criteria` | Creates and edits section-level grade conversion criteria. |
| Teacher | Score Grid | `/teacher/course-sections/:id/score-grid` | Enters raw scores, saves scores, and calculates grades. |
| Teacher | Grade Submission | `/teacher/course-sections/:id/submit-grades` | Reviews and submits final grades. |
| Student | Dashboard | `/student/dashboard` | Shows current semester credits, GPA, and latest courses. |
| Student | My Courses | `/student/courses` | Lists enrolled courses across transcripts. |
| Student | Course Score Detail | `/student/courses/:enrollmentId/scores` | Shows component scores and weighted scores for one course. |
| Student | Semester Transcript | `/student/semester-transcript` | Displays one selected semester transcript. |
| Student | Full Transcript | `/student/full-transcript` | Displays all semester transcripts and cumulative GPA. |
| Student | GPA Summary | `/student/gpa-summary` | Shows GPA by semester and a simple GPA trend. |

## Authentication Flow

1. The user logs in at `/login`.
2. `authStore.login()` calls `POST /api/login`.
3. The returned Sanctum token and user profile are stored in `localStorage`.
4. The router guard redirects by role:
   - admin: `/admin/dashboard`
   - teacher: `/teacher/dashboard`
   - student: `/student/dashboard`
5. Protected routes require a token and a matching role.
6. If the app has a token but no user profile, the guard calls `GET /api/me`.
7. If the API returns `401`, the Axios interceptor clears the session and redirects to `/login`.
8. Logout calls `POST /api/logout`, clears local auth state, and returns to `/login`.

Pending and rejected users cannot log in because the backend blocks them.

## Route Guard Rules

- Guest-only auth pages redirect authenticated users to their role dashboard.
- Unauthenticated users are sent to `/login?redirect=<target>`.
- Admin routes require `role = admin`.
- Teacher routes require `role = teacher`.
- Student routes require `role = student`.
- Role mismatch redirects to the authenticated user's own dashboard.
- Route transitions update global loading state in `uiStore`.

## API Connection

`frontend/src/services/api.js` creates the Axios instance.

- Base URL comes from `VITE_API_BASE_URL`.
- Local default is `http://localhost:8000/api`.
- Bearer token is attached automatically from `localStorage.auth_token`.
- `401` responses clear the session and redirect to `/login`.
- Request/response interceptors update global loading state.

Service modules:

| File | Purpose |
| --- | --- |
| `authService.js` | Register, login, logout, current user. |
| `adminService.js` | Admin dashboard, users, CRUD resources, reports, unlock grades. |
| `teacherService.js` | Assigned sections, grade criteria, score components, score grid, grade submission. |
| `studentService.js` | Dashboard, semesters, course scores, transcripts. |

Laravel error envelope:

```json
{
  "success": false,
  "message": "Error message",
  "errors": {}
}
```

## State Management

### authStore

State:

- `user`
- `token`
- `role`
- `isAuthenticated`

Actions:

- `login(credentials)`
- `register(form)`
- `logout()`
- `fetchMe()`
- `clear()`
- `dashboardPath()`

### uiStore

State:

- sidebar open/closed
- manual, route, and request loading
- alert message
- language (`en`, `th`)
- theme (`light`, `dark`)

Actions:

- sidebar open/close/toggle
- route/request loading setters
- show/clear alert
- set language
- set theme
- translate messages with `t(key, replacements)`

## Grade Badge Colors

| Grade | Color |
| --- | --- |
| A | Green |
| B+, B | Blue |
| C+, C | Yellow |
| D+, D | Orange |
| F | Red |
| W, I | Gray |
| P | Purple |

## Build And Run Guide

From the `frontend` folder:

```bash
npm install
npm run dev
npm run build
npm run preview
```

Local frontend URL:

```text
http://localhost:5173
```

Create `frontend/.env` from `frontend/.env.example`:

```env
VITE_API_BASE_URL=http://localhost:8000/api
```

## Docker Run Guide

From the project root:

```bash
docker compose up -d
docker compose logs frontend
docker compose restart frontend
docker compose down
```

Frontend container URL:

```text
http://localhost:5173
```

Backend API URL through Nginx:

```text
http://localhost:8000/api
```

## Full Project Run Guide

Start PostgreSQL, Laravel, Nginx, and Vue:

```bash
docker compose up -d --build
```

Run migrations and seeders:

```bash
docker exec academic-grade-app php artisan migrate:fresh --seed
```

Check backend routes:

```bash
docker exec academic-grade-app php artisan route:list --path=api
```

Run backend tests:

```bash
docker exec academic-grade-app php artisan test
```

Run frontend build:

```bash
docker exec academic-grade-frontend npm run build
```

Open the application:

```text
Frontend: http://localhost:5173
Backend API: http://localhost:8000/api
```

## Demo Accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@example.com` | `password` |
| Teacher | `teacher.one@example.com` | `password` |
| Teacher | `teacher.two@example.com` | `password` |
| Student | `student@example.com` | `password` |

## Manual Smoke Test

1. Run `docker compose up -d`.
2. Open `http://localhost:5173`.
3. Login as `admin@example.com` and confirm redirect to `/admin/dashboard`.
4. Login as `teacher.one@example.com` and confirm redirect to `/teacher/dashboard`.
5. Login as `student@example.com` and confirm redirect to `/student/dashboard`.
6. Confirm admin can view users/courses.
7. Confirm teacher can open score grid and grade criteria.
8. Confirm student can view transcript and GPA summary.
