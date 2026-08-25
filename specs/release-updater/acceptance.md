# Acceptance — Hardened Updater and Release

- Tampered checksum is rejected before extraction.
- Wrong module/version archive is rejected.
- Zip-slip/path traversal archive is rejected.
- Backup exists before replacement.
- Migration failure has documented/tested recovery.
- Clean install and upgrade pass on Dell staging.
- Release ZIP checksum verifies independently.
- Repository contains no GitHub Actions CI workflow.
- Existing published tag/release is never rewritten or retargeted.
