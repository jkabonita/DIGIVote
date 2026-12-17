# DEJAVOTE

DEJAVOTE (Digital Election Joint Access Voting System) is a Laravel campus election platform I led development of for CSPC Student Affairs and Services. Student voters use it to access eligible ballots, review choices, and confirm votes. Election staff configure elections, candidates, positions, party lists, and voter lists, then review turnout and results.

The platform served a campus community of 15,000 students, with a separate eligibility list and turnout count for each election. The public election deployment is now paused.

[Portfolio case study](https://jancee.vercel.app/projects/dejavote) · [Source repository](https://github.com/jkabonita/DIGIVote#readme)

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Blade](https://img.shields.io/badge/Views-Blade-F05340?logo=laravel&logoColor=white)](https://laravel.com/docs/blade)
[![Tailwind CSS](https://img.shields.io/badge/CSS-Tailwind%20CSS-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Bootstrap](https://img.shields.io/badge/UI-Bootstrap%205-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![Alpine.js](https://img.shields.io/badge/JS-Alpine.js-8BC0D0?logo=alpinedotjs&logoColor=111827)](https://alpinejs.dev/)
[![Vite](https://img.shields.io/badge/Build-Vite-646CFF?logo=vite&logoColor=white)](https://vite.dev/)
[![SQLite](https://img.shields.io/badge/Database-SQLite-003B57?logo=sqlite&logoColor=white)](https://www.sqlite.org/)
[![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-4169E1?logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![Firebase](https://img.shields.io/badge/Auth-Firebase-FFCA28?logo=firebase&logoColor=111827)](https://firebase.google.com/)
[![Composer](https://img.shields.io/badge/Packages-Composer-885630?logo=packagist&logoColor=white)](https://getcomposer.org/)
[![npm](https://img.shields.io/badge/Packages-npm-CB3837?logo=npm&logoColor=white)](https://www.npmjs.com/)

## Product screenshots

| Election portal | Institutional sign-in | Voter elections dashboard |
| --- | --- | --- |
| ![DEJAVOTE campus election portal](docs/screenshots/election-portal.webp) | ![DEJAVOTE institutional Google sign-in screen](docs/screenshots/institutional-sign-in.webp) | ![DEJAVOTE voter dashboard with the student identifier masked](docs/screenshots/voter-elections-redacted.webp) |

The voter dashboard screenshot masks the signed-in student identifier.

## Contents

- [Features](#features)
- [Technology Stack](#technology-stack)
- [Technology](#technology)
- [Requirements](#requirements)
- [Local Setup](#local-setup)
- [Production Deployment](#production-deployment)
- [Testing](#testing)
- [Security Notes](#security-notes)
- [Project Structure](#project-structure)
- [License](#license)

## Features

- Admin tools for elections, positions, candidates, party lists, platforms, colleges, users, and voter lists.
- Election lifecycle controls for publishing, opening, closing, unlocking, and extending elections.
- Authenticated voter experience with candidate selection, abstentions, vote review, and vote confirmation.
- Configurable maximum selections per position.
- Results and turnout views, with PDF and CSV export options.
- Enrollment lookup and email one-time-password (OTP) verification.
- Email/password authentication and Google sign-in through Firebase.
- Audit-log records for supported administrative and voting actions.

Access to administrative screens and election actions is controlled by the application's authentication and authorization middleware.

## Technology Stack

### Application

| Area | Technology |
| --- | --- |
| Backend language | PHP 8.2+ |
| Application framework | Laravel 12 |
| Server-rendered views | Blade templates |
| Frontend styling | Tailwind CSS and Bootstrap 5 |
| Frontend behavior | Alpine.js and Axios |
| Asset bundling | Vite |

### Data and Services

| Area | Technology |
| --- | --- |
| Default database | SQLite |
| Supported relational database | MySQL or PostgreSQL-compatible Laravel configuration |
| Authentication provider | Laravel authentication and Firebase Google sign-in |
| Dependency management | Composer and npm |
| PDF generation | DomPDF |
| PDF parsing | Smalot PDF Parser |

## Technology

- PHP 8.2+
- Laravel 12
- SQLite by default; MySQL and PostgreSQL can be configured
- Node.js and Vite for frontend asset builds
- Blade, Bootstrap-based UI, and Alpine.js
- DomPDF for PDF output
- Smalot PDF Parser for PDF-based student ID list processing

## Requirements

- PHP 8.2 or later, with the PHP extensions required by Laravel and the installed Composer packages
- Composer 2.x
- Node.js 18 or later and npm
- SQLite, MySQL, or PostgreSQL
- A configured mail transport for registration OTPs, password resets, and account emails
- Firebase project configuration for Google sign-in

## Local Setup

1. Clone the repository and enter the project directory:

   ```bash
   git clone <repository-url>
   cd DEJAVOTE
   ```

2. Install PHP and frontend dependencies:

   ```bash
   composer install
   npm install
   ```

3. Create the local environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp` if needed.

4. Configure `.env` for the local database and mail transport. The example environment uses SQLite and the log mailer. To use SQLite, ensure the configured database file exists, then run:

   ```bash
   php artisan migrate
   ```

5. Build frontend assets:

   ```bash
   npm run build
   ```

6. Start the application. For the full development stack (Laravel server, queue listener, log tail, and Vite), run:

   ```bash
   composer run dev
   ```

   Alternatively, run `php artisan serve` and `npm run dev` in separate terminals.

### Seed Data and Administrator Account

The database seeders create an administrator account. **Set unique administrator credentials before running `php artisan db:seed` or `php artisan migrate --seed`. Never use the seeder defaults in a production environment.** Configure these variables in `.env` first:

```dotenv
ADMIN_COLLEGE_NAME="Administration"
ADMIN_USERNAME="your-admin-username"
ADMIN_EMAIL="admin@example.edu"
ADMIN_STUDENT_ID="your-admin-id"
ADMIN_PASSWORD="use-a-unique-long-password"
ADMIN_KILLCODE="use-a-separate-unique-secret"
```

Keep these values private. If seed data is not needed, run migrations without `--seed` and provision administrator access through your approved deployment process.

### Google Sign-In

Google sign-in uses Firebase in the browser. Configure the Firebase project and its authorized domains for the deployed application. Review the Firebase initialization in `resources/views/home.blade.php` when setting up a different Firebase project.

## Production Deployment

Use your hosting provider's documented PHP-FPM/web-server deployment process. The web document root must point to the repository's `public/` directory, not the repository root.

1. Provision the database, mail transport, HTTPS, and a private production `.env` file. Set `APP_ENV=production`, `APP_DEBUG=false`, and the correct `APP_URL`.
2. Set unique administrator credentials and a separate `ADMIN_KILLCODE` before seeding, if seed data is required. Do not deploy the default seeder credentials.
3. Install production PHP dependencies and build assets:

   ```bash
   composer install --no-dev --prefer-dist --optimize-autoloader
   npm install
   npm run build
   ```

4. Run database migrations and link public storage:

   ```bash
   php artisan migrate --force
   php artisan storage:link
   ```

   Run `php artisan db:seed --force` only if your deployment process requires seeded records and the administrator environment variables above have been configured.

5. Cache routes and compiled views after environment setup:

   ```bash
   php artisan route:cache
   php artisan view:cache
   ```

   **Configuration-cache caveat:** the current admin kill-code middleware and election controller read `ADMIN_KILLCODE` directly with `env()`. Laravel does not load `.env` values for direct `env()` calls after configuration is cached. Do not run `php artisan config:cache` until this value is moved into a config file, or supplied through the process environment and verified in the deployed environment.

6. Ensure `storage/` and `bootstrap/cache/` are writable by the application process. Configure your process manager to keep any required queue workers running, and use the hosting provider's backup, monitoring, and TLS-renewal procedures.

For a new deployment, generate `APP_KEY` once with `php artisan key:generate` and securely preserve it across releases. Do not regenerate it on an existing installation because that can invalidate encrypted data and sessions.

## Testing

Install development dependencies and run the project's test script:

```bash
composer install
composer test
```

Build-check the frontend assets with:

```bash
npm run build
```

## Security Notes

- Never commit `.env`, production credentials, Firebase private credentials, or database exports.
- Keep `APP_DEBUG=false` in production and serve the site over HTTPS.
- Use unique administrator credentials and a distinct admin kill code; rotate them using your deployment's secret-management process.
- Restrict database, log, backup, and uploaded-file access to the application and authorized operators.
- Back up the database and required uploaded files, and test restoration before relying on backups.
- Review authentication, authorization, vote handling, exports, and deployment configuration before using the system for a real election. A README or successful build is not a security audit or certification.

## Project Structure

```text
app/                 Application logic, controllers, models, and services
database/migrations/ Database schema migrations
database/seeders/    Optional baseline and administrator seed data
resources/views/     Blade templates
resources/js/        Frontend JavaScript entry points
resources/css/       Frontend stylesheets
routes/              Web and console routes
tests/               Automated tests
```

## License

No `LICENSE` file is currently included in this repository. Add a license before redistributing or accepting external contributions under specific usage terms.

## Firebase configuration

Configure the FIREBASE_* values listed in `.env.example` in your untracked `.env` or hosting environment, then rebuild Laravel's configuration cache. Google sign-in stays disabled when required values are absent. Firebase web configuration is visible to browsers by design: use an API key restricted to the required Firebase APIs and authorized application origins. Never put service-account private keys or other server credentials in these values. Rotate any previously exposed credentials in their provider console.
