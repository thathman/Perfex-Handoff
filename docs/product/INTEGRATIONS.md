# Perfex Handoff — Integrations and Dependency Map

## Dependency classes

### Required for MVP
Perfex core: Customers, Contacts, Projects, Contracts, Staff/Roles, Attachments, Client Portal, Email Templates, Notifications, Custom Fields, Cron hooks.

### Optional capability providers
Magic Login, Vault, Forms, Domain & Hosting Manager, Property Monitor, Onboarding, Approval Workflow, Notifications Inbox, Organisation Self-Service, Verified Receipts, Documenso, Chatwoot integration, AI/MCP/Ara.

There are no circular install dependencies. Optional providers are detected through adapters/capabilities.

## Integration matrix

| Provider/Domain | Owner | Handoff consumes/provides | Mode | Contract | Events | Permission | Failure behaviour | Audit | UI |
|---|---|---|---|---|---|---|---|---|---|
| Perfex Projects | Perfex core | project context, status card, activity; Handoff state back to project | sync + events | internal service/hooks | handoff.* | project + handoff perms | Handoff remains readable if project archived/missing | both | project admin/client |
| Perfex Contracts | Perfex core | related contract metadata/signature state; Handoff status/merge fields back | sync | adapter/merge provider | handoff.accepted etc. | contract + handoff perms | show unavailable snapshot if removed | both | contract card + Handoff |
| Customers/Contacts | Perfex core | customer boundary and participant identity | sync | core model adapter | participant events | contact/client perms | invalid participant cannot access | Handoff audit | builder/client |
| Tasks/Milestones | Perfex core | future generate-deliverable helper | sync | adapter | optional | project/task perms | feature disabled | yes if copied | future builder |
| Email Templates | Perfex core | Handoff native templates/merge fields | sync | mail-template classes/provider | n/a | configure perms | queue/dispatch failure visible | yes | settings |
| Notifications | Perfex core | staff/client notifications | async | notification adapter | consumes handoff.* | recipient auth | domain action succeeds; notify retries/logs | yes | inbox/badges |
| Magic Login | Magic Login | secure deep-link authentication | sync | capability adapter | may consume handoff.sent | participant-bound | fallback signed Handoff link | both | email/deep-link |
| Vault | Vault | safe reference/metadata to client access entries/packs | sync + events | Vault service/API, never direct table | vault.* consumed selectively | Vault + Handoff permissions | render "access unavailable"; no cached secret | both | resource block |
| OpenBao | OpenBao/shared infra | none directly in client Handoff; service-secret references prohibited | n/a | none for ordinary Handoff | none | infra-only | not exposed | infra | none |
| Forms | Forms | optional link to a structured collection already owned by Forms | sync/events | Forms service link | form.* optional | Forms + Handoff | link unavailable | provider + Handoff ref | section/resource |
| Domain & Hosting Manager | D/H module | safe domain/hosting metadata, renewal/support dates | sync + events | provider interface | property/domain events | provider + Handoff | cached safe label only | both | specialized block |
| Property Monitor | Property Monitor | safe health/status snapshot/link at delivery | sync | provider | property.* | provider + Handoff | block shows unavailable/stale | both | specialized block |
| Onboarding | Onboarding | Handoff exposes requirement/action/completion check; Onboarding orchestrates | sync + events | onboarding capability contract | handoff.accepted/completed | onboarding + Handoff | onboarding can mark blocked/pending | both | onboarding deep-link |
| Approval Workflow | Approval module | optional internal review gate before ready/send | sync + events | approval subject adapter | approval.* / handoff.ready_requested | approve perms | Handoff stays internal_review | both | Handoff review panel |
| Notifications Inbox | Inbox module | consumes Handoff events/notifications | async | event contract | handoff.* | recipient | inbox failure never blocks Handoff | integration log | global inbox |
| Organisation Self-Service | Org module | authority/contact role mapping for who can accept | sync | identity/authority adapter | org/contact changes | org + Handoff | fallback to explicit Perfex contact permissions | both | participant picker/client |
| Verified Receipts | Receipts module | verifies/registers Handoff certificate hash; Handoff owns certificate payload | async | verification adapter | handoff.certificate.issued | export/verify | certificate still valid locally | both | certificate |
| Documenso | Documenso integration | optional advanced signature envelope | async webhook | adapter + verified webhook runtime | envelope.* | signature/manage perms | Handoff remains pending; retry/visibility | both | acceptance advanced |
| Chatwoot | Chatwoot integration | support CTA and business/project/Handoff context; Chatwoot owns conversation | sync + async event | Chatwoot context adapter | handoff.accepted may create contextual note/message if configured | support perms | show normal support link/fallback | both | post-handoff support |
| AI/MCP/Ara | shared AI/MCP | Handoff exposes permission-aware resources/actions | sync tools + events | Handoff service/tool descriptors | handoff.* | caller-derived | safe error; no bypass | mandatory | native AI |
| Proposals/Estimates/Invoices/Payments/Subscriptions | Perfex core | contextual links only when meaningful; no duplicate state | sync | core adapters | optional | entity perms | unrelated Handoff unaffected | links | project/customer context |

## Ownership rules

1. Handoff owns delivery/acceptance state, not the linked object's state.
2. A linked contract remains authoritative for contract signature/legal content.
3. Vault remains authoritative for human/client secrets.
4. Chatwoot remains authoritative for new support conversations.
5. Onboarding remains authoritative for orchestration.
6. Forms remains authoritative for generic collection/submission workflows.
7. Approval Workflow remains authoritative for approval chains.
8. Verified Receipts may verify Handoff certificate authenticity but does not own Handoff acceptance.
9. Documenso owns external signature envelope state; Handoff maps it to acceptance only after verified completion.
10. AI/MCP never calls Handoff repositories directly.

## Events consumed

Initial optional consumed events:
- `vault.entry.updated`, `vault.entry.revoked`: refresh safe availability metadata.
- `contact.deactivated`: revoke active participant invitations.
- `project.archived`: preserve Handoff, adjust contextual UI.
- `approval.completed` / `approval.rejected`: transition internal review gate when configured.
- Documenso verified envelope events when adapter enabled.

Provider event names must match provider contracts at implementation time; adapters isolate naming changes.

## Events emitted

- `handoff.created`
- `handoff.updated`
- `handoff.ready`
- `handoff.revision.published`
- `handoff.sent`
- `handoff.viewed`
- `handoff.change_requested`
- `handoff.change_request.resolved`
- `handoff.resent`
- `handoff.accepted`
- `handoff.completed`
- `handoff.expired`
- `handoff.revoked`
- `handoff.cancelled`
- `handoff.archived`
- `handoff.certificate.issued`
- `handoff.integration.failed`

## Cross-module review answers

- Another module owns generic forms: use Forms rather than duplicating.
- Another module owns secrets: use Vault/OpenBao; Handoff only references safe metadata.
- Another module owns onboarding: expose Handoff requirements/actions/events.
- Another system owns new support: Chatwoot; Handoff only provides contextual handoff/support entry points.
- Approval chains are reusable platform capability: use Approval Workflow.
- Webhook delivery/retry/dead-letter is reusable platform capability: use shared integration runtime.
- AI actions are reusable platform capability: expose permission-aware Handoff services/tools.
- Handoff must expose API/events because Projects, Onboarding, AI/MCP, Notifications, receipts, and external workflows need them.
- Client portal is mandatory because review/acceptance is a client workflow.
- Primary native homes are Projects and Contracts; Customer context is secondary. Tasks/invoices/properties are linked only when business-relevant.
- Merge fields, notifications, email templates, cron, webhooks, and audit are all required by the lifecycle.
