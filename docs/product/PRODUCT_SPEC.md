# Perfex Handoff — Product Specification

Status: Implementation-ready planning baseline  
Target line: v1 product rebuild  
Repository: `thathman/Perfex-Handoff`

## 1. Product vision

Perfex Handoff is the native project delivery, client review, revision, acceptance, and post-delivery record for Perfex CRM.

It extends the Perfex project lifecycle from work-in-progress through formal delivery and acceptance without becoming a separate document portal or a competing business system.

A Handoff is a structured Perfex business object assembled from sections, deliverables, links/resources, documentation, support information, linked business records, and acceptance terms. It is not an uploaded HTML/ZIP package.

## 2. Problem statement

Perfex handles projects, contracts, tasks, customers, contacts, files, invoices, and communication, but project completion does not provide a first-class structured delivery and client acceptance workflow. Teams need to:
- package what was delivered;
- show it in the native client portal;
- reference existing Perfex records instead of retyping them;
- route review to the correct contacts;
- collect change requests and publish revisions;
- capture formal acceptance/signature;
- preserve an immutable audit trail of what was accepted;
- surface delivery status inside projects and contracts;
- expose safe APIs/events for automation, integrations, and the shared AI/MCP layer.

## 3. Users and personas

### Staff
- Project manager: assembles and sends handoffs; resolves change requests; closes projects.
- Delivery specialist: adds deliverables, documentation, links, and support details.
- Account manager: selects client recipients and follows acceptance progress.
- Administrator: manages templates, permissions, numbering, defaults, update/release settings.
- Auditor/manager: reviews history, acceptance evidence, and reports.

### Client contacts
- Reviewer: views delivery, comments, and requests changes.
- Accepter/signatory: formally accepts a published revision.
- Project contact: returns later to retrieve the accepted handoff and certificate.

### Platform consumers
- Perfex modules: consume Handoff status/metadata through service contracts/events.
- Native AI/MCP/Ara: reads and acts through permission-aware Handoff tools/services.
- External systems: consume versioned APIs and signed webhooks where enabled by the shared integration runtime.

## 4. Goals

1. Make Handoff feel like first-party Perfex functionality.
2. Make the Project the natural home and primary context for Handoff.
3. Integrate meaningfully with Contracts for delivery references and acceptance/signature context.
4. Eliminate the uploaded handoff-file/ZIP/HTML rendering model.
5. Provide a structured, reusable Handoff Builder with templates, section templates, and acceptance clauses.
6. Support review, changes requested, revision publishing, and formal acceptance.
7. Provide durable recipient/participant identity; do not rely on email-only matching.
8. Provide merge fields in both directions:
   - Perfex/customer/project/contract/staff/custom-field values into Handoff content.
   - safe Handoff metadata/content outputs into native Perfex email/template contexts.
9. Keep secrets out of Handoff; reference Perfex Vault for client-facing credentials and OpenBao for machine/service secrets.
10. Make API, events, permissions, audit, notifications, and future AI/MCP use architectural first-class concerns.
11. Use the hardened Magic Login updater/release direction.
12. Use local-first development/testing on Forgejo/Dell; do not introduce GitHub Actions.

## 5. Non-goals

- Handoff is not a support/ticketing system. Chatwoot owns new support operations.
- Handoff is not a general form builder. Perfex Forms owns generic structured collection.
- Handoff is not a credential store. Perfex Vault/OpenBao own secrets.
- Handoff is not a generic onboarding engine. Perfex Onboarding owns orchestration.
- Handoff is not a replacement for Perfex Contracts or Documenso.
- Handoff is not a website/HTML package renderer.
- Handoff is not an independent client portal.
- Handoff does not duplicate invoicing, subscription, payment, or proposal logic.
- Handoff MVP is not a general digital-signature platform for arbitrary documents.

## 6. Design principles

### Native first
Use Perfex conventions, hooks, panels/cards, status labels, TinyMCE/merge-field pickers, Select2, permissions, notifications, email templates, activity logs, project/customer tabs, and client theme layouts. Improve quality without looking like a separate SaaS embedded in Perfex.

### Project-centered
A Handoff can exist without a project only for exceptional workflows, but project-linked Handoffs are the default. Creating/opening/sending/reviewing a Handoff should be available from the project.

