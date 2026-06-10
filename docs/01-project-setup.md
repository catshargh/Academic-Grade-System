# Project Setup

## Overview

The Academic Grade Calculation and GPA Ledger System is a monorepo web application for calculating student course scores, final grades, semester GPA, and cumulative GPA.

The project currently contains:

- Laravel API backend with Sanctum authentication
- Vue 3 frontend built with Vite and TailwindCSS
- PostgreSQL database
- Docker Compose local development environment
- Project documentation under `docs/`

## Folder Structure

```text
academic-grade-system/
|-- backend/                 # Laravel API application
|-- frontend/                # Vue 3 + Vite application
|-- docker/
|   |-- nginx/               # Nginx config for Laravel API proxy
|   |-- php/                 # PHP-FPM Docker image
|   `-- postgres/            # PostgreSQL init folder
|-- docker-compose.yml
|-- .env.example
|-- README.md
`-- docs/
    |-- 01-project-setup.md
    |-- 02-database-design.md
    |-- 03-backend-api.md
    `-- 04-frontend-guide.md
```

## Tools Used

| Area | Tools |
| --- | --- |
| Backend | Laravel 12, PHP 8.3, Laravel Sanctum |
| Frontend | Vue 3, Vite, TailwindCSS, Axios, Vue Router, Pinia |
| Database | PostgreSQL 16 |
| Runtime | Docker, Docker Compose, Nginx, PHP-FPM, Node.js |
| Development | VSCode, DBeaver |

## Docker Services

| Service | Container | Purpose | Port |
| --- | --- | --- | --- |
| `app` | `academic-grade-app` | Laravel PHP-FPM backend | internal `9000` |
| `web` | `academic-grade-web` | Nginx API proxy | `8000` |
| `db` | `academic-grade-db` | PostgreSQL database | `5432` |
| `frontend` | `academic-grade-frontend` | Vite development server | `5173` |

Local URLs:

```text
Backend API: http://localhost:8000/api
API health:  http://localhost:8000/api/v1/health
Frontend:    http://localhost:5173
```

## Environment Files

Copy the example environment files before running locally:

```bash
cp .env.example .env
cp backend/.env.example backend/.env
cp frontend/.env.example frontend/.env
```

Backend database defaults for Docker:

```env
APP_NAME="Academic Grade System"
APP_URL=http://localhost:8000
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=academic_grade_db
DB_USERNAME=postgres
DB_PASSWORD=postgres
SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173
SESSION_DOMAIN=localhost
FRONTEND_URL=http://localhost:5173
```

Frontend API default:

```env
VITE_API_BASE_URL=http://localhost:8000/api
```

## Install Dependencies

Backend:

```bash
cd backend
composer install
```

Frontend:

```bash
cd frontend
npm install
```

With Docker:

```bash
docker compose exec app composer install
docker compose exec frontend npm install
```

## Run The Project

From the project root:

```bash
docker compose up -d --build
```

Run migrations and seed the demo academic semester:

```bash
docker exec academic-grade-app php artisan migrate:fresh --seed
```

Open the app:

```text
Frontend: http://localhost:5173
Backend:  http://localhost:8000/api
```

Demo accounts:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@example.com` | `password` |
| Teacher | `teacher.one@example.com` | `password` |
| Teacher | `teacher.two@example.com` | `password` |
| Student | `student@example.com` | `password` |

## Stop Containers

```bash
docker compose down
```

Stop containers and remove named volumes:

```bash
docker compose down -v
```

## Connect PostgreSQL In DBeaver

Create a PostgreSQL connection:

| Field | Value |
| --- | --- |
| Host | `localhost` |
| Port | `5432` |
| Database | `academic_grade_db` |
| Username | `postgres` |
| Password | `postgres` |

If DBeaver cannot connect:

```bash
docker compose ps
docker compose logs db
```

## Common Troubleshooting Commands

Check running services:

```bash
docker compose ps
```

View all logs:

```bash
docker compose logs -f
```

View one service log:

```bash
docker compose logs -f app
docker compose logs -f web
docker compose logs -f frontend
docker compose logs -f db
```

Rebuild containers:

```bash
docker compose up -d --build
```

Clear Laravel cache:

```bash
docker exec academic-grade-app php artisan config:clear
docker exec academic-grade-app php artisan cache:clear
```

Run backend tests:

```bash
docker exec academic-grade-app php artisan test
```

Run frontend build:

```bash
docker exec academic-grade-frontend npm run build
```

Access PostgreSQL:

```bash
docker exec -it academic-grade-db psql -U postgres -d academic_grade_db
```
