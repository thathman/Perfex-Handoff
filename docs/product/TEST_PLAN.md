# Perfex Handoff — Test Plan

## Test execution policy

All automated and staging tests run locally/on Dell. Do not create GitHub Actions. Forgejo/Dell is the development/test source of truth; GitHub is the public/release mirror.

## 1. Unit tests

### State machine
- every valid transition;
- every invalid transition;
- accepted/completed immutability rules;
- revoke/expire/cancel/archive.

### Merge fields
- provider resolution;
- context missing;
- output escaping;
- safe HTML;
- unknown tag behavior;
- section output allowlist;
- explicit test that Vault/OpenBao secret values cannot register/render.

### Revision
- deterministic serialization;
- SHA-256 hash;
- template/merge snapshot;
- no mutation after publish.

### Acceptance
- participant authority;
- current revision;
- acceptance text hash;
- idempotency;
- duplicate submission.

### Certificate
- deterministic payload;
- hash;
- no secret fields;
- accepted revision matches.

## 2. Migration/install tests

- clean activation;
- deactivation/reactivation;
- uninstall policy;
- migration 001 baseline;
- contiguous migrations;
- no-op migration convention;
- upgrade from each supported release;
- rollback backup restore rehearsal;
- legacy prototype routes/columns not used;
- data retained across normal upgrade.

## 3. Integration tests

Perfex:
- customer/contact relationship;
- project constraint;
- contract constraint;
- attachment auth;
- email template registration;
- notifications;
- custom fields;
- cron.

Optional modules:
- provider absent;
- provider present;
- provider permission denied;
- provider timeout/failure;
- provider record deleted;
- no hard dependency.

## 4. API tests

- authentication;
- every scope;
- contextual authorization;
- pagination/filtering;
- validation;
- 404 anti-enumeration;
- idempotency;
- concurrency/lock version;
- error contract;
- rate limiting;
- no secret/raw path leakage;
- event correlation IDs.

## 5. Event/webhook tests

Against shared integration runtime:
- outbox event created with domain transaction;
- dispatcher success;
- retry/backoff;
- duplicate delivery;
- dead-letter;
- replay;
- HMAC/signature verification;
- event version;
- consumer idempotency.

## 6. Admin UI

- project-first creation;
- builder empty states;
- reorder sections/deliverables;
- template application;
- participant picker constrained to customer;
- contract picker constrained to customer/project;
- validation summary;
- preview as client;
- filters/search;
- archive;
- permission-hidden actions;
- responsive tablet behavior.

## 7. Client portal

- correct customer;
- project permission;
- invited reviewer;
- invited accepter;
- non-participant behavior;
- first view;
- scoped change request;
- stale revision;
- accepted read-only view;
- certificate access;
- mobile phone viewport;
- keyboard/signature accessibility fallback.

## 8. Security tests

- CSRF;
- stored/reflected XSS;
- malicious merge value;
- URL scheme injection;
- IDOR across customers/projects;
- SQL injection inputs;
- oversized comments;
- attachment MIME spoof;
- token brute-force/rate limit;
- expired/revoked token;
- replay;
- signature payload abuse;
- audit tampering attempts;
- secret redaction;
- HTML/ZIP renderer absence regression test.

## 9. Cron/jobs

- reminder once per schedule;
- no duplicate reminder under concurrent cron;
- expiry transition;
- revoked/accepted invitations skipped;
- job failure visibility;
- timezone handling;
- retry after transient mail failure without duplicate domain state.

## 10. Updater/release

- semantic version comparison;
- release metadata;
- checksum match/mismatch;
- wrong archive root;
- wrong module version;
- zip-slip/path traversal archive rejection;
- backup created;
- extraction failure rollback;
- migration failure recovery;
- install artifact excludes development secrets/temp files;
- no published tag rewrite workflow;
- no GitHub Actions files.

## 11. End-to-end scenarios

### E2E-01 Happy path
Project -> create Handoff -> template -> deliverables -> accepter -> ready -> publish/send -> client view -> accept -> certificate -> project/contract show accepted -> complete project.

### E2E-02 Revision path
Send revision 1 -> client requests change on deliverable -> staff resolves -> revision 2 -> resend -> accept v2 -> v1 remains immutable/history.

### E2E-03 Token security
Send -> use fallback link -> revoke -> old link denied -> resend new link -> accept -> replay returns read-only/idempotent result.

### E2E-04 Magic Login
Provider enabled -> email deep link -> contact authenticated -> Handoff authorization still enforced.

### E2E-05 Vault
Add safe Vault reference -> client sees label/action only when authorized -> no secret appears in snapshot/API/audit/certificate.

### E2E-06 Provider outage
Optional integration fails -> Handoff review remains available -> integration failure logged/event emitted -> no domain corruption.

## Exit gate

No critical/high security failures, no launch blockers from MVP, all E2E scenarios pass locally on the target Perfex staging environment.
