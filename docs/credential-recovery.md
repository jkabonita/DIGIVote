# Wasmer credential recovery

[Deployment and operations](deployment.md) · [Back to README](../README.md)

This runbook covers DEJAVOTE's Wasmer application, `abonitajancee/dejavote` (`da_RxJIdtAU5B5l`). Credential rotation changes private runtime configuration. A Git commit contains only tooling, templates, and instructions; it cannot replace credentials at their owning providers.

## Recover access and replace credentials

1. Record the active application ID, package digest, version, and deployment history. Preserve relevant logs privately. Verify the source of unfamiliar releases before selecting a rollback package.
2. Run `wasmer login` and authorize the CLI through Wasmer. Replace revoked tokens in other deployment tools as needed. Keep tokens out of command arguments, Git, screenshots, and chat.
3. Obtain the current Wasmer-managed database password through the provider's private controls and verify a read-only database connection. A password changed by Wasmer must also reach the app and private local configuration. Reset external database passwords at their owning provider.
4. Reset the SMTP mailbox password at its mail provider, then update `MAIL_PASSWORD`. Changing only Wasmer's copy leaves the former provider credential usable. Independently review provider-managed mail/API tokens if their capability is used; marking a token Sensitive does not replace it.
5. Replace `APP_KEY` and `ADMIN_KILLCODE` with independently generated secure random values. Review encrypted model fields and explicit encryption use before changing the application key. Expect existing sessions to be signed out. Do not retain a compromised key in `APP_PREVIOUS_KEYS`; migrate any affected encrypted data deliberately.
6. Keep `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, and `SESSION_SAME_SITE=lax` in the production environment.
7. Apply replacements through private provider settings or a file protected by operating-system access controls. The legacy CLI supports `wasmer app secret import --app abonitajancee/dejavote --from-file <private-file> --update-existing --non-interactive`. Omit `--redeploy` until visibility is checked in the next section. Do not upload the whole local `.env` as a deployment artifact.
8. Restore Sensitive flags, then deploy the reviewed existing package through the [release procedure](deployment.md#release-procedure). Inspect the final active version and digest; a CLI success message alone does not prove a completed rollout. Never package the private checkout as a shortcut.
9. Verify database access, login/session behavior, public pages, and cookie flags after deployment. Test email only with an authorized mailbox and explicit permission to send. Compare deployment history and provider activity logs; a healthy site does not establish that no data was accessed.

Keep recovery copies outside the checkout, with restricted access and encryption at rest. The repository ignores `.env` variants, `*.dpapi`, and a local `.wasmer-recovery/` directory, but those exclusions do not secure files or remove secrets already present in old artifacts. Do not commit replacement files, provider responses containing passwords, private recovery records, or historical environment files.

## Check Sensitive flags through the CLI

The installed legacy Wasmer secret-import command was observed resetting Sensitive flags for imported entries. The helper below reads only names, identifiers, timestamps, and visibility metadata. With `--apply`, it changes only the Sensitive flag and verifies the result; it never queries secret values or replaces them.

Requirements: Python 3.11+ for this optional operations helper, and an existing `wasmer login` session. It uses the Python standard library and requires no packages. DEJAVOTE itself remains a PHP/Laravel application.

~~~powershell
python deploy/wasmer_secret_visibility.py --app-id da_RxJIdtAU5B5l
python deploy/wasmer_secret_visibility.py --app-id da_RxJIdtAU5B5l --apply
~~~

The first command is read-only. The second marks recognized credential variables Sensitive when necessary. Both require `APP_KEY`, `ADMIN_KILLCODE`, and `DB_PASSWORD` to exist before reporting success; `--apply` makes no changes when a required variable is missing. Extend the inventory with repeated `--name CUSTOM_SECRET` or `--require CUSTOM_SECRET` options. Unknown names are otherwise outside this helper's coverage.

Authentication uses `WASMER_TOKEN` when set, otherwise the matching registry token in `~/.wasmer/wasmer.toml`. `WASMER_DIR` or `--wasmer-dir` selects a different local configuration directory. Requests go only to `https://registry.wasmer.io/graphql`, and authenticated redirects are rejected. Raw provider errors and credentials are omitted from output.

Exit codes are `0` for a passing metadata check, `1` for missing or unprotected variables, and `2` for authentication, network, or response errors. A passing check verifies metadata, not password strength, successful rotation, or provider account activity. The helper does not redeploy or send messages.

Run its offline checks without logging in:

~~~powershell
python -m unittest discover -s tests/ops -p 'test_*.py' -v
~~~
