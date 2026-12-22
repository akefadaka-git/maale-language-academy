import json
import pathlib
import unittest

ROOT = pathlib.Path(__file__).resolve().parents[1]


class ContractIntegrityTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.openapi = json.loads((ROOT / "packages/contracts/openapi.json").read_text())
        cls.curriculum = json.loads(
            (ROOT / "packages/contracts/curriculum-package.schema.json").read_text()
        )

    def test_openapi_is_versioned_and_has_required_paths(self):
        self.assertEqual(self.openapi["openapi"], "3.1.0")
        paths = self.openapi["paths"]
        self.assertIn("/health", paths)
        self.assertIn("/curriculum/manifest", paths)
        self.assertIn("/sync/operations", paths)
        self.assertIn("/certificates/{verificationId}", paths)

    def test_sync_contract_requires_idempotency_identity(self):
        operation = self.openapi["components"]["schemas"]["SyncOperation"]
        self.assertIn("operationId", operation["required"])
        self.assertEqual(operation["properties"]["operationId"]["format"], "uuid")

    def test_curriculum_schema_preserves_six_level_baseline(self):
        levels = self.curriculum["properties"]["levels"]
        self.assertEqual(levels["minItems"], 6)
        self.assertEqual(levels["maxItems"], 6)

    def test_maale_metadata_does_not_assume_unverified_locale(self):
        language = self.curriculum["$defs"]["languageMetadata"]
        props = language["properties"]
        self.assertIn("maale", props["languageId"]["enum"])
        self.assertEqual(props["bcp47Tag"]["type"], ["string", "null"])
        self.assertEqual(props["metadataStatus"]["enum"], ["unverified", "verified"])

    def test_content_workflow_has_no_implicit_publication(self):
        status = self.curriculum["properties"]["status"]["enum"]
        self.assertLess(status.index("approved"), status.index("published"))
        self.assertIn("in_review", status)


if __name__ == "__main__":
    unittest.main()
