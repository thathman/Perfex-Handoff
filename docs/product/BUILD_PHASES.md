# Perfex Handoff — Build Phases

## Phase 0 — Foundation and prototype removal

### Objective
Replace the disposable prototype architecture without preserving rejected behavior.

### Features
- Remove uploaded handoff file, ZIP extraction, arbitrary HTML rendering, iframe preview, template-token injection, and module-local signature upload assumptions.
- Establish module version/migration framework.
- Introduce domain services, repositories/models, policies, event publisher/outbox adapter, audit service, provider registry, language keys.
- Define local test commands and staging install/reset fixtures.
- Update module metadata and documentation wiring.

### Database
- Migration 001 creates the new domain schema.
- Prototype schema is not a compatibility contract. On development/staging, old test data may be reset. Any destructive cleanup is guarded and documented.

### APIs
- Internal interfaces only in this phase.

### UI
- Temporary routes may be disabled until Phase 1 rather than preserving unsafe prototype behavior.

### Tests
- install/uninstall/reinstall;
- migration contiguous numbering;
- no legacy upload/render routes;
- static security checks.

### Exit criteria
- Module activates on clean Perfex.
- New schema exists.
- Legacy HTML/ZIP behavior is unreachable.
- Base services and permissions compile/load.

## Phase 1 — Core Handoff domain and builder

### Objective
Create structured Handoffs with templates, sections, deliverables, resources, participants, and validation.

### Features
- handoff numbering;
- lifecycle state machine;
- project/customer/contract references;
- builder;
- full templates, section templates, acceptance clauses;
- native attachments;
- participant selection;
- merge-field resolver;
- preview;
- audit.

### Database
Core tables for Handoffs, sections, deliverables, resources, participants, templates, clauses, audit/outbox.

### APIs
Internal CRUD/query service contracts and validation DTOs.

### UI
- Handoff index;
- Handoff detail/builder;
- template management;
- settings.

### Integrations
- Perfex customer/contact/project/contract lookups;
- custom fields;
- attachment layer.

### Tests
- state transitions;
- cross-customer reference rejection;
- template copy-on-use;
- merge-field allowlist;
- attachment permissions;
- builder validation.

### Exit criteria
Staff can build and preview a complete structured Handoff with explicit participants.

## Phase 2 — Native Perfex integration

### Objective
Make Handoff feel like a built-in Project/Contract capability.

### Features
- Project admin tab/card/actions.
- Contract linked Handoff card.
- Customer/context entry point.
- Project activity events.
- Native Perfex email templates/merge fields.
- Staff notifications.
- settings/permissions refinement.

### Database
No major new model; add indexes/config where profiling requires.

### APIs
Context query methods such as project current Handoff/status.

### UI
Contextual Perfex hooks; no duplicate dashboards.

### Integrations
Projects, Contracts, Customers, Contacts, Staff, Email Templates, Notifications, Custom Fields.

### Tests
Hook rendering, authorization, context consistency, no cross-client leakage.

### Exit criteria
Normal staff workflow can be completed from a Project without visiting a disconnected module screen.

## Phase 3 — Client review, revisions, acceptance

### Objective
Deliver the full production workflow to the native client portal.

### Features
- immutable revision publishing;
- participant invitations;
- Magic Login adapter when available plus secure fallback links;
- view tracking;
- scoped change requests;
- resolve/revise/resend;
- signature/acknowledgement;
- acceptance certificate;
- accepted read-only history;
- project completion suggestion/action.

### Database
Revision, change request, acceptance, certificate records; participant invitation/token fields.

### APIs
Publish/send/view/change-request/accept/revoke actions with idempotency.

### UI
Native client Project Delivery experience; responsive acceptance flow.

### Tests
Revision immutability, stale revision checks, token expiry/revoke/replay, duplicate accept, certificate hash, client permissions, mobile viewport.

### Exit criteria
End-to-end project delivery/change/revision/acceptance works and preserves evidence.

## Phase 4 — API, events, automation, integration runtime

### Objective
Expose Handoff safely to other Perfex modules and external consumers.

### Features
- REST API v1;
- scopes and API permissions;
- filtering/pagination;
- idempotency keys;
- event/outbox publishing;
- shared webhook-runtime registration;
- reminder/expiry cron;
- integration/audit correlation IDs;
- failure/replay visibility via shared runtime.

### Database
Idempotency records if not provided by platform; outbox table if shared runtime requires local persistence.

### Integrations
Notifications Inbox, Onboarding, Approval Workflow, Chatwoot context, Forms links where appropriate.

### Tests
API authz, error contracts, webhook signatures via shared runtime, retry/replay, cron idempotency.

### Exit criteria
Other modules can consume Handoff without direct table access.

## Phase 5 — Ecosystem adapters and AI/MCP readiness

### Objective
Use optional ecosystem providers without coupling ownership.

### Features
- Vault safe-reference blocks.
- Domain & Hosting Manager provider blocks.
- Property Monitor delivery-state provider.
- Chatwoot support CTA/context.
- Onboarding requirements/completion checks.
- Approval Workflow internal review gate.
- AI/MCP resource/action descriptors against Handoff service contract.
- Documenso adapter contract.
- Verified Receipts certificate-verification adapter.

### Database
Only provider reference metadata needed by stable association model.

### Tests
Provider absent/present, permission propagation, failure isolation, no secrets.

### Exit criteria
Optional modules enhance Handoff but none is required for core operation.

## Phase 6 — Advanced product capabilities

### Objective
Expand productivity and enterprise workflows.

### Features
- sequential/multi-party acceptance UI;
- task/milestone-to-deliverable generation;
- advanced revision diff;
- conditional/template rules;
- bulk actions;
- saved views;
- advanced analytics;
- JSON template import/export;
- Documenso envelopes;
- specialized website/OJS/hosting handoff packs;
- richer self-service/organisation authority integration.

### Exit criteria
Features meet their own specs without weakening core lifecycle/audit rules.

## Phase 7 — Hardening and release

### Objective
Ship safely.

### Features
- full security pass;
- performance/index review;
- accessibility/mobile review;
- upgrade/migration rehearsal;
- updater/release handler;
- release ZIP + SHA-256;
- archive/root/version validation;
- backup and rollback path;
- release notes;
- local Dell staging promotion gate;
- Forgejo -> GitHub release promotion.

### CI/testing
Local only. Do not create GitHub Actions. Tests run in the Dell/local harness and Perfex staging.

### Exit criteria
- clean install and upgrade pass;
- all test-plan blockers green;
- release artifact checksum verified;
- no secrets in repository/artifacts;
- published version is new and never retargets an existing tag/release.
