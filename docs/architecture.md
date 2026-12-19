# Architecture and product workflow

[Back to README](../README.md) · [Development](development.md) · [Deployment](deployment.md) · [Verification](verification.md)

## Product boundary

DEJAVOTE is a server-rendered campus election application for CSPC Student Affairs and Services. Students use voter pages; election organizers use administrator pages. Laravel controllers and Form Requests own the server-side workflow. There is no separate public REST API: `routes/web.php` explicitly returns 404 for direct `/api/*` requests. Some web routes return JSON for enrollment lookup and browser sign-in.

## Request and data flow

~~~mermaid
flowchart LR
    Student[Student browser] --> Web[Laravel web routes and sessions]
    Admin[Election administrator] --> Web
    Web --> Auth[Account access and enrollment lookup]
    Web --> Ballot[Selection, review, typed confirmation]
    Web --> Reports[Admin turnout and exports]
    Auth --> DB[(Relational database)]
    Ballot --> DB
    Reports --> DB
    Web --> Cache[Laravel cache]
    Lists[PDF or XLSX enrollment lists] --> Import[Private upload and parsing]
    Import --> DB
    Auth --> Mail[SMTP account and OTP messages]
~~~

Firebase runs Google sign-in in the browser and posts identity fields to Laravel. That integration is implemented, but the current callback does not establish a trusted server-side token verification boundary. See the [review findings](verification.md#before-another-real-election).

## Student journey

1. Visit the portal or login page. The home page displays an active election when one is found; authenticated visitors are redirected to elections.
2. Sign in with a password, or use the CSPC Google sign-in interface. Email registration accepts `@my.cspc.edu.ph` and `@cspc.edu.ph` addresses and requires a valid email OTP. Registration emails a temporary password and redirects to login.
3. View elections and previous participation. The application can display a signed-in voter's saved selections in their election history.
4. Open a ballot. Previously recorded participation is checked. Positions whose titles contain `REPRESENTATIVE` are filtered using the student's college and the configured position college. This is a title-based rule, not a general policy engine for every office.
5. Select candidates or abstain. Each position has a `max_selections` value, defaulting to one.
6. Review the selection summary. Selections are held in the session for that election. A generated confirmation code is retained in the implementation, but the final request contract uses typed `CONFIRM` text.
7. Submit the confirmation. The controller rechecks previous participation, writes vote rows and an audit record inside a database transaction, clears relevant caches, and redirects to completion.

The workflow implements duplicate-submission checks. It has not been established as safe against simultaneous requests; a transaction alone does not serialize the prior participation check.

## Administrator journey

1. Configure colleges and user accounts. Upload student lists per college.
2. Create a draft election, then positions, party lists, platforms, and candidates.
3. Configure selection limits, representative colleges, dates, and candidate images.
4. Publish or explicitly open voting. The model exposes draft, scheduled, live, and closed states. Its lifecycle accessor derives status from stored state, dates, and the active flag; no scheduled task is defined in `routes/console.php` to open elections automatically. Verify the actual voting state before launch.
5. Close or extend the election as needed. Unlocking and destructive actions require an administrator password or configured kill code.
6. Review administrator-only results and turnout; export PDF results, CSV results, or a separate voter-details CSV.

Publishing, opening, closing, unlocking, and extending are explicit controller actions. Draft editing rules and lifecycle behavior should be rehearsed with synthetic data before an operational election.

## Main records

| Record | Responsibility and relationships |
| --- | --- |
| `User` and `College` | Account role, institutional email, student identifier, and college association. Profile updates allow name changes while keeping email immutable; self-service account deletion is disabled. |
| `UserList` | Uploaded enrollment document associated with a college and a private file path. |
| `StudentNumber` | Student identifiers extracted from PDFs. |
| `StudentListEntry` | Names and emails imported from XLSX documents. Enrollment lookup and the current turnout denominator use these records. |
| `EnrollmentOtp` | Hashed email code, attempts, expiry, and verification timestamp. Codes expire after five minutes and the controllers limit failed attempts. |
| `Election` | Election title, dates, stored state, active flag, and publication/closure timestamps. |
| `Position` | Belongs to an election; may reference a college and a maximum selection count. |
| `Candidate`, `PartyList`, `Platform` | Ballot options, affiliations, and platform material. Candidates belong to positions. |
| `Vote` | References a user, election, position, and optional candidate; represents abstention explicitly. Multiple-selection offices can create multiple rows per participant. |
| `AuditLog` | Records supported actions with user/election references, time, IP address, and details. Cast details can include candidate selections. |

Lists belong to colleges, not directly to an election. Current code does not provide a versioned per-election electorate snapshot. PDF ID imports and XLSX email imports populate different tables and are not interchangeable in all consumers.

## Turnout and result semantics

- Actual election participants are counted with distinct `user_id` values in vote records for the selected election. Counting raw vote rows would overstate turnout for multi-position ballots.
- The current eligibility denominator counts distinct emails in `StudentListEntry` from the latest `UserList` for each college. This is shared enrollment data. Uploading a replacement list can change the denominator used by reports for existing elections.
- PDF-only imports populate `StudentNumber`, so they do not supply the XLSX/email denominator. A zero denominator does not necessarily mean no student list was uploaded.
- Candidate totals and abstentions are aggregated separately. Reports also include college breakdowns.
- Some exports accept a custom total. Treat any override as an operator-supplied reporting input and retain its context when sharing the report.
- Result pages cache aggregate data. Relevant election and voter caches are cleared after casting; caching is an application optimization, not a vote-integrity control.

## Source map

| Concern | Owning source |
| --- | --- |
| Routes and access middleware | `routes/web.php`, `routes/auth.php`, `bootstrap/app.php` |
| Ballot review and submission | `app/Http/Controllers/VotingController.php`, `app/Http/Requests/ConfirmVoteRequest.php`, `CastVoteRequest.php` |
| Lifecycle | `app/Models/Election.php`, `app/Http/Controllers/Admin/ElectionController.php` |
| Enrollment and email OTP | `EnrollmentLookupController.php`, `EnrollmentOtpController.php`, `Auth/RegisteredUserController.php` |
| Browser Google flow | `public/js/google-auth.js`, `Auth/GoogleAuthController.php`, `config/firebase.php` |
| Imports | `Admin/UserListController.php`, `app/Services/PdfStudentIdExtractor.php`, `XlsxStudentListImporter.php` |
| Results and turnout | `app/Http/Controllers/ResultController.php`, `DashboardController.php` |
| Caches | `app/Services/ElectionCacheService.php`, `VotingOptimizationService.php` |
| Schema | `database/migrations/` |
| Identity and credits | `resources/views/about.blade.php`, `components/cspc-branding.blade.php` |

Controller filenames without a full directory in this table are relative to `app/Http/Controllers/`.
