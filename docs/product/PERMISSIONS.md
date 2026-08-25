# Perfex Handoff — Permissions and Security Matrix

## Staff capabilities

| Capability | Purpose |
|---|---|
| `handoff_view` | view authorized Handoffs |
| `handoff_create` | create Handoff |
| `handoff_edit` | edit working draft |
| `handoff_delete_draft` | hard-delete eligible unpublished drafts |
| `handoff_archive` | archive records |
| `handoff_publish` | publish immutable revision |
| `handoff_send` | invite/remind/revoke participants |
| `handoff_review` | resolve client change requests |
| `handoff_acceptance_view` | view acceptance evidence |
| `handoff_complete` | mark Handoff completed / invoke allowed project completion action |
| `handoff_approve` | optional local gate only if Approval Workflow is not configured; otherwise delegated |
| `handoff_manage_templates` | manage templates/sections/clauses |
| `handoff_configure` | settings/integration configuration |
| `handoff_export` | export certificate/report/snapshot |
| `handoff_audit_view` | audit history |
| `handoff_api` | use API subject to endpoint scopes |

There is intentionally no `reveal_sensitive_data` permission because Handoff owns no secrets. Vault handles reveal permissions.

## Context authorization

Having a Handoff capability is necessary but not sufficient.

Staff access must also respect applicable Perfex customer/project restrictions. Admin/superadmin behavior follows Perfex policy but remains audited for acceptance-destructive actions.

## Client contact permissions

A client contact can:
- list/view Handoffs belonging to their own customer only;
- view project-linked Handoff only when they have project permission AND Handoff visibility/participant policy allows it;
- request changes only when an active participant for the current revision and allowed role;
- accept only when active accepter participant and current required revision;
- view accepted certificate according to participant/project/customer visibility policy.

Contact cannot:
- edit Handoff content;
- change participants;
- publish revisions;
- see internal-only sections/audit;
- access Vault secrets through Handoff;
- act for another contact merely by knowing their email.

## Participant authority

MVP:
- explicit contact selection;
- role = reviewer/accepter;
- at least one required accepter.

Future:
- Organisation Self-Service authority adapter may assert role/authority.
- Sequential/multi-party policies use participant records; no schema redesign.

## Security requirements

### CSRF
All browser mutations use Perfex CSRF protection.

### XSS
- Rich text sanitized with an approved allowlist.
- Merge values escaped according to declared output type.
- Never render arbitrary uploaded HTML.
- URLs validated/schemed.
- Client comments escaped on output.

### SQL injection
Use query builder/parameter binding; no concatenated user values.

### File security
- Use native Perfex attachment validation/storage.
- Validate MIME/extension/size through shared policy.
- Authorization checks before every download.
- No raw module upload directory for Handoff packages.

### Invitation links
- cryptographically random token;
- hash only at rest;
- participant/purpose binding;
- expiry;
- revocation;
- rate limiting;
- token rotation on resend where policy requires;
- acceptance idempotency/replay protection.

### Secrets
- no credentials/API keys in Handoff tables, snapshots, rich text, merge fields, logs, API, events, certificates;
- Vault safe references only;
- OpenBao service secrets never exposed to client.

### Audit
Mandatory for:
create, edit significant state, publish, send, remind, revoke, participant change, change-request resolution, acceptance, completion, archive, export, configuration changes, provider failures.

### Sensitive metadata
IP/device metadata is access-restricted and retention-aware. Do not expose it in ordinary client views.

## Authorization tests

Every controller/API action requires:
- positive test;
- no-capability test;
- wrong-customer test;
- wrong-project-contact test;
- deactivated participant test where relevant;
- stale revision test;
- archived/revoked state test.

Security bugs are release blockers.
