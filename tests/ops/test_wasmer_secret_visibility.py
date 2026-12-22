"""Offline checks for the operational helper; no Wasmer login or network needed."""

import importlib.util
import json
from pathlib import Path
import unittest


SPEC = importlib.util.spec_from_file_location(
    "wasmer_secret_visibility",
    Path(__file__).resolve().parents[2] / "deploy" / "wasmer_secret_visibility.py",
)
visibility = importlib.util.module_from_spec(SPEC)
SPEC.loader.exec_module(visibility)
APP_ID = "da_test"


def page(names, sensitive=True, next_cursor=None, app_id=APP_ID):
    return {"node": {"id": app_id, "envVars": {
        "edges": [{"node": {"id": "ev_" + name, "name": name, "sensitive": sensitive}} for name in names],
        "pageInfo": {"hasNextPage": next_cursor is not None, "endCursor": next_cursor},
    }}}


class FakeClient:
    def __init__(self, *responses):
        self.responses = iter(responses)
        self.calls = []

    def request(self, document, variables):
        self.calls.append((document, variables))
        return next(self.responses)


class SecretVisibilityTest(unittest.TestCase):
    def test_audit_is_read_only_and_detects_exposed_variable(self):
        client = FakeClient(page(visibility.REQUIRED_NAMES, sensitive=False))
        result = visibility.audit(client, APP_ID)
        self.assertFalse(result["allCriticalVariablesSensitive"])
        self.assertEqual(len(client.calls), 1)
        self.assertNotIn(" value", client.calls[0][0])
        self.assertNotIn("value", json.dumps(result))

    def test_protect_changes_flags_without_sending_values_and_rechecks(self):
        client = FakeClient(
            page(visibility.REQUIRED_NAMES, sensitive=False),
            {"updateEnvVars": {"success": True}},
            page(visibility.REQUIRED_NAMES),
        )
        result = visibility.audit(client, APP_ID, apply=True)
        self.assertTrue(result["allCriticalVariablesSensitive"])
        mutation, payload = client.calls[1]
        self.assertEqual(mutation, visibility.PROTECT_MUTATION)
        self.assertEqual(payload["input"]["appId"], APP_ID)
        self.assertTrue(all(set(item) == {"id", "sensitive"} and item["sensitive"] is True for item in payload["input"]["envVars"]))
        self.assertEqual(len(client.calls), 3)

    def test_missing_credentials_block_mutation_instead_of_claiming_success(self):
        client = FakeClient(page(["APP_KEY"], sensitive=False))
        result = visibility.audit(client, APP_ID, apply=True)
        self.assertFalse(result["allCriticalVariablesSensitive"])
        self.assertIn("DB_PASSWORD", result["missingRequired"])
        self.assertEqual(len(client.calls), 1)

    def test_pagination_includes_exposed_variable_on_later_page(self):
        client = FakeClient(
            page(visibility.REQUIRED_NAMES, next_cursor="page-2"),
            page(["RESEND_KEY"], sensitive=False),
        )
        result = visibility.audit(client, APP_ID)
        self.assertFalse(result["allCriticalVariablesSensitive"])
        self.assertEqual(client.calls[1][1]["after"], "page-2")

    def test_wrong_app_identity_blocks_mutation(self):
        client = FakeClient(page(visibility.REQUIRED_NAMES, sensitive=False, app_id="da_other"))
        with self.assertRaises(visibility.OperationError):
            visibility.audit(client, APP_ID, apply=True)
        self.assertEqual(len(client.calls), 1)

    def test_repeated_pagination_cursor_is_rejected(self):
        client = FakeClient(page(["APP_KEY"], next_cursor="same"), page(["DB_PASSWORD"], next_cursor="same"))
        with self.assertRaises(visibility.OperationError):
            visibility.audit(client, APP_ID)

    def test_unconfirmed_update_is_not_reported_as_success(self):
        client = FakeClient(page(visibility.REQUIRED_NAMES, sensitive=False), {"updateEnvVars": {"success": False}})
        with self.assertRaises(visibility.OperationError):
            visibility.audit(client, APP_ID, apply=True)

    def test_failed_post_update_audit_remains_a_failure(self):
        client = FakeClient(
            page(visibility.REQUIRED_NAMES, sensitive=False),
            {"updateEnvVars": {"success": True}},
            page(visibility.REQUIRED_NAMES, sensitive=False),
        )
        self.assertFalse(visibility.audit(client, APP_ID, apply=True)["allCriticalVariablesSensitive"])


if __name__ == "__main__":
    unittest.main()
