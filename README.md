<div align="center">

# EduHelp

**Calm, data-driven academic intelligence & rubric-based assessment platform for NCTB students (Classes 6–12).**

Organize your exam-wise syllabus, take timed MCQ/Short/Creative chapter assessments, get criterion-level AI feedback, and track genuine mastery over time.

<p align="center">
  <a href="https://github.com/monir4724/EduHelp/stargazers"><img src="https://img.shields.io/github/stars/monir4724/EduHelp?style=flat-square" alt="GitHub Stars"></a>
  <a href="https://github.com/monir4724/EduHelp/issues"><img src="https://img.shields.io/github/issues/monir4724/EduHelp?style=flat-square" alt="GitHub Issues"></a>
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Database-SQLite%20%7C%20PostgreSQL-003B57?style=flat-square&logo=sqlite&logoColor=white" alt="SQLite / PostgreSQL">
  <img src="https://img.shields.io/badge/Docker-Ready-2496ED?style=flat-square&logo=docker&logoColor=white" alt="Docker Ready">
  <img src="https://img.shields.io/badge/License-MIT-green?style=flat-square" alt="MIT License">
</p>

<p align="center">
  <a href="#-screenshots">Screenshots</a> •
  <a href="#-key-features">Features</a> •
  <a href="#-architecture">Architecture</a> •
  <a href="#-quick-start">Quick Start</a> •
  <a href="#-api-overview">API</a> •
  <a href="#-testing--qa">Testing</a>
</p>

<br>

<img src="qa/screenshots/01_landing.png" alt="EduHelp Landing Page" width="100%">

</div>

---

## Table of Contents

