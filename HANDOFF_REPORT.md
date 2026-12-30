# EduHelp – Partner Handoff Report

## Report date

2026-12-30

## What was worked on today

1. The project was started and checked through the browser.
2. Class 6 student demo data was aligned with the completed curriculum.
3. Static HTML routing was fixed for the PHP development server.
4. Student dashboard data was corrected so it uses real attempt/activity records instead of demo chart values.
5. The onboarding and settings flows were checked for class, medium, group, fourth subject, and school handling.
6. Browser E2E tests were added for login, Class 6 syllabus, and MCQ practice.
7. The complete PHP test suite and frontend build were rerun.

## Main fixes and changes

### 1. Demo student profile corrected

File:

- `database/seeders/DemoUserSeeder.php`

The demo student is now:

- Email: `student@eduhelp.local`
- Password: `Student@1234`
- Class: `6`
- Medium: `bangla`
- Stream: `null`
- Fourth subject: `null`

The demo student now receives Class 6 subject and chapter progress instead of a Class 9 science profile.

The demo seeder is also called by `DatabaseSeeder`.

### 2. PHP static-file routing fixed

Files:

- `public/index.php`
- `router.php`

Before the fix, opening `/login.html` through the PHP built-in server could return the landing page instead of the login page.

A dedicated development router now:

- serves real files from `public/`
- sends `/api/*` and Laravel routes to `public/index.php`
- keeps static HTML, CSS, JavaScript, and images working

### 3. Dashboard corrected

File:

- `app/Http/Controllers/Student/DashboardController.php`

Changes:

- Added real `in_progress_count` per subject.
- Added recorded weekly study activity based on submitted test-section start/submission times.
- Added recorded monthly study activity.
- Removed sample weekly chart values such as `1.8`, `2.4`, and `2.9`.

Frontend file:

- `public/assets/js/student/dashboard.js`

The Study Consistency chart now reads `study_consistency.weekly` and `study_consistency.monthly` from the dashboard API.

### 4. Onboarding fourth-subject logic corrected

File:

- `public/assets/js/student/onboarding.js`

For Class 9–12, the fourth-subject dropdown now filters to fourth subjects instead of adding every curriculum subject.

### 5. Results history corrected

File:

- `public/assets/js/student/results.js`

The results page previously loaded only the first 12 chapters. It now requests and displays attempts from every chapter in the selected curriculum.

### 6. Demo seeding wired into the main seeder

File:

- `database/seeders/DatabaseSeeder.php`

The main seeder now calls `DemoUserSeeder` after the Class 6 subject seeders.

### 7. Browser test tooling added

Files:

- `playwright.config.js`
- `tests/e2e/auth.spec.js`
- `tests/e2e/class-six-curriculum.spec.js`
- `tests/e2e/mcq-practice.spec.js`
- `package.json`

Added command:

```powershell
npm run test:e2e
```

Browser journeys cover:

- invalid demo login
- valid demo login
- Class 6 syllabus visibility
- MCQ practice start, answer, submit, and result page

## Validation performed

### PHP tests

Command:

```powershell
vendor\bin\phpunit
```

Result:

- 13 tests passed
- 14,395 assertions passed

### Playwright browser tests

Command:

```powershell
npm run test:e2e
```

Result:

- 3 browser tests passed

Covered journeys:

- login success/failure
- Class 6 curriculum visibility
- MCQ practice complete flow

### Frontend build

Command:

```powershell
npm run build
```

Result:

- Vite build passed

### Live server

The project was tested at:

- `http://127.0.0.1:8000/`
- `http://127.0.0.1:8000/login.html`
- `http://127.0.0.1:8000/dashboard.html`

Live page checks:

- login page: HTTP 200
- dashboard page: HTTP 200
- unauthenticated API: HTTP 401 as intended

## Demo account information

```text
Student
Email: student@eduhelp.local
Password: Student@1234

Teacher
Email: teacher@eduhelp.local
Password: Teacher@1234

Admin
Use the admin demo/login flow in the project.
```

## Environment requirements

PHP:

- PHP 8.3 is required
- The project was tested with PHP 8.3.38
- SQLite extensions must be enabled
- Docker was unavailable in this environment
- SQLite was used as the infrastructure fallback

Node:

- Node.js was available
- Playwright Chromium was available
- Playwright browser tests passed

## Setup instructions for partner

From the project root:

```powershell
npm install
npm run build
composer install
```

Create and migrate the local database:

```powershell
php artisan migrate --force
php artisan db:seed --no-interaction
```

Start the app with PHP 8.3 and SQLite extensions, using the included router:

```powershell
php -S 127.0.0.1:8000 -t public router.php
```

If `php` resolves to PHP 8.0 instead of PHP 8.3 on Windows, use the PHP 8.3 executable path that is on this machine or install PHP 8.3 and confirm:

```powershell
php -v
```

Run tests:

```powershell
vendor\bin\phpunit
npm run test:e2e
npm run build
```

Open:

- `http://127.0.0.1:8000/login.html`

## Files for partner to review first

1. `HANDOFF_REPORT.md`
2. `database/seeders/DemoUserSeeder.php`
3. `database/seeders/DatabaseSeeder.php`
4. `app/Http/Controllers/Student/DashboardController.php`
5. `public/assets/js/student/dashboard.js`
6. `public/assets/js/student/onboarding.js`
7. `public/assets/js/student/results.js`
8. `router.php`
9. `public/index.php`
10. `tests/Feature/EduHelpTest.php`
11. `tests/e2e/`
