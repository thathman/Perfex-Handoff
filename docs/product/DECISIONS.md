# Perfex Handoff — Architectural Decision Log

## ADR-001 — Handoff is structured data, not an uploaded handoff document
Decision: REMOVE the single uploaded Handoff file, ZIP extraction, HTML rendering, iframe preview, and runtime injection model.
Reason: unsafe/brittle, poor native integration, not reusable, impossible to model/revise cleanly.
Consequence: builder/templates/sections become canonical.

## ADR-002 — Project is the natural home
Decision: Handoff is a first-class Project delivery/acceptance capability, with standalone creation only as an exception.
Reason: delivery is normally the end of project work.
Consequence: admin/client Project tabs/cards/actions are MVP.

## ADR-003 — Native Perfex client portal
Decision: do not build an independent Handoff portal.
Consequence: contact/project permissions and Perfex theme shell apply.

## ADR-004 — Deep Contract integration
Decision: link Handoff to contracts, surface status bidirectionally, and follow Perfex signature conventions.
Consequence: Handoff does not replace Contract legal/signature ownership.

## ADR-005 — Merge fields in both directions
Decision:
- Perfex/client/project/contract/staff/custom data can populate Handoff.
- Safe Handoff metadata/sections can populate supported Perfex templates.
Consequence: dedicated merge-field service/provider registry.

## ADR-006 — Never expose secrets through merge fields
Decision: Vault/OpenBao secret values are prohibited in Handoff content/merge fields/API/events/certificates.
Reason: Vault/OpenBao own secret access and audit.
Consequence: Handoff resource blocks store references/safe metadata only.

## ADR-007 — Immutable revisions
Decision: clients review and accept immutable published snapshots.
Reason: audit/legal clarity and correct change-request workflow.
Consequence: draft/current working state separated from published revision.

## ADR-008 — Changes Requested is a first-class workflow
Decision: client may request changes rather than only sign.
Consequence: scoped change-request records, resolution, revise/resend.

## ADR-009 — Explicit durable participants
Decision: staff chooses contacts; do not auto-use the first active contact or identify acceptance by email alone.
Consequence: participant table keyed to Perfex contact identity.

## ADR-010 — Data model supports multiple participants from the start
Decision: MVP may center one required accepter, but schema/services support reviewers/accepters and future sequencing.
Reason: avoid redesign for multi-party acceptance.

## ADR-011 — Acceptance certificate
Decision: issue a permanent acceptance record/certificate tied to accepted revision and hash.
Consequence: certificate payload contains safe snapshots, not secrets.

## ADR-012 — Optional Magic Login integration
Decision: use Magic Login for secure client deep links when installed, while Handoff retains a safe participant-bound fallback.
Consequence: Magic Login authenticates; Handoff authorizes.

## ADR-013 — Vault owns client-facing credentials
Decision: Handoff references Vault entries/packs where useful; Vault reveal/access rules remain authoritative.
Consequence: no password/API-key columns.

## ADR-014 — Chatwoot owns new support
Decision: Handoff may surface support CTA/context and send contextual automation, but does not build a support engine.
Consequence: post-handoff support integrations route to Chatwoot.

## ADR-015 — Forms owns generic collection
Decision: Handoff review/change-request fields remain domain-specific; generic intake uses Perfex Forms.
Consequence: no general form builder in Handoff.

## ADR-016 — Onboarding owns orchestration
Decision: Handoff exposes deep links/actions/completion checks/events only.
Consequence: no independent onboarding flow engine.

## ADR-017 — Approval Workflow owns approval chains
Decision: optional internal Handoff review gate integrates with Approval Workflow.
Consequence: no duplicate generic approval designer.

## ADR-018 — API/events are architectural, not afterthoughts
Decision: core actions live in domain services used by UI/API/AI adapters.
Consequence: no controller-only business logic.

## ADR-019 — Shared webhook/integration runtime
Decision: webhook signatures/retries/backoff/dead-letter/replay/logging should use shared platform capability when available.
Consequence: Handoff registers events/contracts rather than bespoke webhook plumbing.

## ADR-020 — AI/MCP uses shared permission-aware architecture
Decision: Handoff exposes safe structured resources/actions; no embedded module-specific AI that bypasses shared permissions.
Consequence: future Ara tools wrap Handoff services.

## ADR-021 — Greenfield rebuild; prototype compatibility is not a product requirement
Decision: do not preserve rejected prototype schema/routes/behavior merely for compatibility.
Reason: repository has no published release and prototype is being replaced before production adoption.
Consequence: migration 001 establishes the new baseline; legacy upload packages are not migrated.

## ADR-022 — Hardened Magic Login updater direction
Decision: semantic versions, GitHub Releases, release ZIP + SHA-256, archive/version validation, safe extraction, backup, migrations, rollback considerations, no published tag rewrite.
Consequence: updater/release spec is mandatory before production release.

## ADR-023 — Local-first development and testing
Decision: Forgejo on Dell is development Git source of truth; Dell hosts local CI/test and Perfex staging. GitHub is public/release mirror. No GitHub Actions.
Consequence: repository must not gain `.github/workflows` for CI.

## ADR-024 — Project completion is not silently automatic by default
Decision: after acceptance, offer/trigger completion according to configured policy and permission; default is explicit staff action.
Reason: project completion may have other business dependencies.

## ADR-025 — Accepted/published records archive instead of destructive delete
Decision: preserve evidence/history.
Consequence: hard delete limited to eligible unpublished drafts.

## ADR-026 — Template edits do not mutate existing Handoffs
Decision: copy/version definitions and snapshot revisions.
Consequence: historical acceptance remains stable.

## ADR-027 — Documenso is optional advanced signature provider
Decision: Handoff owns delivery acceptance; Documenso may own an external envelope when configured.
Consequence: verified adapter maps envelope completion to Handoff acceptance.

## ADR-028 — Verified Receipts may verify certificate, not replace it
Decision: Handoff owns acceptance certificate payload/hash; Verified Receipts can register/verify.
