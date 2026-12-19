# Review and verification

[Back to README](../README.md) · [Architecture](architecture.md) · [Deployment](deployment.md)

## Scope

This documentation release was prepared from the current Laravel source, route definitions, validation requests, migrations, seeders, test suite, asset manifests, and connected Wasmer configuration on December 19, 2026. The review covered the implemented purpose, student/admin journeys, import formats, reporting definitions, deployment routing, and obvious identity, vote-handling, and secret-management boundaries.

It is a bounded source review, not an independent penetration test or election certification. The managed Codex Security scan failed to initialize because the local scan-output directory failed its Windows access-control check. No completed managed security-scan report is claimed.

## Automated checks

The release runs the existing PHPUnit suite with PHP 8.3 and builds production assets with Vite. Tests use `:memory:` SQLite. Legacy scaffold expectations were updated to match the owning code:

- Successful voter login redirects to elections.
- The homepage test creates its schema before querying active elections.
- Profile name updates preserve the immutable email and verification timestamp.
- Self-service account deletion remains unavailable.
- Ballot submission follows review with typed `CONFIRM` text.

No application authentication, voting rules, or database schema was changed by these test corrections. The source still generates a review-page code; the final cast contract uses confirmation text.

The portfolio is built and its existing tests run before Vercel publication. Public deployment verification checks the portal, About page, login page, health endpoint, and rendered portfolio case study. Final observed pass counts and deployment identifiers are reported in the release handover rather than treated as permanent guarantees in this guide.

## Before another real election

| Area | Current evidence and required follow-up |
| --- | --- |
| Server-side Google identity verification | `GoogleAuthController::callback` consumes browser-supplied identity fields and logs in or links an account without validating a signed Firebase ID token on the server. Implement established server-side token validation, derive identity from verified claims, review account linking/session regeneration, and add negative authentication tests. Domain-format validation alone does not establish account ownership. |
| Eligibility enforcement | Uploaded lists support lookup and reporting, but account enrollment membership is not consistently enforced at every registration/sign-in/ballot boundary. Define the authoritative electorate and enforce it server-side. Representative filtering currently depends on position-title matching and college fields. |
| Duplicate votes and concurrency | The controller checks existing vote records before the write transaction. The votes migration has supporting indexes rather than a unique per-election participation constraint. Add a race-safe participation record or equivalent transactional design, then test simultaneous submissions, repeated candidate IDs, abstention combinations, and election transitions. |
| Ballot privacy | Votes reference users; cast audit details can contain candidate choices; a voter-detail export exists. Decide whether identity-linked voting is acceptable. Restrict report access/retention and redesign storage and audit details if ballot secrecy is required. An anonymized PDF does not change source-data privacy. |
| Reporting denominator | The latest college XLSX/email lists supply the turnout denominator and are shared across elections. Preserve an election-specific eligibility snapshot if reproducible historical turnout is required. Test PDF-only imports and missing/duplicate emails. |
| Enrollment privacy | The guest enrollment-lookup response includes name/college information. Review whether those fields should be disclosed before account verification, and validate rate-limiting and privacy requirements. |
| Production bootstrap and config | Seeders retain unsafe fallback admin values. Set unique private credentials before any intentional seed. Move runtime kill-code access into configuration before relying on config caching. |
| Historical deployment package | The preceding working package included an environment file. New releases must exclude it and use managed runtime secrets. Credentials present in historical artifacts require rotation; cleaning the next package does not revoke an older value. |
| Operational readiness | Verify durable uploads, SMTP delivery, institutional sign-in, backups/restoration, access logs, retention, and schema behavior on the actual production database. |

These are follow-up requirements identified from source. No live accounts were impersonated, real ballots cast, destructive operations performed, or credentials used to validate them during this documentation work.

## Claims and practical limits

- The 15,000-student figure is reported campus reach, not measured turnout or concurrency.
- Supporting MySQL or PostgreSQL in Laravel configuration does not prove every raw report query works on every driver. The automated test database is SQLite; the current hosting descriptor declares MySQL.
- A successful PHP/asset build establishes buildability. It does not verify Google identity ownership, SMTP delivery, duplicate-vote race safety, storage durability, or compliance with election procedures.
- Screenshots show a previous interface state and are not evidence that an election is currently active.
- The public Wasmer portal and portfolio are demonstrations of the existing project. Operational election use requires the remediation and independent review above.
