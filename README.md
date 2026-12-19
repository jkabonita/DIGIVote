# DEJAVOTE

**Digital Election Joint Access Voting System** is a campus election platform developed for **Camarines Sur Polytechnic Colleges (CSPC), Student Affairs and Services**. It brings student enrollment lookup, account access, ballot preparation, voting, turnout monitoring, and result exports into one web application.

I led the development of the Laravel application and its voter and administrator workflows. The project addresses a practical campus need: students need a clear way to review and submit their ballots, while election organizers need consistent election configuration and participation reports.

[Live portal on Wasmer](https://dejavote.wasmer.app) · [About the project and team](https://dejavote.wasmer.app/about) · [Portfolio case study](https://jancee.vercel.app/projects/dejavote) · [Source](https://github.com/jkabonita/DIGIVote)

The repository retains its original **DIGIVote** name on GitHub. The product name is **DEJAVOTE**. The Wasmer portal is a public demonstration deployment; institutional credentials and an active election may be required for voter actions. Use synthetic records for demonstrations.

## Purpose and intended users

| User | What DEJAVOTE helps them do |
| --- | --- |
| Student voters | Access an account, view available elections, select candidates or abstain, review a ballot, and explicitly confirm submission. |
| Election organizers and administrators | Maintain colleges, accounts, enrollment lists, elections, positions, candidates, party lists, and platforms; open and close voting; review turnout and export reports. |
| Student Affairs and Services | Coordinate campus election operations through a shared application and documented handover process. |

The project served a **campus community of approximately 15,000 students**, as reported in the project history. This is the community size, **not a claim of 15,000 ballots, concurrent users, or a load-test result**. Participation is counted separately for each election. Current reporting uses the latest uploaded enrollment list for each college as its eligibility denominator.

## Product screenshots

| Election portal | Institutional sign-in | Voter elections dashboard |
| --- | --- | --- |
| ![DEJAVOTE campus election portal](docs/screenshots/election-portal.webp) | ![DEJAVOTE institutional Google sign-in screen](docs/screenshots/institutional-sign-in.webp) | ![DEJAVOTE voter dashboard with the student identifier masked](docs/screenshots/voter-elections-redacted.webp) |

Screenshots document the interface at capture time. The voter dashboard masks the signed-in student identifier.

## Core capabilities

- **Election administration:** draft, publish, open, close, unlock, and extend elections; maintain candidates, party lists, platforms, colleges, and users.
- **Enrollment records:** import PDF student identifiers or XLSX student names and emails by college, then look up enrollment information during account setup.
- **Account access:** Laravel sessions and password authentication, email OTP registration, and a Firebase Google sign-in interface for CSPC email addresses.
- **Ballot workflow:** college filtering for representative positions, configurable maximum selections, candidate selection or abstention, a review screen, and a final typed `CONFIRM` submission.
- **Vote recording:** previous-vote checks, related ballot writes inside a database transaction, completion summaries, and a voter's election history.
- **Reporting:** administrator result pages, participation totals, college turnout, PDF/CSV results, and a separate voter-detail CSV export.
- **Operational support:** audit records for supported actions, cached election/results data, and cache invalidation after casting.
- **Project identity:** a public About page identifies the developer, organizing committee, and JPCS CSPC Chapter partnership.

These describe implemented features. [Architecture and current limitations](docs/architecture.md) explains their exact scope. In particular, the current data model links votes to users and audit records can include selections. **An anonymized PDF does not make the stored ballot anonymous.**

## Documentation

| Guide | Contents |
| --- | --- |
| [Project architecture](docs/architecture.md) | Request flow, modules, data relationships, ballot rules, reporting calculations, and source map. |
| [Local development](docs/development.md) | Requirements, reproducible setup, database and mail configuration, test commands, and troubleshooting. |
| [Wasmer deployment and operations](docs/deployment.md) | GitHub release path, production configuration, data persistence, verification, backups, and maintenance. |
| [Review and verification](docs/verification.md) | What was checked, source-review findings, testing limits, and work required before a real election. |

These guides and this README are the maintained documentation. Older root-level operational notes in some local checkouts are historical and may describe previous hosting or behavior.

## Technology stack

| Layer | Technology and purpose |
| --- | --- |
| Backend | PHP 8.2+ and Laravel 12 for routing, validation, sessions, Eloquent models, and application logic. |
| Interface | Blade templates, Bootstrap 5, Tailwind CSS 3, Alpine.js, and Axios for page rendering, styling, and interactions. |
| Build tools | Vite 6, npm lockfile, and Composer lockfile for reproducible assets and PHP dependencies. |
| Database | SQLite for the example/local configuration and isolated tests; MySQL is declared for the Wasmer app. PostgreSQL is configured as an alternative but has not been validated by this release. |
| Identity and email | Laravel password authentication, Firebase browser Google sign-in, and SMTP for account and OTP messages. |
| Document processing | Smalot PDF Parser for student ID extraction; a custom ZipArchive/XML XLSX importer; Dompdf for reports. |
| Caching and queues | Laravel database-backed cache, sessions, and queue configuration by default. Some account emails explicitly use synchronous SMTP. |
| Hosting | Wasmer Laravel preset, configured in `app.yaml` and connected to GitHub `main`. |
| Verification | PHPUnit 11 feature/unit tests and Vite production builds. |

## Quick start

See [Local development](docs/development.md) for PHP extensions, Windows commands, SMTP setup, and admin provisioning.

~~~bash
git clone https://github.com/jkabonita/DIGIVote.git
cd DIGIVote
composer install
npm ci
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
npm run build
php artisan serve
~~~

Open `http://127.0.0.1:8000`. On PowerShell, `Copy-Item .env.example .env` creates the environment file. This sequence creates a new local database and does not seed an administrator. Before optional seeding, set unique private admin credentials as described in the development guide.

## Validation

~~~bash
composer test
npm run build
~~~

Tests use an in-memory SQLite database through `phpunit.xml`. Use PHP 8.3 for the verified local test environment. Authentication, homepage, profile, registration, ballot confirmation, and PDF identifier extraction checks are included. Passing these checks does not establish production load capacity or election security; see [verification scope](docs/verification.md).

## Deployment

The current target is [dejavote.wasmer.app](https://dejavote.wasmer.app), app `abonitajancee/dejavote`, connected to `jkabonita/DIGIVote` on `main`. The maintained deployment descriptor is [app.yaml](app.yaml). Follow the [release runbook](docs/deployment.md) to preserve the database, uploads, secrets, and `APP_KEY` across releases.

The project is presented as an existing campus election application and a portfolio demonstration. The [documented identity-verification, eligibility, concurrency, and privacy gaps](docs/verification.md#before-another-real-election) must be addressed and independently reviewed before another real election.

## Project structure

~~~text
app/Http/Controllers/   Voter, administrator, authentication, and report flows
app/Http/Requests/      Request validation contracts
app/Models/             Elections, enrollment, accounts, votes, and audit records
app/Services/           Enrollment import and election/cache helpers
app/Console/Commands/   Cache and OTP maintenance commands
database/               Migrations, factories, and optional seed data
resources/              Blade templates, JavaScript, and CSS
routes/                 Session-based web and authentication routes
public/                 Web document root and public assets
tests/                  Feature and unit tests
docs/                   Maintained guides and redacted screenshots
app.yaml                Wasmer Laravel deployment descriptor
~~~

## Attribution and license

Lead developer: **Jancee Kenn Escuro Abonita**, for CSPC Student Affairs and Services. The public About page contains the organizing committee and partnership credits.

No standalone `LICENSE` file is included. The Composer manifest retains the Laravel scaffold's MIT metadata; confirm project ownership and add an explicit project license before redistribution. Institutional names and logos remain the property of their owners.