### Structured, not uploaded
The record is structured data. Files are individual deliverable attachments through native attachment infrastructure, not a single uploaded handoff document.

### Immutable published revisions
Draft content is editable. Once published/sent, the client reviews a specific immutable revision snapshot. Changes produce a new revision. Acceptance always records the exact revision accepted.

### Single source of truth
Each domain owner remains authoritative. Handoff stores references and snapshots only where acceptance evidence requires immutability.

### Safe interoperability
Use services, events, APIs, and adapters rather than direct cross-module table access. Optional integrations must fail safely when the provider module is absent.

### Secrets never become merge fields
Vault/OpenBao secrets are never copied into Handoff rich text, API payloads, logs, certificates, events, or merge fields. Only safe metadata/reference labels may appear.

## 7. Terminology

- Handoff: the overall delivery/acceptance business object.
- Draft: editable working state.
- Section: ordered presentation block in a Handoff.
- Deliverable: structured item delivered to the client.
- Resource: safe link/reference/metadata item; may point to another module.
- Participant: Perfex contact invited as reviewer/accepter.
- Published revision: immutable client-review snapshot.
- Change request: client feedback against a revision, section, or deliverable.
- Acceptance: formal acknowledgement of a specific published revision.
- Acceptance certificate: permanent summary/evidence of delivery and acceptance.
- Template: reusable full Handoff structure.
- Section template: reusable section/block.
- Acceptance clause: reusable acceptance wording.
- Provider adapter: optional bridge to another Perfex module/system.

## 8. Lifecycle

Primary states:
- `draft`
- `internal_review`
- `ready`
- `sent`
- `viewed`
- `changes_requested`
- `resent`
- `accepted`
- `completed`

Terminal/exception states:
- `expired`
- `revoked`
- `cancelled`
- `archived`

Rules:
- Only drafts/current working copies are editable.
- `ready` requires validation: client, project when applicable, at least one participant with an accepter, acceptance clause, and at least one meaningful content section or deliverable.
- `sent` creates/publishes or references an immutable revision and invitation records.
- `viewed` is derived from participant/revision view evidence.
- `changes_requested` does not mutate the reviewed revision.
- Resend after a revision uses `resent`; all prior revisions remain available in audit history.
- `accepted` means all required acceptance policy conditions are met.
- `completed` is a staff-controlled or policy-controlled post-acceptance state and may optionally suggest/perform project completion according to configuration and permission.
- Revoke invalidates active invitation links but does not destroy audit/history.

## 9. Major capabilities

### 9.1 Handoff Builder
- project/client/contract-aware header;
- sections with ordering and visibility;
- rich text with merge fields;
- deliverables;
- safe resources/links;
- native attachments;
- documentation/instructions;
- support/warranty dates and text;
- client responsibilities;
- outstanding items;
- acceptance clause;
- preview as client;
- validation before publish.

### 9.2 Templates
- full Handoff templates;
- section templates;
- acceptance clauses;
- versionable definitions;
- copy-on-use so later template edits do not mutate existing Handoffs;
- future JSON import/export through a versioned schema.

Initial examples may include Website Project, OJS Journal, Hosting Setup, Brand Identity, and Custom Software, but shipping sample templates is optional unless approved as product content.

### 9.3 Project integration
Admin project:
- Handoff tab;
- summary/status card;
- Create/Open/Send Handoff contextual actions;
- participant/acceptance state;
- revisions and activity;
- optional complete-project action after acceptance.

Client project:
- Project Delivery card when action is required;
- native Handoff review experience;
- persistent accepted delivery record.

Project activity receives Handoff lifecycle entries.

### 9.4 Contract integration
- Handoff may link to a Perfex contract.
- Contract views show linked Handoff status and accepted revision.
- Handoff view shows linked contract and contract signature status.
- Handoff merge fields can be made available to supported contract/template contexts through a dedicated provider.
- Acceptance UI follows Perfex signature conventions where practical.
- Documenso is optional for advanced signature envelopes; it does not become Handoff's source of delivery truth.

### 9.5 Review and revisions
- reviewer/accepter participants;
- first view tracking;
- overall or scoped change requests;
- staff resolve/comment;
- publish next immutable revision;
- resend;
- accept exact revision;
- permanent revision history.

