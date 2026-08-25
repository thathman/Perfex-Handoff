# Perfex Handoff — Notification Matrix

Production notification content uses native Perfex email templates and registered merge fields. Domain services emit events; notification adapters decide channels. Hard-coded email bodies are not allowed except safe emergency/fallback diagnostics that are never client-facing.

| Event | Staff in-app | Staff email | Client in-app | Client email | Webhook/event | Chatwoot | Future push |
|---|---:|---:|---:|---:|---:|---:|---:|
| Handoff ready for internal review | optional | optional | no | no | yes | no | optional |
| Handoff sent | optional sender audit | optional receipt | yes | yes | yes | no | yes |
| Handoff first viewed | yes/optional | optional | no | no | yes | no | optional |
| Reminder due | optional | optional | yes | yes | yes | no | yes |
| Change requested | yes | yes | client confirmation | optional confirmation | yes | optional contextual note | yes |
| Change request resolved | optional | optional | yes | yes if revision not yet sent | yes | no | optional |
| Revision published/resent | yes/optional | optional | yes | yes | yes | no | yes |
| Handoff accepted | yes | yes | yes | yes receipt | yes | optional post-handoff context | yes |
| Handoff completed | yes/optional | optional | yes/optional | optional | yes | optional | optional |
| Invitation expiring | optional | optional | yes | yes | yes | no | optional |
| Invitation expired | yes/optional | optional | yes | optional | yes | no | optional |
| Handoff revoked/cancelled | yes | optional | yes | yes | yes | no | optional |
| Certificate issued | optional | optional | yes | optional receipt/link | yes | no | optional |
| Integration delivery failed | yes admin/owner | optional admin | no | no | internal event | no | no |

## Initial email templates

- `handoff-delivery-request`
- `handoff-reminder`
- `handoff-change-request-received` (staff)
- `handoff-change-request-confirmation` (client, optional)
- `handoff-revision-ready`
- `handoff-accepted-staff`
- `handoff-accepted-client-receipt`
- `handoff-invitation-expiring`
- `handoff-revoked`
- `handoff-certificate-issued` (optional; may be included in acceptance receipt)

## Recipient rules

- Staff recipients are owner/sender/watchers according to configuration and permissions.
- Client recipients are participant contact IDs, not arbitrary email matching.
- If contact email changes, new sends use current email but audit stores send-time snapshot.
- A disabled contact cannot receive new actionable invitations.
- Multiple participants each receive role-appropriate content.
- Do not CC/BCC sensitive business contacts by default.

## Reminder policy

Settings define configurable offsets such as:
- N days after send if not viewed;
- N days after viewed if not accepted/change requested;
- N days before invitation expiry.

Jobs are idempotent by `(participant_id, revision_id, reminder_type, schedule_slot)`. Accepted/revoked/expired participants are skipped.

## Merge-field safety

Email templates may include safe Handoff/project/contract/client metadata. They may never include:
- Vault secret values;
- OpenBao values;
- raw signature binary/data URL;
- private audit IP/device metadata;
- internal-only section content unless template is staff-only and explicitly permitted.

## Failure handling

Notification failure does not roll back a valid domain transition. Failure is logged with correlation ID and retried according to the shared notification/integration runtime. Staff sees actionable failure state when delivery is required.
