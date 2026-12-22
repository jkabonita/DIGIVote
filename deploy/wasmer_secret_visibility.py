"""Audit or protect Wasmer environment metadata without reading secret values."""

import argparse
import json
import os
from pathlib import Path
import sys
import tomllib
import urllib.error
import urllib.request


ENDPOINT = "https://registry.wasmer.io/graphql"
SECRET_NAMES = frozenset({
    "APP_KEY",
    "APP_PREVIOUS_KEYS",
    "ADMIN_KILLCODE",
    "DB_PASSWORD",
    "DB_URL",
    "MAIL_PASSWORD",
    "MAIL_USERNAME",
    "MAIL_URL",
    "SENDMAIL_API_TOKEN",
    "REDIS_PASSWORD",
    "REDIS_URL",
    "AWS_ACCESS_KEY_ID",
    "AWS_SECRET_ACCESS_KEY",
    "POSTMARK_TOKEN",
    "RESEND_KEY",
    "SLACK_BOT_USER_OAUTH_TOKEN",
    "LOG_SLACK_WEBHOOK_URL",
})
REQUIRED_NAMES = frozenset({"APP_KEY", "ADMIN_KILLCODE", "DB_PASSWORD"})
VARIABLES_QUERY = """query($id: ID!, $after: String) {
  node(id: $id) { ... on DeployApp {
    id envVars(first: 100, after: $after) {
      edges { node { id name sensitive updatedAt } }
      pageInfo { hasNextPage endCursor }
    }
  } }
}"""
PROTECT_MUTATION = """mutation($input: UpdateEnvVarsInput!) {
  updateEnvVars(input: $input) { success }
}"""


class OperationError(Exception):
    """An operational error whose message is safe to print."""


class RejectRedirects(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, request, fp, code, message, headers, new_url):
        raise OperationError("Wasmer redirected the request; authentication was not forwarded.")


def load_token(wasmer_dir):
    token = os.environ.get("WASMER_TOKEN")
    if token:
        return token
    try:
        config = tomllib.loads((wasmer_dir / "wasmer.toml").read_text(encoding="utf-8"))
        for item in config.get("registry", {}).get("tokens", []):
            if item.get("registry", "").rstrip("/") == ENDPOINT and item.get("token"):
                return item["token"]
    except (OSError, ValueError, TypeError, AttributeError):
        raise OperationError("Cannot read Wasmer login configuration. Run wasmer login.") from None
    raise OperationError("No login for registry.wasmer.io. Run wasmer login.")


class WasmerClient:
    def __init__(self, token):
        self.token = token
        self.opener = urllib.request.build_opener(RejectRedirects())

    def request(self, document, variables):
        request = urllib.request.Request(
            ENDPOINT,
            data=json.dumps({"query": document, "variables": variables}).encode("utf-8"),
            headers={"Content-Type": "application/json", "Authorization": "Bearer " + self.token},
        )
        try:
            with self.opener.open(request, timeout=30) as response:
                result = json.load(response)
        except urllib.error.HTTPError as error:
            raise OperationError("Wasmer request failed with HTTP " + str(error.code) + ".") from None
        except (OSError, ValueError):
            raise OperationError("Wasmer request failed; raw provider output was withheld.") from None
        if not isinstance(result, dict) or result.get("errors") or not isinstance(result.get("data"), dict):
            raise OperationError("Wasmer rejected the request or returned an invalid response.")
        return result["data"]


def read_variables(client, app_id):
    variables = []
    cursor = None
    seen_cursors = set()
    while True:
        data = client.request(VARIABLES_QUERY, {"id": app_id, "after": cursor})
        app = data.get("node")
        if not isinstance(app, dict) or app.get("id") != app_id:
            raise OperationError("Wasmer did not return the requested application identity.")
        connection = app.get("envVars")
        if not isinstance(connection, dict) or not isinstance(connection.get("edges"), list):
            raise OperationError("Wasmer returned invalid variable metadata.")
        for edge in connection["edges"]:
            node = edge.get("node") if isinstance(edge, dict) else None
            if not isinstance(node, dict) or not all(isinstance(node.get(key), str) for key in ("id", "name")) or not isinstance(node.get("sensitive"), bool):
                raise OperationError("Wasmer returned an incomplete variable record.")
            variables.append(node)
        page = connection.get("pageInfo")
        if not isinstance(page, dict) or not isinstance(page.get("hasNextPage"), bool):
            raise OperationError("Wasmer returned invalid pagination metadata.")
        if not page["hasNextPage"]:
            return variables
        cursor = page.get("endCursor")
        if not isinstance(cursor, str) or not cursor or cursor in seen_cursors:
            raise OperationError("Wasmer returned an invalid pagination cursor.")
        seen_cursors.add(cursor)


def audit(client, app_id, apply=False, extra_names=(), extra_required=()):
    required = REQUIRED_NAMES | set(extra_required)
    names = SECRET_NAMES | set(extra_names) | required
    variables = read_variables(client, app_id)
    missing = sorted(required - {item["name"] for item in variables})
    unprotected = [item for item in variables if item["name"] in names and not item["sensitive"]]
    changed = []
    if apply and not missing and unprotected:
        updates = [{"id": item["id"], "sensitive": True} for item in unprotected]
        response = client.request(PROTECT_MUTATION, {"input": {"appId": app_id, "envVars": updates}})
        payload = response.get("updateEnvVars")
        if not isinstance(payload, dict) or payload.get("success") is not True:
            raise OperationError("Wasmer did not confirm the sensitivity update; run another audit.")
        changed = sorted(item["name"] for item in unprotected)
        variables = read_variables(client, app_id)
        missing = sorted(required - {item["name"] for item in variables})
    critical = sorted((item for item in variables if item["name"] in names), key=lambda item: item["name"])
    return {
        "appId": app_id,
        "mode": "protect" if apply else "audit",
        "variables": [{key: item.get(key) for key in ("name", "sensitive", "updatedAt")} for item in critical],
        "missingRequired": missing,
        "updatedNames": changed,
        "allCriticalVariablesSensitive": not missing and all(item["sensitive"] for item in critical),
    }


def main(argv=None):
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--app-id", required=True, help="Explicit Wasmer application ID (da_...).")
    parser.add_argument("--apply", action="store_true", help="Mark existing credential variables Sensitive; values are preserved.")
    parser.add_argument("--name", action="append", default=[], help="Additional sensitive variable name; repeat as needed.")
    parser.add_argument("--require", action="append", default=[], help="Additional variable required to pass the audit.")
    parser.add_argument("--wasmer-dir", type=Path, default=Path(os.environ.get("WASMER_DIR", str(Path.home() / ".wasmer"))))
    args = parser.parse_args(argv)
    if not args.app_id.startswith("da_"):
        parser.error("--app-id must identify a Wasmer app (da_...).")
    try:
        client = WasmerClient(load_token(args.wasmer_dir))
        result = audit(client, args.app_id, args.apply, args.name, args.require)
    except OperationError as error:
        print(json.dumps({"error": str(error)}), file=sys.stderr)
        return 2
    print(json.dumps(result, indent=2))
    return 0 if result["allCriticalVariablesSensitive"] else 1


if __name__ == "__main__":
    sys.exit(main())