- [About EduHelp](#-about-eduhelp)
- [Core Principles](#-core-principles)
- [Key Features](#-key-features)
- [Screenshots](#-screenshots)
- [Architecture](#-architecture)
- [Tech Stack](#-tech-stack)
- [Quick Start](#-quick-start)
  - [Option A: Local Setup (SQLite)](#option-a-local-setup-sqlite)
  - [Option B: Docker Compose](#option-b-docker-compose)
  - [Production / Render Deployment](#production--render-deployment)
- [Environment Variables](#-environment-variables)
- [Project Structure](#-project-structure)
- [API Overview](#-api-overview)
- [Database & Seeded Curriculum](#-database--seeded-curriculum)
- [Testing & QA](#-testing--qa)
- [License](#-license)

---

## About EduHelp

**EduHelp** is a full-stack Laravel 13 web platform built around the **Bangladesh NCTB curriculum** (Classes 6–12). Instead of passive reading or generic scores, it enforces a disciplined loop:

1. **Configure Syllabus** — Set up a Two-Exam or Three-Exam system with tentative dates and chapter selections per exam.
2. **Assess with Timers** — Take chapter assessments combining **MCQ**, **Short**, and **Creative (ক, খ, গ, ঘ)** questions with server-backed deadlines and autosave.
3. **Evaluate by Rubric** — Written answers are graded against binary criterion rubrics (`0 | 1`) via AI (with image/vision support) and can be cross-checked or appealed to teachers.
4. **Fix Mistakes & Master** — Track weak concepts, follow a rule-based study plan, and validate true mastery at least 2 days after chapter completion.

---

## Core Principles

| Rule | How EduHelp Enforces It |
| :--- | :--- |
| **`Completed ≠ Mastered`** | Finishing reading marks a chapter `completed`. Mastery (`is_mastered`) unlocks only after scoring **≥ 70%** on a non-practice assessment **≥ 2 days** later. |
| **Official vs. Retry Separation** | First-attempt official scores drive progress analytics separately from practice retries. |
| **Server-Authoritative Timers** | Section deadlines live on the server; expired sections are automatically submitted via `/api/jobs/autosubmit`. |
| **Anonymized Grading** | The `Grader` interface never receives student names or emails — only question data, rubric criteria, answer text, and images. |
| **Production Safety** | Demo login routes load only when `APP_ENV=local`. Missing AI credentials in `production` raise an explicit error instead of silently falling back. |

---

## Key Features

### Student Portal
- **Dashboard & Analytics**: Overall syllabus completion, study consistency charts (Weekly / Monthly), official score progression, subject-wise status, mistake tracker by concept, and daily creative question quota.
- **Syllabus & Exam Center**: Manage Two-Exam or Three-Exam structures, update exam dates, search/filter chapters, and track `Not Started` / `In Progress` / `Completed` / `Mastered`.
- **Timed Exam Engine**: Separate sections for MCQ, Short, and Creative (`ক, খ, গ, ঘ`) questions, autosave per answer part, formula/image upload support (up to 3 images, 2 MB each), and instant MCQ grading.
- **Results, Closures & Appeals**: Criterion-level feedback (`evidence`, `missing`, `mistake_type`), model-answer viewing locks, and 7-day written answer appeal workflow.
- **Study Plan & Notifications**: Rule-based daily priorities and deduplicated evaluation-ready notifications.

### AI Grading Pipeline (`app/Modules/Grading`)
- **[`Grader`](app/Modules/Grading/Grader.php)**: Strict interface separating grading logic from student PII.
- **[`AiGrader`](app/Modules/Grading/AiGrader.php)**:
  - Calls any OpenAI-compatible chat completions endpoint (`gpt-4o-mini` by default) with a strict JSON rubric prompt.
  - Supports **multimodal vision inputs** (`image_urls`) when provided.
  - Normalizes and validates AI responses (`score` clamped to `0 | 1`, valid `mistake_type`, guaranteed coverage of every criterion ID).
  - Includes a **smart `localFallback()`** for non-production development using Bengali & English keyword matching against `key_points` and rubric descriptions (rejects long irrelevant/gibberish answers instead of checking length alone).
  - **Disables fallback in production** (`RuntimeException` if `AI_API_URL` or `AI_API_KEY` is missing).
- **[`EvaluationFinalizer`](app/Modules/Grading/EvaluationFinalizer.php)**: Aggregates answer scores once all sections are submitted and graded, updates chapter mastery (using Carbon 3-safe `diffInDays`), and inserts a single deduplicated student notification.

### Teacher Panel (`/teacher`)
- Review anonymized written evaluations.
- Override criterion scores with audit trail.
- Resolve student appeals within the appeal window.

### Admin Panel (`/admin`)
- Overview stats: total users, attempts, pending/failed AI evaluations, draft questions.
- Full CRUD for curriculum (`versions`, `subjects`, `chapters`, `concepts`), question bank versioning & publishing.
- Manage test blueprints, mark schemes, daily creative limits, schools & exam system verification, users, and audit logs.
- Re-queue failed/disputed AI evaluations.

---

## Screenshots

<table>
  <tr>
    <td width="50%" align="center">
      <b>Student Dashboard</b><br>
      <img src="qa/screenshots/04_student_dashboard.png" alt="Student Dashboard" width="100%">
    </td>
    <td width="50%" align="center">
      <b>Syllabus & Mastery Tracker</b><br>
      <img src="qa/screenshots/05_student_syllabus.png" alt="Syllabus Tracker" width="100%">
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Exam Center</b><br>
      <img src="qa/screenshots/06_student_exam_center.png" alt="Exam Center" width="100%">
    </td>
    <td width="50%" align="center">
      <b>Take Test (Chapter Assessments)</b><br>
      <img src="qa/screenshots/07_student_take_test.png" alt="Take Test" width="100%">
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <b>Exam Result & Breakdown</b><br>
      <img src="qa/screenshots/11_exam_result.png" alt="Exam Result" width="100%">
    </td>
    <td width="50%" align="center">
      <b>Admin Control Panel</b><br>
      <img src="qa/screenshots/13_admin_overview.png" alt="Admin Overview" width="100%">
    </td>
  </tr>
</table>

---

## Architecture

```mermaid
flowchart LR
    U["Student / Teacher / Admin UI<br/>(public/*.html + vanilla JS)"] -->|REST / Session Auth| A["Laravel 13 API<br/>(bootstrap/app.php)"]
    A --> M["Middleware<br/>(trustProxies, Role, NoStore, JobSecret)"]
    M --> DB[("SQLite / PostgreSQL<br/>42 Tables")]
    M --> Q["grading_jobs Queue<br/>(/api/jobs/grade)"]
    Q --> G["AiGrader<br/>(OpenAI-compatible / Smart Local Fallback)"]
    G --> F["EvaluationFinalizer<br/>(Totals, Mastery & Notifications)"]
    F --> DB
```

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP 8.3, Laravel 13, Laravel Sanctum 4, Laravel Socialite 5 (Google OAuth) |
| **Frontend** | HTML5, Modular CSS Design System (`Midnight Navy & Cobalt`), Vanilla JS, Vite 8, Tailwind CSS 4 |
| **Database** | SQLite (default local) / PostgreSQL (Supabase / production ready) |
| **AI Grading** | OpenAI-compatible Chat Completions API (`gpt-4o-mini` default) + smart Bengali/English keyword fallback in dev |
| **Containerization** | Docker (`php:8.3-cli-alpine`), Docker Compose, Render-ready `Dockerfile` (`--no-reload`) |
| **Testing & Style** | PHPUnit 12, Playwright E2E, Laravel Pint |

---

## Quick Start

### Prerequisites
- PHP `^8.3` with extensions: `bcmath`, `intl`, `mbstring`, `pdo_sqlite` (or `pdo_pgsql`), `xml`, `zip`
- Composer `2.x`
- Node.js `18+` & npm (optional for local Vite dev/build)

### Option A: Local Setup (SQLite)

```bash
# 1. Clone the repository
git clone https://github.com/monir4724/EduHelp.git
cd EduHelp

# 2. Install PHP dependencies
composer install

# 3. Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# 4. Ensure SQLite file exists, migrate, and seed curriculum data
touch database/database.sqlite   # On Windows PowerShell: New-Item database/database.sqlite -ItemType File
php artisan migrate --seed

# 5. Install frontend packages and build assets
npm install
npm run build

# 6. Start the server
php artisan serve
```

Visit `http://127.0.0.1:8000`.

### Option B: Docker Compose

```bash
# Build and start app (port 8000) + Vite (port 5173)
docker compose up --build -d

# View logs
docker compose logs -f app
```

The container entrypoint ([`docker/entrypoint.sh`](docker/entrypoint.sh)) automatically:
- Creates `.env` from `.env.example` if missing
- Initializes `database/database.sqlite` when `DB_CONNECTION=sqlite`
- Runs `php artisan migrate --force`
- Seeds the database only if the `users` table is empty
- Builds Vite assets if `public/build/manifest.json` is absent

### Production / Render Deployment

This repo is configured for reverse-proxy hosting like **Render**:
- [`Dockerfile`](Dockerfile) runs `php artisan serve --host=0.0.0.0 --port=8000 --no-reload` so platform environment variables pass cleanly to the web server process.
- [`bootstrap/app.php`](bootstrap/app.php) enables `$middleware->trustProxies(at: '*');` so Google OAuth callback URLs resolve to `https://`.
- Set `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=pgsql` (or your managed DB), `GOOGLE_*`, `ADMIN_PASSWORD_HASH`, `JOB_SECRET`, and `AI_API_*` in your host's environment variables.

---

## Environment Variables

Key variables from [`.env.example`](.env.example):

| Variable | Description | Default |
| :--- | :--- | :--- |
| `APP_ENV` | Application environment (`local` enables `/api/demo-login` & fallback grader) | `local` |
| `DB_CONNECTION` | Database driver (`sqlite` or `pgsql`) | `sqlite` |
| `GOOGLE_CLIENT_ID` | Google OAuth Client ID (Socialite) | — |
| `GOOGLE_CLIENT_SECRET` | Google OAuth Client Secret | — |
| `GOOGLE_REDIRECT_URI` | OAuth callback URI | `/auth/google/callback` |
| `AI_API_URL` | OpenAI-compatible chat completions endpoint | `https://api.openai.com/v1/chat/completions` |
| `AI_API_KEY` | API key for AI rubric grading (required in `production`) | — |
| `AI_MODEL` | Model identifier used by `AiGrader` | `gpt-4o-mini` |
| `ADMIN_PASSWORD_HASH` | Bcrypt hash for Admin panel login | — |
| `JOB_SECRET` | Shared secret header for `/api/jobs/*` endpoints | — |

---

## Project Structure

```text
EduHelp/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/        # Auth, curriculum, content versioning, rules, logs
│   │   │   ├── Jobs/         # Autosubmit, grading worker, reminder endpoints
│   │   │   ├── Student/      # Auth, dashboard, syllabus, attempts, results, plan
│   │   │   └── Teacher/      # Evaluation overrides & appeal resolution
│   │   └── Middleware/       # Role, NoStoreApi, JobSecret
│   └── Modules/
│       └── Grading/          # Grader interface, AiGrader, EvaluationFinalizer
├── bootstrap/app.php         # Routing, trustProxies, Sanctum & middleware config
├── config/services.php       # Google OAuth, AI API, Admin & Jobs config
├── database/
│   ├── migrations/           # 8 migration files (42 tables)
│   └── seeders/              # Class 6 NCTB seeders + Class 9 sample subjects + Demo user
├── docker/entrypoint.sh      # Automated container startup & migration/seed script
├── public/                   # Multi-page HTML/CSS/JS frontend (Student, Teacher, Admin)
├── qa/                       # Automated QA scripts, reports & UI screenshots
├── routes/                   # web.php, api.php, admin.php, teacher.php, jobs.php
├── tests/                    # PHPUnit feature tests + Playwright E2E tests
├── Dockerfile                # Production container image (--no-reload)
└── docker-compose.yml        # Local Docker stack (app + vite)
```

---

## API Overview

| Group | Prefix | Auth | Highlights |
| :--- | :--- | :--- | :--- |
| **Student** | `/api` | Session (`role:student`) | `/profile`, `/schools`, `/curriculum`, `/exams`, `/chapters/{id}`, `/dashboard`, `/attempts`, `/answers/{id}/images`, `/attempts/{id}/result`, `/mistakes`, `/plan`, `/notifications` |
| **Teacher** | `/api/teacher` | Session (`role:teacher`) | `/evaluations`, `/answers/{id}/override`, `/appeals`, `/appeals/{id}` |
| **Admin** | `/api/admin` | Session (`role:admin`) | `/stats`, `/curriculum`, `/questions`, `/versions/{id}/publish`, `/rules`, `/blueprints/{subject}`, `/mark-schemes/{subject}`, `/evaluations`, `/schools`, `/users`, `/logs` |
| **Jobs** | `/api/jobs` | `JobSecretMiddleware` | `POST /autosubmit`, `POST /grade`, `POST /remind` |
| **OAuth** | `/auth/google/*` | Public | `/redirect`, `/callback` |

---

## Database & Seeded Curriculum

Running `php artisan migrate --seed` creates **42 tables** and seeds rich Bengali & English NCTB content:

- **Class 6 NCTB Seeders**:
  - `Class6BanglaSeeder`
  - `Class6BanglaGrammarSeeder`
  - `Class6AnandapathSeeder`
  - `Class6EnglishForTodaySeeder`
  - `Class6MathematicsSeeder`
- **Class 9 Sample Subjects** (`DatabaseSeeder`): রসায়ন, সাধারণ গণিত, উচ্চতর গণিত (with MCQs, Short, and Creative questions + rubrics).
- **Default Accounts**: System Admin (`admin@eduhelp.local`) and Demo Student (`student@eduhelp.local` via `DemoUserSeeder`).

---

## Testing & QA

```bash
# Run full PHPUnit test suite
php artisan test --compact

# Run grading pipeline tests only
php artisan test tests/Feature/GradingPipelineTest.php --compact

# Run core flow tests
php artisan test tests/Feature/EduHelpTest.php --compact

# Run Playwright E2E tests
npm run test:e2e

# Format PHP files with Laravel Pint
vendor/bin/pint
```

---

## License

This project is open-source software licensed under the **MIT License**.

<div align="center">
  <sub>Built by <a href="https://github.com/monir4724">monir4724</a> • Star ⭐ this repo if you find it useful!</sub>
</div>
