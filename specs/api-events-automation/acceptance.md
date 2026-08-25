# Acceptance — API, Events, Automation, and Jobs

- UI and API produce equivalent domain outcomes because both use same services.
- Scope never overrides underlying Handoff/customer/project permission.
- Duplicate idempotency key does not repeat send/accept side effects.
- Domain transaction persists event/outbox atomically.
- Webhook outage does not roll back accepted Handoff.
- Shared runtime can retry/dead-letter/replay and verify signatures.
- Reminder/expiry cron does not duplicate messages under concurrent execution.
- API/event/log payloads contain no secret/raw path.
