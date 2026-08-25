# Perfex Handoff — MVP

## Definition

The MVP is the smallest production-useful release that establishes the final architecture rather than temporary CRUD.

It must support a complete real workflow:

Project -> structured Handoff -> publish immutable revision -> send to selected contact -> client review -> request changes or accept -> revised resend when needed -> acceptance certificate -> project/contract history.

## Included

### Foundation
- Clean removal/replacement of the prototype ZIP/HTML upload architecture.
- Contiguous migration system starting at the rebuild baseline.
- Service/repository/controller boundaries suitable for API and AI/MCP adapters.
- Domain event/outbox abstraction.
- Audit log.
- Native Perfex permission registration.
- No GitHub Actions; local test scripts.

### Core domain
- Handoff record linked to customer, project, optional contract.
- Project-first creation.
- Ordered structured sections.
- Deliverables.
- Safe resources/links.
- Native Perfex attachments for deliverable files.
- Support/warranty fields.
- Client responsibilities/outstanding items.
- Acceptance clause.
- Draft validation.
- Explicit participant selection.
- Data model supports multiple participants; MVP UI requires at least one accepter.

### Templates and merge fields
- Full Handoff templates.
- Section templates.
- Acceptance clauses.
- Perfex/customer/contact/project/contract/staff/custom-field merge inputs.
- Handoff merge-field provider for native Handoff emails and supported Perfex contexts.
- Safe section output only.
- No secret merge fields.

### Revision/review
- Immutable published revisions.
- Client view tracking.
- Overall and scoped change requests.
- Resolve request + publish next revision.
- Resend.
- Stale revision protection.

### Acceptance
- Native Perfex-style signature/acknowledgement UX.
- Acceptance tied to participant + revision + acceptance-text hash.
- IP/user-agent/correlation metadata.
- Acceptance certificate with SHA-256.
- Read-only accepted view.

### Native integration
- Admin Project Handoff tab/card/actions.
- Client Project Delivery card/tab.
- Contract contextual status/link.
- Customer/client context link where useful.
- Project activity entries.
- Native notifications and email templates.

### Operations
- Reminder/expiry cron job.
- Handoff index with search/filters.
- Audit/activity view.
- Settings for numbering, expiry, reminders, acceptance defaults.

### API/events
- Internal versioned service contract from day one.
- Public REST v1 read/write endpoints for core resources/actions, subject to platform API auth.
- Idempotency for publish/send/change-request/accept actions.
- Lifecycle events.
- Shared integration-runtime webhook adapter contract; no bespoke webhook dispatcher if shared runtime exists.

### Optional integrations in MVP architecture
Adapters/contracts must exist, but provider-specific UX may be minimal:
- Magic Login: secure deep-link provider.
- Vault: safe access-reference block/provider; never secrets.
- Approval Workflow: internal-review gate hook.
- Notifications Inbox: event/notification consumer.
- Onboarding: Handoff acceptance completion check/action.
- Chatwoot: support CTA/context handoff, not support data duplication.

## Deferred after MVP

- Multi-stage/sequential multi-signer policy UI beyond the data-model capability.
- Documenso signature envelopes.
- Advanced dashboard analytics/saved views.
- Bulk Handoff generation.
- Template JSON import/export UI.
- Template marketplace/library.
- Generate deliverables from completed tasks/milestones.
- Domain & Hosting Manager auto-populated specialized blocks.
- Property Monitor status snapshots.
- Verified Receipt external verification integration.
- AI/MCP write tools beyond stable service contracts.
- Advanced webhooks management UI if owned by shared integration runtime.
- Rich diff viewer between revisions.
- Conditional sections/rules.
- Approval chains authored inside Handoff (Approval Workflow owns this).
- External non-Perfex-contact signers unless a durable identity mapping service supports them.
- Localization/content packs beyond core language keys.
- Client push/mobile notifications.

## Hard dependencies for MVP

- Perfex CRM supported 3.x baseline.
- Native Perfex clients/contacts/projects/contracts/attachments/email templates/notifications/hooks.
- PHP/runtime capabilities required by Perfex and SHA-256 hashing.

No other custom Perfex module is a hard install dependency.

## Optional integrations

All optional modules are detected through contracts/capabilities. Handoff remains functional when absent:
- Magic Login
- Vault
- Onboarding
- Approval Workflow
- Notifications Inbox
- Chatwoot integration
- Documenso
- Domain & Hosting Manager
- Property Monitor
- Verified Receipts
- Forms
- AI/MCP/Ara

## MVP acceptance criteria

1. No UI or code path asks for a "Handoff File" or extracts/renders uploaded HTML/ZIP packages.
2. A project manager can create a structured Handoff from a Perfex Project.
3. The client and contract context are automatically constrained to valid related records.
4. Staff explicitly selects an authorized contact participant.
5. Staff can preview exactly what the client will review.
6. Sending publishes an immutable revision and creates invitation evidence.
7. The intended contact can securely access the native client-portal Handoff.
8. Client can request changes against the reviewed revision.
9. Staff can resolve requests, create revision 2, and resend without changing revision 1.
10. Client can accept/sign revision 2.
11. Duplicate acceptance does not create a second acceptance.
12. Project and contract views show the accepted state.
13. Client can revisit the accepted Handoff and certificate.
14. Email bodies are native Perfex templates using registered merge fields.
15. Secrets are never persisted in Handoff content or exposed through merge tags.
16. Staff/contact permissions are enforced server-side.
17. API actions obey the same service/authorization rules as UI actions.
18. Lifecycle events are emitted through the event/outbox abstraction.
19. Reminder/expiry jobs run through local Perfex cron and are idempotent.
20. All required tests pass locally on Dell staging/test harness.
21. Updater/release packaging follows checksum/archive/version validation requirements.
22. There are no GitHub Actions/workflows.

## Launch blockers

- Any authorization bypass across customers/projects/contacts.
- Mutable published revisions.
- Acceptance not bound to exact revision.
- Signature/acceptance replay or duplicate recording.
- Any secret value in Handoff, logs, merge fields, API, event, or certificate.
- Unsafe rich-text rendering/XSS.
- Missing migration/rollback validation.
- Broken client mobile review.
- Missing project/contract contextual integration.
- Hard-coded production email bodies.
- Non-idempotent send/accept endpoints.
- Updater capable of unvalidated extraction.
