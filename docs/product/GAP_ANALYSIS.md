# Perfex Handoff — Codebase Gap Analysis

Repository baseline inspected: `main` at `9d24d99aeb334707db4b8a4bb61ee122e04ee217`.

Current module header reports version `1.0.0`, but the GitHub repository has no published Releases. There are no open/closed GitHub issues. The codebase contains controllers, one model, module bootstrap/install script, three mail-template classes, client/admin views, and module-local upload/signature files.

## Classification

| Current area | Classification | Decision |
|---|---|---|
| Module bootstrap/hooks | IMPROVE | Keep module registration pattern, rebuild hooks around native Project/Contract/Client integrations and services. |
| Staff capabilities (`view`,`create`) | REPLACE | Expand to full permission matrix and enforce contextual policies. |
| Admin sidebar Handoffs item | KEEP/IMPROVE | Keep as secondary index, but Project is primary workflow home. |
| Project client tab hook | IMPROVE | Keep concept; redesign as native Project Delivery client UX and add admin project integration. |
| Theme-template file copying during `clients_init` | REPLACE | Avoid mutating active theme files on requests; use supported module/client-view hooks/overrides. |
| `handoffs` prototype table | REPLACE | New structured schema; old file/render columns removed. |
| `handoff_signoffs` | REPLACE | New participants/revisions/acceptances model. |
| Direct `install.php` create/alter logic | REFACTOR | Introduce contiguous migrations; activation runs migration baseline. |
| Handoff_model CRUD | REFACTOR | Split persistence and domain services/state machine. |
| Auto-select primary/first active contact | REMOVE | Staff explicitly selects durable participant contact(s). |
| 7-day hashed token idea | IMPROVE | Preserve hashed high-entropy principle; move token to participant/purpose record, configurable expiry/revoke/replay protection, optional Magic Login. |
| Native mail-template classes | KEEP/IMPROVE | Keep Perfex-native mechanism; expand templates/merge provider and notification matrix. |
| Project/contract note on sign | IMPROVE | Replace ad-hoc note insert with native activity/event adapters and richer structured history. |
| ZIP extraction | REMOVE | Rejected architecture. |
| Arbitrary HTML render and token replacement | REMOVE | Rejected architecture/security risk. |
| iframe of extracted HTML | REMOVE | Rejected architecture. |
| Single uploaded handoff file | REMOVE | Rejected product model. |
| Module-local signature PNG storage | REFACTOR | Use approved/native attachment/signature storage conventions with acceptance record. |
| Standalone HTML sign page | REPLACE | Native Perfex client portal review/acceptance; bounded fallback access route only. |
| Client project handoff table | REPLACE | First-class responsive Project Delivery cards/history. |
| Admin create/edit giant simple form | REPLACE | Structured builder with progressive disclosure. |
| Admin plain management table | IMPROVE | Modern searchable/filterable index; secondary to project context. |
| README title-only | REPLACE | Product/status/install/docs README. |
| API | NEW | Versioned REST/service contract. |
| Events/outbox | NEW | Domain events + shared integration runtime adapter. |
| Webhooks | NEW | Register with shared runtime; no bespoke dispatcher. |
| Cron/reminders/expiry | NEW | Idempotent Perfex cron jobs. |
| Audit log | NEW | Immutable Handoff audit plus Perfex project activity. |
| Templates/section templates/clauses | NEW | Core architecture. |
| Revision snapshots | NEW | Core architecture. |
| Change requests | NEW | Core workflow. |
| Acceptance certificate | NEW | Core workflow. |
| Contract contextual integration | NEW | Native contract card/link/merge provider. |
| Admin Project Handoff tab/card | NEW | Primary staff entry point. |
| Magic Login adapter | NEW | Optional. |
| Vault references | NEW | Optional safe metadata/reference. |
| Onboarding/Approval/Notifications adapters | NEW | Optional ecosystem contracts. |
| updater/release handler | NEW | Hardened Magic Login direction. |
| local tests/release gate | NEW | Dell/Forgejo; no GitHub Actions. |

## Existing strengths worth reusing

1. Module is already represented as a normal Perfex module.
2. Existing code recognizes Project/Contract/Client relationships.
3. Email templates already use Perfex native mail-template classes.
4. Token is stored hashed rather than plaintext.
5. Client project contextual visibility concept is directionally correct.
6. Sign-off records already capture timestamp/IP/user agent, which validates the need for acceptance evidence.

## Problems requiring replacement

### Product model
A Handoff is currently one record plus one uploaded file. This cannot represent deliverables, templates, reusable sections, revision-safe review, or cross-module references.

### Security/rendering
ZIPs are extracted into a web-accessible module path and arbitrary HTML is rendered/rewritten. This is removed, not hardened.

### Identity
`send()` selects a contact automatically and uses email snapshot as major signer identity. New design explicitly selects a Perfex contact participant.

### Lifecycle
Current `draft -> sent -> signed` cannot represent review, changes, revisions, revoke/expire/completion.

### Architecture
Business rules live in controller/model methods and are not reusable by API/AI/integrations.

### Release engineering
No migration chain, updater, release handler, checksum validation, or release documentation exists.

## Compatibility conclusion

Do not preserve prototype behavior or invent legacy migration requirements. There is no published release to support and the design is deliberately moving away from the prototype. The rebuild may reset development/staging prototype data after backup. Future releases must then preserve the new v1 schema through contiguous migrations.
