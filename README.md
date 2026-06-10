# Academic Grade Calculation and GPA Ledger System

Initial monorepo setup for a web application that will calculate student course scores, final grades, semester GPA, and cumulative GPA.

## Tech Stack

- Frontend: Vue.js 3, Vite, TailwindCSS, Axios, Vue Router, Pinia
- Backend: Laravel 12, PHP, Laravel Sanctum
- Database: PostgreSQL
- Environment: Docker and Docker Compose
- Development tools: VSCode and DBeaver

## Project Structure

```text
academic-grade-system/
├── backend/
├── frontend/
├── docker/
│   ├── nginx/
│   ├── php/
│   └── postgres/
├── docker-compose.yml
├── .env.example
├── README.md
└── docs/
    └── 01-project-setup.md
    └── 02-database-design.md
    └── 03-backend-api.md
    └── 04-frontend-guide.md
```

## Installation

```bash
cp .env.example .env
cp backend/.env.example backend/.env
cp frontend/.env.example frontend/.env
docker compose up -d --build
```

Install or refresh dependencies inside containers when needed:

```bash
docker compose exec app composer install
docker compose exec frontend npm install
```

Generate a Laravel application key if `backend/.env` does not already have one:

```bash
docker compose exec app php artisan key:generate
```

Do not run migrations yet. Database tables are intentionally not part of this setup step.

## Docker Commands

```bash
docker compose up -d --build
docker compose ps
docker compose logs -f
docker compose down
docker compose down -v
```

## URLs

- Backend: http://localhost:8000
- API health check: http://localhost:8000/api/v1/health
- Frontend: http://localhost:5173

## DBeaver Connection

- Host: `localhost`
- Port: `5432`
- Database: `academic_grade_db`
- Username: `postgres`
- Password: `postgres`
- Driver: PostgreSQL
