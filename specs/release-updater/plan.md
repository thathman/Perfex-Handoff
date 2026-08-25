# Plan — Hardened Updater and Release

1. Confirm common updater helper/release_handler contract from Magic Login.
2. Add module release metadata/version source.
3. Implement release check/download abstraction.
4. Implement SHA-256/archive/root/version validation.
5. Implement backup/staged extraction/replace.
6. Connect contiguous migration runner.
7. Implement rollback/recovery path.
8. Add local packaging/checksum scripts.
9. Run clean install + previous-version upgrade on Dell staging.
10. Promote Forgejo-tested commit/artifact to GitHub Release without rewriting tags.
