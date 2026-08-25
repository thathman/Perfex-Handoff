# Perfex Handoff — API Design Contract

## Principles

- Versioned under `/api/v1/handoffs`.
- Transport delegates to the same authorization/domain services used by UI.
- API authentication follows the shared Perfex API layer; Handoff does not invent a separate key store.
- Authorization uses scopes plus staff/contact/resource policy.
- JSON only for API; browser client portal uses native controllers/views.
- Mutating action endpoints support `Idempotency-Key`.
- Responses include `request_id`/`correlation_id`.
- Never return secret values or raw filesystem paths.
- Pagination is cursor or page-based according to the shared API standard; initial contract uses `page`, `per_page` (max 100) if no shared cursor standard is available.

## Suggested scopes

- `handoff:read`
- `handoff:write`
- `handoff:publish`
- `handoff:send`
- `handoff:review`
- `handoff:accept`
- `handoff:manage`
- `handoff:templates:read`
- `handoff:templates:write`
- `handoff:audit:read`
- `handoff:export`

API scope never overrides underlying entity permissions.

## Resources

### List
`GET /api/v1/handoffs`

Filters:
- customer_id
- project_id
- contract_id
- status
- owner_staff_id
- participant_contact_id
- created_from/created_to
- updated_from/updated_to
- search

### Create
`POST /api/v1/handoffs`

Required:
- customer_id
- title

Recommended:
- project_id
- contract_id
- template_id
- owner_staff_id

### Read/update
- `GET /api/v1/handoffs/{id}`
- `PATCH /api/v1/handoffs/{id}`

Updates reject immutable/published snapshot mutation.

### Sections
- `GET /api/v1/handoffs/{id}/sections`
- `POST /api/v1/handoffs/{id}/sections`
- `PATCH /api/v1/handoffs/{id}/sections/{section_id}`
- `DELETE /api/v1/handoffs/{id}/sections/{section_id}`
- `POST /api/v1/handoffs/{id}/sections/reorder`

### Deliverables
Equivalent nested CRUD plus attachment association actions.

### Participants
- `GET /api/v1/handoffs/{id}/participants`
- `POST /api/v1/handoffs/{id}/participants`
- `PATCH /api/v1/handoffs/{id}/participants/{participant_id}`
- `POST /api/v1/handoffs/{id}/participants/{participant_id}/revoke`

### Publish/send
- `POST /api/v1/handoffs/{id}/publish`
- `POST /api/v1/handoffs/{id}/send`
- `POST /api/v1/handoffs/{id}/remind`
- `POST /api/v1/handoffs/{id}/revoke`

### Revisions
- `GET /api/v1/handoffs/{id}/revisions`
- `GET /api/v1/handoffs/{id}/revisions/{revision_id}`

Snapshots are read-only.

### Change requests
- `POST /api/v1/handoffs/{id}/revisions/{revision_id}/change-requests`
- `GET /api/v1/handoffs/{id}/change-requests`
- `POST /api/v1/handoffs/{id}/change-requests/{request_id}/resolve`

### Acceptance
`POST /api/v1/handoffs/{id}/revisions/{revision_id}/accept`

Acceptance request requires authenticated/verified participant context or a valid participant-bound invitation credential. Staff API tokens cannot impersonate a client accepter unless an explicit privileged administrative acceptance workflow is separately designed and audited.

### Certificate
- `GET /api/v1/handoffs/{id}/certificate`
- `GET /api/v1/handoffs/{id}/certificate.pdf` where authorized

### Templates
- `/api/v1/handoff-templates`
- `/api/v1/handoff-section-templates`
- `/api/v1/handoff-acceptance-clauses`

## Example Handoff representation

```json
{
  "id": 41,
  "number": "HO-2026-0041",
  "title": "Website Redesign — Final Handoff",
  "status": "sent",
  "customer": {"id": 9, "name": "Example Ltd"},
  "project": {"id": 77, "name": "Website Redesign"},
  "contract": {"id": 12, "subject": "Website Development Agreement"},
  "current_revision": {"id": 102, "number": 2, "hash": "sha256:..."},
  "participants": [
    {"id": 88, "contact_id": 31, "role": "accepter", "required": true, "status": "viewed"}
  ],
  "support_end_date": "2026-10-31",
  "created_at": "2026-08-25T10:00:00+01:00",
  "updated_at": "2026-08-25T12:00:00+01:00"
}
```

## Validation/error contract

```json
{
  "error": {
    "code": "handoff_invalid_transition",
    "message": "The handoff cannot be sent from its current state.",
    "details": {"current_status": "draft", "required_status": ["ready"]},
    "request_id": "..."
  }
}
```

HTTP:
- 400 malformed request;
- 401 unauthenticated;
- 403 unauthorized;
- 404 not found within caller scope;
- 409 state/idempotency conflict;
- 422 validation;
- 429 rate limited;
- 500 internal failure.

## Idempotency

Required for externally callable:
- publish;
- send/remind;
- revoke;
- change request create;
- accept;
- certificate issue.

Store hash of caller + key + route + normalized request and original response for retention window according to shared API policy.

## Webhooks

Handoff registers event schemas with the shared integration runtime. The shared runtime owns:
- endpoint configuration;
- HMAC/signature secret storage;
- retries/backoff;
- dead-letter;
- replay;
- delivery logs;
- duplicate handling.

Webhook payload includes event ID/version/correlation ID. Consumers deduplicate on `event_id`.

## Rate limiting

Follow shared platform limits. Additional strict limits apply to:
- public invitation token lookups;
- acceptance attempts;
- reminder actions;
- export/certificate generation.

## Versioning

- API path major version `v1`.
- Event payloads include independent `event_version`.
- Revision snapshot includes `schema_version`.
- Additive fields do not require v2; breaking semantics do.
