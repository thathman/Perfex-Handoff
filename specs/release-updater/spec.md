# Feature Spec — Hardened Updater and Release

## Direction
Follow the hardened updater architecture established in Magic Login.

## Release source
- semantic versions;
- GitHub Releases for public production artifacts;
- `handoff.zip` (final name may follow repository convention);
- SHA-256 checksum asset;
- release metadata compatible with `release_handler.php`/native Perfex update integration where applicable.

## Validation
Before install/update:
1. release version > installed version;
2. requested version matches module metadata inside archive;
3. checksum matches downloaded bytes;
4. archive contains expected single module root;
5. no absolute paths, `..`, symlink/path traversal, or unexpected executable locations;
6. required migration chain exists;
7. preflight disk/write/runtime requirements pass.

## Install
- create backup;
- extract to staging/temp;
- validate staged module;
- atomic/safe replace where feasible;
- run migrations;
- post-update health check;
- keep recoverable backup/rollback instructions.

## Published history
Never force/retarget an existing published tag/release. If version exists, increment version.

## Development flow
Forgejo/Dell is dev source of truth and local CI/staging. GitHub is release/public mirror. Do not use GitHub Actions.