### 9.6 Acceptance and certificate
Acceptance captures:
- participant/contact identity;
- typed/display name;
- email snapshot;
- accepted revision;
- acceptance clause snapshot/hash;
- signature artifact/reference;
- timestamp;
- IP and device/user-agent metadata where legally/operationally appropriate;
- correlation/request ID;
- certificate hash/identifier.

The certificate lists delivery identity and accepted deliverables/sections without secrets.

### 9.7 Merge fields
Inbound provider families:
- company;
- client/customer;
- contact;
- project;
- contract;
- staff;
- Handoff;
- custom fields;
- safe provider metadata from optional module adapters.

Outbound Handoff fields include at minimum:
- `{handoff_number}`
- `{handoff_title}`
- `{handoff_status}`
- `{handoff_project}`
- `{handoff_contract}`
- `{handoff_delivery_date}`
- `{handoff_support_start_date}`
- `{handoff_support_end_date}`
- `{handoff_sender}`
- `{handoff_recipient}`
- `{handoff_view_url}`
- `{handoff_accept_url}`
- `{handoff_expiry}`
- `{handoff_deliverables_count}`
- `{handoff_deliverables_table}`
- `{handoff_outstanding_items}`
- `{handoff_acceptance_date}`
- `{handoff_accepted_by}`
- `{handoff_certificate_url}`

Structured section output:
- `{handoff_section:<key>}` only for sections explicitly marked safe for merge output.

Never expose Vault/OpenBao secret values.

### 9.8 Notifications
Native Perfex email templates and in-app notifications; no hard-coded email bodies for production flows.
Events include ready, sent, reminder, viewed (staff-configurable), changes requested, revision published, acceptance, expiry, revocation, completion.

### 9.9 API/events/webhooks
API-capable from the start:
- versioned resource/service contracts;
- scoped authorization;
- idempotent mutation endpoints where externally callable;
- validation/error schema;
- pagination/filtering;
- audit/correlation IDs;
- signed webhooks via the shared integration runtime;
- outbox/event publishing to avoid dual-write loss.

### 9.10 Reporting
MVP:
- filters by status, client, project, contract, owner, recipient, date;
- counts for awaiting review, changes requested, accepted, expired;
- aging/last activity.

Later:
- acceptance time;
- revision count;
- template usage;
- delivery-to-acceptance trends.

## 10. Admin experience

### Handoff index
- modern table/list with filters, search, saved-view extension point, bulk archive/remind where safe;
- status, client, project, contract, owner, revision, recipient state, last activity;
- empty state directs creation from a project when possible.

### Handoff detail/builder
Use progressive disclosure:
1. Overview/context
2. Content
3. Deliverables/resources
4. Recipients
5. Acceptance
6. Preview
7. Activity/revisions

Do not dump every setting into one giant form.

### Configuration
- numbering/prefix;
- default expiry/reminder policy;
- acceptance defaults;
- template management;
- optional integration availability;
- update channel/release information;
- permissions remain role-based rather than buried in module settings.

## 11. Client experience

- Fully native Perfex client portal.
- Contact must be authorized for the customer/project and specifically invited/allowed for the Handoff.
- Clear delivery status and progress.
- Mobile-first review.
- View sections and deliverables without admin-table UI.
- Open/download final attachments according to native attachment authorization.
- Request changes with scoped comments.
- Accept/sign the current published revision.
- After acceptance, retain read-only access to accepted revision and certificate.
- If Magic Login exists, Handoff deep links may use it to authenticate the intended contact into the native portal.
- Standalone fallback signed links remain bounded, participant-bound, expiring, hashed server-side, revocable, and replay-aware.

## 12. Functional requirements

