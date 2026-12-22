# Wasmer deployment and operations

[Back to README](../README.md) · [Development](development.md) · [Verification](verification.md)

## Current release target

| Setting | Value |
| --- | --- |
| Source repository | `https://github.com/jkabonita/DIGIVote` |
| Deploy branch | `main` |
| Wasmer app | `abonitajancee/dejavote` |
| App ID | `da_RxJIdtAU5B5l` |
| Public URL | `https://dejavote.wasmer.app` |
| Active Wasmer version | `v19` |
| Active package digest | `sha256:d9f92f5b993d29e6efac917a5752bdbdad503c71f53cacfb2dcc893578455a69` |
| Public project page | `https://dejavote.wasmer.app/about` |
| Descriptor | `app.yaml` |
| Build preset | Wasmer Laravel/Anybuild with Composer and `npm run build` |
| Database declaration | Managed MySQL capability |
| Health endpoint | `/up` |

The active version was verified on December 23, 2026 (Asia/Singapore). Version `v19`, created December 22, 2026 at 19:08:19 UTC, applies runtime credential and cookie-setting changes to the same clean package first deployed as `v16`, built from source commit `680a66f23e4f2783022640fc8a29e616146cf919`. It excludes the private `.env`, local databases, and working-tree metadata. Health, public pages, session cookie settings, database connectivity, and rejection of a synthetic invalid login were verified; institutional sign-in, mail delivery, durable uploads, and election integrity remain separate checks.

## Deployment configuration

`app.yaml` selects the Laravel preset, `public/` as the web root, MySQL capability, email capability, region `fr-roub1`, and an `after_deploy` post-deployment job. The preset provides the named deployment command; inspect the actual build and job output before assuming which maintenance actions ran.

A generic local `wasmer.toml` may exist from earlier CLI experiments. It runs PHP's built-in server and maps the checkout into `/app`. It is ignored and is not the production descriptor. Do not replace the Laravel preset with that local runner or package an entire private working directory: deploy the reviewed Git commit without `.env`, local databases, uploads, dependencies, or analysis artifacts.

## Environment and secrets

Set these through Wasmer's private environment configuration:

- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://dejavote.wasmer.app`, and `APP_NAME=DEJAVOTE`.
- A stable, private `APP_KEY`. Preserve it across releases and backup restoration.
- The managed database connection and credentials. The descriptor's MySQL declaration does not replace runtime connection settings.
- SMTP sender and connection settings for registration OTPs and temporary passwords. The email capability alone does not verify successful application SMTP delivery.
- Public Firebase web configuration and Firebase-authorized domains when sign-in is enabled.
- Unique `ADMIN_*` bootstrap credentials only when provisioning is needed, plus a separate `ADMIN_KILLCODE` if that authorization method is used.

Do not print secret values in build logs or documentation. Browser Firebase configuration is public configuration; private admin SDK credentials must remain server-side.

