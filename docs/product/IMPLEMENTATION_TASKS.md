# Perfex Handoff — Initial Implementation Tasks

Tasks are dependency ordered and mapped to the product/build phases.

## Phase 0

### HOF-0001 Create migration framework
Requirements: FR-013, FR-023; DATA_MODEL
- Add migration runner/version option.
- Add migration `001` for new schema.
- Document prototype reset behavior.
Completion:
- clean activation creates new schema;
- reactivation is idempotent;
- migration number recorded;
- no direct ad-hoc ALTER chain remains as product migration mechanism.

### HOF-0002 Remove legacy upload/render architecture
Requirements: FR-001
- Remove file upload input and save/extract methods.
- Remove render_file/extracted_dir/file_path domain use.
- Remove arbitrary HTML sign renderer/injection/fallback scripts.
- Remove client iframe rendering.
Completion:
- repository search finds no `ZipArchive` usage in Handoff product code;
- no `handoff_file` input;
- no extracted HTML route;
- regression test denies legacy paths.

### HOF-0003 Establish service/repository/policy skeleton
Requirements: FR-017, FR-018
- Add domain service interfaces.
- Add authorization policy.
- Add repository layer.
- Controllers delegate only.
Completion:
- create/read/update can be called from service without controller globals beyond adapters;
- auth unit tests exist.

### HOF-0004 Event/audit foundation
Requirements: FR-013, FR-023
- Add event envelope/outbox adapter.
- Add audit service/redaction.
- Correlation ID helper.
Completion:
- `handoff.created` transaction produces audit + event;
- secret-redaction test.

### HOF-0005 Expand permissions
Requirements: FR-018
- Register full staff capabilities.
- Add contact policy helpers.
Completion:
- permission matrix tests pass.

### HOF-0006 Local test/release scripts baseline
- Add local commands/config; no GitHub workflow.
Completion:
- syntax/unit/migration checks run on Dell;
- `.github/workflows` absent.

## Phase 1

### HOF-0101 Core Handoff CRUD/state machine
- Implement `handoffs`.
- Number generator.
- state transitions.
Completion:
- state-machine suite passes.

### HOF-0102 Sections and builder persistence
- Implement ordered sections, keys, visibility, merge-output flag.
Completion:
- CRUD/reorder/optimistic-lock tests.

### HOF-0103 Deliverables/resources/native attachments
- Implement deliverables/resources.
- Use Perfex attachment service.
Completion:
- no raw file path exposure;
- attachment auth tests.

### HOF-0104 Participant model
- Explicit contact selector constrained to customer.
- reviewer/accepter roles.
Completion:
- cannot select another customer's contact;
- at least one accepter readiness rule.

### HOF-0105 Template system
- Full templates, section templates, acceptance clauses.
- copy-on-use/version behavior.
Completion:
- editing template does not mutate existing Handoff.

### HOF-0106 Merge-field service
- Implement providers and sensitivity classification.
- rich-text picker integration.
Completion:
- inbound fields work;
- prohibited secret provider test;
- outbound Handoff fields registered.

### HOF-0107 Builder UI
- Overview/content/deliverables/recipients/acceptance/preview progressive UI.
Completion:
- validation summary;
- responsive admin experience;
- preview uses client renderer with staff preview authorization.

### HOF-0108 Handoff index/settings
- Search/filters;
- numbering/expiry/reminder defaults.
Completion:
- authorization and empty-state tests.

## Phase 2

### HOF-0201 Admin Project integration
- Project Handoff tab/card/actions.
- project activity adapter.
Completion:
- create/open/send path reachable from project;
- no cross-project leakage.

### HOF-0202 Contract integration
- Bidirectional contextual card.
- contract merge-field extension where supported.
Completion:
- linked status appears on both sides;
- contract remains source of contract signature.

### HOF-0203 Native mail templates/notifications
- Replace prototype templates with full matrix.
Completion:
- no hard-coded production body;
- merge fields render in test messages.

## Phase 3 first tasks

### HOF-0301 Revision snapshot engine
- schema-versioned deterministic snapshot/hash.
Completion:
- published revision immutable.

### HOF-0302 Publish/send invitation service
- participant-bound token/hash/expiry/revoke.
- optional Magic Login adapter interface.
Completion:
- send is idempotent;
- intended contact can open; wrong contact cannot.

### HOF-0303 Client portal renderer
- Native Project Delivery page.
Completion:
- responsive; no admin table/iframe.

### HOF-0304 Change requests
Completion:
- scoped request against current revision; stale revision rejected.

### HOF-0305 Revise/resend
Completion:
- v1 unchanged after v2 publish.

### HOF-0306 Acceptance
Completion:
- exact revision + participant + clause hash; duplicate is idempotent.

### HOF-0307 Certificate
Completion:
- deterministic safe payload/PDF/hash; project/client access.

## Recommended first coding task

Start with HOF-0001 + HOF-0002 as one tightly controlled foundation PR/Forgejo change set: establish the new migration baseline and delete the rejected upload/render architecture before adding new product behavior.
