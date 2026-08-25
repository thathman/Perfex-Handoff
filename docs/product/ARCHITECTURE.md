# Perfex Handoff — Architecture

## 1. Boundary

Handoff owns:
- handoff lifecycle and structured content;
- published revision snapshots;
- handoff participants and review state;
- change requests;
- delivery acceptance evidence;
- Handoff templates/section templates/acceptance clauses;
- Handoff audit records;
- certificate generation;
- Handoff-specific API resources/events.

Perfex core owns:
- customers/contacts;
- projects/tasks;
- contracts/proposals/estimates/invoices/payments/subscriptions;
- staff/roles;
- attachments infrastructure;
- client portal shell;
- email template infrastructure;
- notifications;
- custom fields.

Optional modules retain their own domains.

## 2. Proposed components

### Controllers
- `Admin/Handoffs`: index/detail/builder/actions.
- `Admin/Handoff_templates`: templates/sections/clauses/settings.
- `Client/Handoffs`: native portal read/review/actions.
- `Api/V1/Handoffs`: REST transport only; delegates to services.
- `Cron/Handoff_jobs` or Perfex cron hooks: reminders/expiry/outbox.

Controllers do not contain business rules.

### Services
- `HandoffService`: create/update/archive/query orchestration.
- `HandoffStateMachine`: permitted transitions.
- `HandoffBuilderService`: sections/deliverables/resources.
- `HandoffTemplateService`: copy/version template definitions.
- `HandoffMergeFieldService`: inbound/outbound safe merge fields.
- `HandoffParticipantService`: invite/replace/revoke participants.
- `HandoffRevisionService`: snapshot/hash/publish.
- `HandoffReviewService`: view/change-request/resolve.
- `HandoffAcceptanceService`: acceptance/signature/idempotency.
- `HandoffCertificateService`: deterministic certificate payload/render/hash.
- `HandoffNotificationService`: native notification/email dispatch.
- `HandoffAuditService`: immutable domain audit.
- `HandoffEventPublisher`: writes/publishes outbox events.
- `HandoffAuthorization`: staff/contact policy checks.
- `HandoffIntegrationRegistry`: optional provider adapters.
- `HandoffApiSerializer`: stable API representations.

### Repositories/models
Repositories encapsulate persistence and query scope:
- HandoffRepository
- SectionRepository
- DeliverableRepository
- ResourceRepository
- ParticipantRepository
- RevisionRepository
- ChangeRequestRepository
- AcceptanceRepository
- TemplateRepository
- AuditRepository
- Outbox/Idempotency repository where not platform-owned

No optional module may read Handoff tables directly; use service/API/event contracts.

## 3. Dependency direction

Transport/UI -> Authorization -> Domain Services -> Repositories/Perfex adapters

Domain Services -> Event/Audit/Notification interfaces

Optional integrations -> Handoff Integration Registry interfaces

Handoff core must not import optional module models directly.

## 4. Revision architecture

The editable Handoff is the working model. Publishing:
1. validates readiness;
2. resolves allowed merge fields in the intended client/revision context where snapshotting is required;
3. serializes an immutable revision payload;
4. records snapshot schema version and SHA-256 hash;
5. stores published revision;
6. creates/updates invitations;
7. emits `handoff.revision.published`;
8. sends notifications after persistence/outbox commit.

Acceptance references `revision_id` and the acceptance-clause hash. It never accepts "whatever the Handoff looks like now."

## 5. Merge-field architecture

`HandoffMergeFieldService` uses providers:
- PerfexCompanyMergeProvider
- CustomerMergeProvider
- ContactMergeProvider
- ProjectMergeProvider
- ContractMergeProvider
- StaffMergeProvider
- CustomFieldMergeProvider
- HandoffMergeProvider
- OptionalSafeMetadataProvider

Every provider declares:
- names;
- context requirements;
- output type (`text`, `html_safe`, `url`, `date`, `number`);
- sensitivity classification;
- allowed destinations.

Secrets are an explicitly prohibited classification.

## 6. Event architecture

Domain transaction -> outbox record -> dispatcher/shared integration runtime.

Event envelope:
- `event_id` UUID;
- `event_type`;
- `event_version`;
- `occurred_at`;
- `actor`;
- `resource`;
- `customer_id`;
- optional `project_id`, `contract_id`;
- `correlation_id`;
- safe payload;
- schema version.

Downstream failure never rolls back the already-valid domain action. Retry/replay belongs to the shared integration runtime.

## 7. Jobs

Perfex cron hooks invoke:
- invitation expiry;
- reminder scheduling;
- stale-ready/stale-sent reporting if configured;
- outbox dispatch fallback where shared runtime requires;
- certificate repair/rebuild only from immutable payload when safe.

Jobs must be idempotent and lock/claim work to prevent duplicate notifications.

## 8. Security boundaries

### Staff
Every action checks Handoff capability plus contextual customer/project authorization where appropriate.

### Client contact
Access requires:
- same Perfex customer;
- project permission when project-linked;
- Handoff participant/allowed-view policy;
- current revision/invitation rules for mutations.

### Public signed links
Fallback links:
- random high-entropy token;
- only SHA-256 token hash stored;
- participant-bound;
- purpose-bound;
- expiry;
- revocation;
- one-way state;
- rate limit;
- replay/idempotency protection.

Magic Login may replace the authentication hop but not Handoff authorization.

## 9. Attachments

Use native Perfex attachment/file infrastructure with `rel_type`/association suitable for Handoff/deliverable records. Handoff must not expose raw filesystem paths.

Published revision stores stable attachment metadata/reference snapshot. Destructive deletion after acceptance should be prevented or require elevated audited action/retention policy.

## 10. Updater/release boundary

Production update logic follows the Magic Login hardened direction:
- semantic version;
- GitHub Release metadata;
- release ZIP and SHA-256;
- expected module root and version validation;
- safe extraction path checks;
- backup current module;
- run contiguous migrations;
- rollback/recovery path;
- never rewrite a published version.

Development and test are local-first through Forgejo/Dell. GitHub is a public/release mirror; no GitHub Actions.
