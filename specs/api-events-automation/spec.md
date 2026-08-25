# Feature Spec — API, Events, Automation, and Jobs

## Purpose
Make Handoff a platform capability usable by other modules/external systems without direct DB access.

## API
REST v1 wraps Handoff domain services. Authentication/scopes follow shared Perfex API architecture. State-changing action endpoints use idempotency keys.

## Events
Handoff emits versioned lifecycle events through an outbox abstraction. Shared integration runtime owns webhook delivery/signatures/retries/dead-letter/replay.

## Automation triggers
- created;
- ready;
- revision published;
- sent/viewed;
- change requested/resolved;
- accepted/completed;
- expired/revoked;
- certificate issued.

## Automation actions
- create from Project/template;
- add/update safe section/deliverable;
- set participant;
- request internal review;
- publish/send/remind/revoke;
- mark change request resolved;
- complete after acceptance;
- fetch certificate.

Client acceptance itself requires participant authority and cannot be replaced by an untrusted generic automation token.

## Cron/jobs
- reminders;
- invitation expiry;
- optional stale-state alerts;
- outbox dispatch fallback.
Idempotent and lock-safe.

## Observability
- correlation IDs;
- event/delivery IDs;
- audit link;
- job/integration failure visibility;
- retry counters in shared runtime;
- no secrets.