FR-001 Handoff records MUST be structured; the legacy single handoff file/ZIP renderer MUST be removed.
FR-002 Staff MUST be able to create Handoff from a project and optionally from Handoff index.
FR-003 Handoff MUST link to one customer and MAY link to project and contract, with project as default context.
FR-004 Staff MUST be able to create ordered sections and deliverables.
FR-005 Staff MUST be able to attach final deliverable files through native Perfex attachment mechanisms.
FR-006 Staff MUST be able to use allowed merge fields in rich text/templates.
FR-007 Staff MUST explicitly choose participant contacts; automatic "first active contact" selection is prohibited.
FR-008 Data model MUST support multiple participants even if MVP UI defaults to one required accepter.
FR-009 Published revisions MUST be immutable.
FR-010 Clients MUST be able to request changes.
FR-011 Staff MUST be able to resolve change requests, publish a new revision, and resend.
FR-012 Acceptance MUST bind to revision and participant identity.
FR-013 Handoff MUST emit lifecycle events.
FR-014 Handoff MUST write project/client-visible activity where appropriate without leaking internal/sensitive details.
FR-015 Handoff MUST provide native Perfex email templates and merge fields.
FR-016 Handoff MUST provide an acceptance certificate after acceptance.
FR-017 Handoff MUST expose a versioned service/API surface.
FR-018 Handoff MUST enforce staff and contact authorization at every read/write boundary.
FR-019 Handoff MUST support archive rather than destructive delete for accepted/published business records.
FR-020 Handoff MUST integrate optionally with Magic Login, Vault, Onboarding, Approval Workflow, Notifications Inbox, Chatwoot, Documenso, Domain & Hosting Manager, Property Monitor, and AI/MCP through stable contracts/adapters/events.
FR-021 Handoff MUST NOT store plaintext credentials/API secrets.
FR-022 Handoff MUST NOT create a competing onboarding, form, support, or secret-storage engine.
FR-023 Handoff MUST maintain an auditable history of send/view/change/revision/acceptance/revoke/complete actions.
FR-024 Handoff MUST support expiry/reminder processing through local cron/jobs.
FR-025 Handoff MUST support custom fields via the Perfex custom-field extension point where technically supported.
FR-026 Project and contract screens MUST surface contextual Handoff state.
FR-027 Client portal MUST preserve accepted Handoff access after project completion unless retention policy removes it.
FR-028 Acceptance must not silently complete a project unless configured and permitted; default is to offer/queue the completion action.

## 13. Non-functional requirements

- Compatible with supported Perfex 3.x target matrix established during implementation.
- Server-side authorization on every controller/service action.
- XSS-safe rendering and sanitization of rich text.
- Parameterized Query Builder/ORM use.
- CSRF on browser mutations.
- Rate limits/throttling on public invitation endpoints.
- Event/outbox publishing resilient to downstream failures.
- No secret values in logs/events/certificates/merge fields.
- Responsive client experience.
- Accessibility: semantic controls, keyboard support, labels, focus states.
- Deterministic revision snapshots/hashes.
- Local automated tests runnable on Dell without GitHub Actions.
- Production updater validates version/archive/checksum before extraction.

## 14. Edge cases

- Project deleted/archived after Handoff acceptance: preserve Handoff and snapshot labels; links degrade safely.
- Contract deleted/expired: preserve reference snapshot and show unavailable state.
- Contact deactivated: active invitation is invalidated; staff can replace participant with audit entry.
- Client company renamed: live views may show current name; accepted certificate preserves acceptance-time snapshot.
- Change requested after newer revision exists: reject action against stale/non-current revision.
- Acceptance submitted twice: idempotent success/read-only response; no duplicate acceptance.
- Invitation token leaked/replayed: participant-bound token, expiry, revoke, acceptance finality, and audit mitigate.
- Handoff resent: do not overwrite historical send evidence.
- Template edited later: existing Handoff unaffected.
- Optional provider module removed: retain safe cached labels/reference IDs; show integration unavailable without breaking Handoff.
- Linked Vault entry removed: Handoff must not reveal cached secrets; only show unavailable reference.
- Attachments removed: accepted revision/certificate records missing artifact state and audit; retention policy should normally prevent destructive removal after acceptance.

## 15. Acceptance criteria for the full product direction

A coding agent must be able to implement the MVP without re-deciding:
- object ownership;
- lifecycle;
- revision immutability;
- project/contract relationships;
- participant identity;
- merge-field boundaries;
- secret ownership;
- cross-module dependency direction;
- API/event direction;
- release/update direction.

Any implementation that reintroduces uploaded HTML/ZIP handoff packages, email-only recipient identity, plaintext secret storage, or a separate client portal violates this specification.
