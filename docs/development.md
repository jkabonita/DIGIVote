# Local development

[Back to README](../README.md) · [Architecture](architecture.md) · [Deployment](deployment.md)

## Requirements

- PHP 8.2+ as declared by Composer. PHP 8.3 is the runtime used for this release's local test verification.
- Composer 2 and the PHP extensions required by `composer.lock`. Enable PDO with SQLite for tests, a matching production DB driver, mbstring, OpenSSL, DOM/XML, fileinfo, and ZipArchive for XLSX imports. Verify the installed set with `composer check-platform-reqs`.
- Node.js and npm compatible with the locked Vite 6 toolchain. Use a maintained Node LTS release for deployment. Run `npm ci` to honor `package-lock.json`.
- SQLite for an isolated local database; MySQL for matching the current Wasmer database declaration.
- An SMTP mailbox or local mail-capture service when testing OTP registration and temporary passwords. Google sign-in additionally requires a Firebase project and authorized application domain.

## New checkout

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

For PowerShell, use `Copy-Item .env.example .env`. Only copy the example and generate a key for a new installation. Preserve an existing environment file and key.

Open `http://127.0.0.1:8000`. The example defaults to SQLite with database-backed sessions, cache, and queue storage. Migrations create those supporting tables. For asset hot reload, run `npm run dev` in another terminal; otherwise use the built assets.

The existing `composer run dev` script starts Laravel, Vite, a queue listener, and Pail together. It uses `npx concurrently` from installed development dependencies.

## Environment configuration

| Setting | Local purpose |
| --- | --- |
| `APP_NAME`, `APP_URL` | Product label and URL used in generated links and mail. |
| `APP_KEY` | Application encryption key. Generate once per installation and keep private. |
| `DB_CONNECTION` and `DB_*` | Database driver and connection settings. Use a separate local database, never an operational election database. |
| `SESSION_DRIVER`, `CACHE_STORE` | Default to the database; require migrated support tables. |
| `QUEUE_CONNECTION` | Defaults to the database. A worker is needed for queued work; several account emails currently send synchronously. |
| `MAIL_*` | SMTP connection, sender, and transport configuration. |
| `FIREBASE_*` | Public Firebase web configuration read by `config/firebase.php` and rendered into sign-in pages. These are distinct from private service-account credentials. |
| `ADMIN_*` | Private admin bootstrap values used only if you intentionally run seeders. |

After editing environment values, use `php artisan config:clear` before testing. See the [production cache caveat](deployment.md#environment-and-secrets) before caching configuration.

### Mail testing

The example's default `MAIL_MAILER=log` does not replace every account-mail path: enrollment OTP, registration, and Google profile completion explicitly select `Mail::mailer('smtp')`. Configure `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_SCHEME`, and `MAIL_FROM_ADDRESS` for a test inbox or a local SMTP capture service. Do not send test messages to real students.

### Optional admin provisioning

Migrations do not create an admin. Before running `php artisan db:seed`, set all of the following privately:

~~~dotenv
ADMIN_COLLEGE_NAME="Administration"
ADMIN_USERNAME="your-unique-admin-username"
ADMIN_EMAIL="your-admin@example.edu"
ADMIN_STUDENT_ID="your-unique-admin-id"
ADMIN_PASSWORD="replace-with-a-unique-long-secret"
ADMIN_KILLCODE="replace-with-a-separate-unique-secret"
~~~

Replace every example value. `AdminUserSeeder` has insecure fallback credentials retained from the original project. Never rely on those defaults or publish a seeded demo account with real data. Review `DatabaseSeeder` and `DefaultDataSeeder` before seeding because they also create baseline records. Do not routinely seed an existing production database.

### Google sign-in

Set the public `FIREBASE_API_KEY`, `FIREBASE_AUTH_DOMAIN`, `FIREBASE_PROJECT_ID`, `FIREBASE_STORAGE_BUCKET`, `FIREBASE_MESSAGING_SENDER_ID`, `FIREBASE_APP_ID`, and optional `FIREBASE_MEASUREMENT_ID` values. Authorize the local/deployed hostname in the Firebase project. Do not place service-account JSON or private keys in browser assets.

The existing controller accepts CSPC email formats. For a different institution, the policy is spread across requests/controllers and browser copy; changing display text alone is insufficient. The [current callback limitation](verification.md#before-another-real-election) also needs remediation before operational use.

## Enrollment files

The administrator upload accepts PDF or XLSX files up to 20 MB and requires a valid college.

- PDF imports extract student identifiers with Smalot PDF Parser into `StudentNumber` records. Scanned image PDFs may need a text layer; no OCR dependency is declared here.
- XLSX imports use ZipArchive and XML parsing. The UI accepts `Firstname, Lastname, Email` columns or `NO, Name, Email` with names formatted as `LASTNAME, Firstname Middlename`. Review the import message and record counts after upload.
- Use synthetic names, emails, and IDs in development. Source documents are stored on the private local disk and must not be committed.
- Check [reporting semantics](architecture.md#turnout-and-result-semantics): email lookup and turnout reporting consume XLSX/email records, not the PDF identifier table.

## Checks

~~~bash
composer test
npm run build
~~~

`phpunit.xml` selects an in-memory SQLite database, array sessions/cache, and synchronous queue behavior. No production migration or seed is needed to run tests. If the shell resolves a much newer PHP version than the app's dependencies support, invoke the installed PHP 8.3 binary directly:

~~~powershell
& 'C:/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe' vendor/phpunit/phpunit/phpunit
~~~

That path is an example from the development machine; adapt it to your installation. PHP 8.6 produced vendor deprecation warnings during review; dependencies were not upgraded as part of this documentation release.

## Troubleshooting

| Symptom | Check |
| --- | --- |
| Missing Vite manifest | Run `npm ci` once, then `npm run build` or keep `npm run dev` running. |
| Missing elections/cache/session table | Confirm the local DB target and run `php artisan migrate` for that database. |
| OTP or temporary password is not received | Check SMTP settings and the test mailbox. The log mailer does not override explicit SMTP calls. |
| Login redirects to elections | This is the current successful voter-login destination. |
| Profile email does not change | Email is intentionally immutable in `ProfileUpdateRequest`. |
| `DELETE /profile` returns 405 | Self-service deletion is intentionally absent from web routes. |
| New enrollment upload does not change a report immediately | Inspect the import result, latest list per college, and relevant application caches. |