Set `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, and `SESSION_SAME_SITE=lax` for the production HTTPS deployment. The example environment keeps secure cookies disabled for local HTTP development.

Use the [credential recovery runbook](credential-recovery.md) for suspected exposure. After CLI secret imports, run the metadata-only [secret visibility helper](../deploy/wasmer_secret_visibility.py): the installed legacy import command was observed resetting Sensitive flags. Changing visibility does not revoke an exposed credential.

**Configuration caching caveat:** `RequireAdminKillCode` and `Admin/ElectionController` read `ADMIN_KILLCODE` with `env()` directly. Seeders also read admin values this way. Once configuration is cached, Laravel does not load the application's `.env` file for those calls. Use process-level variables and verify behavior, or move the value into a proper configuration file before enabling config caching. Do not blindly add `php artisan optimize` or `config:cache` to this release.

## Release procedure

1. Review `git status` and the exact diff. Include only project source, reviewed documentation, and deployment configuration. Keep `.env`, database files, uploaded enrollment records, generated caches, and local runner files out of the commit.
2. Run `composer test` using the supported local PHP runtime and `npm run build`. Resolve relevant failures before release.
3. For an operational installation, create and verify a recoverable database/upload backup before deployment. Schedule the release outside voting hours and preserve existing secrets and the encryption key.
4. Commit and push the reviewed change to GitHub `main`. Confirm the remote commit SHA.
5. The connected Wasmer app watches `main`. Inspect the new build and commit association. If no connected build starts, use Wasmer's public-repository deploy flow for this same app and branch.
6. Wait for the build, rollout, and post-deployment job to finish. Record the build ID, source SHA, and active app version. Do not treat an accepted build request as a successful deployment.
7. Verify the public pages and health endpoint below. Use only synthetic users and elections for any state-changing smoke test.

For a new generic PHP host, install production Composer dependencies, build assets, point the web root at `public/`, provision the database/environment, run `php artisan migrate --force`, and ensure `storage/` and `bootstrap/cache/` are writable. Never run `migrate:fresh`, reset data, or reseed an existing election installation as a deployment shortcut.

## Availability and browser verification

### Current remote-builder issue and package fallback

The connected build failed on December 19, 2026 before application installation: its generated command selects `ubi:adwinying/php@8.3.29`, while the installed mise release removed the `ubi` backend. This is an upstream build-image problem. Repeating the same connected build does not resolve it.

The manual release fallback uses the same pinned `phpix/phpix-83-64bit@0.3.2` runtime as the working app. Export the reviewed Git revision into an isolated staging directory, add dependencies matching `composer.lock` and the verified Vite build, and package that directory with [deploy/wasmer.toml](../deploy/wasmer.toml). Its `/app` mount points to a dedicated `app/` staging folder. Never build it against the private checkout root. Keep the Wasmer database, app key, and runtime settings in the app environment.

Build and upload the reviewed package with `wasmer package build` and `wasmer package push`; put its returned immutable digest in a staging copy of `app.yaml`, preserving the existing app identity and capabilities, then use `wasmer deploy --path <staging-app.yaml> --non-interactive`. Verify the active digest and public pages afterward. This bypasses the broken remote installer and does not repair automatic GitHub builds.

The previous working package contained an environment file. Its settings must be moved to managed runtime secrets and omitted from new packages. Historical artifacts can retain those values: rotate any affected credentials through their owning providers, and do not reuse an old artifact as a clean rollback without reviewing it.

| Check | Expected behavior |
| --- | --- |
| `GET /up` | Laravel health response with HTTP 200. |
| `GET /` | Public portal for guests, or redirect to elections when signed in. |
| `GET /about` | Product purpose, lead developer, organizing committee, and JPCS partnership. |
| `GET /login` | Institutional sign-in/password interface without runtime errors. |
| Guest `GET /elections` | Redirect to login. |
| Guest administrator/result routes | Authentication required; administrator authorization applies after login. |
| Direct `/api/*` | HTTP 404. |
| Static assets | Expected CSS, JavaScript, logos, and portraits load. |

Use a real browser at desktop and mobile widths. Check page overflow, navigation, console exceptions, failed same-origin asset requests, and links. Testing Google or SMTP requires an authorized test account and an actual mailbox; a portal screenshot does not verify them.

## Data persistence and backups

- Back up the managed MySQL database, uploaded source lists, candidate images, and any other required files. Retain backups privately with access restrictions and a defined retention period.
- `app.yaml` does not declare a persistent file volume. Verify the provider's actual runtime storage and mount configuration before relying on files surviving a new release or restart. Configure durable storage deliberately if needed.
- Enrollment uploads use a private local disk. Public image paths and a possible `public/storage` link must be verified separately from the database.
- Keep source documents and voter-detail exports out of GitHub, portfolio assets, and support tickets. Redact student identifiers in screenshots.
- Test restoration into a separate environment. Source code redeployment does not restore missing database rows or files.

## Maintenance and rollback

`otp:cleanup` exists and removes old OTP records and expired unverified codes. The repository does not currently schedule it in `routes/console.php`. If an operator wants automated cleanup, define an approved schedule and retention policy first. The election cache clearing command is in `app/Console/Commands/ClearElectionCache.php`; review its signature before use.

For a bad code release, select a known-good Wasmer version through the app's deployment controls and verify the public pages again. Code rollback does not reverse schema migrations or restore deleted data. Restore data only from a tested backup with an explicit recovery plan. Do not change the encryption key during rollback.
