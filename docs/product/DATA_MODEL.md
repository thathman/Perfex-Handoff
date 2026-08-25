# Perfex Handoff — Proposed Data Model

Table names use `db_prefix()`; names below omit the prefix.

## 1. `handoffs`

Core working record.

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| handoff_number | VARCHAR(64) UNIQUE | human reference |
| customer_id | INT UNSIGNED NOT NULL | Perfex client userid |
| project_id | INT UNSIGNED NULL | default primary context |
| contract_id | INT UNSIGNED NULL | related Perfex contract |
| template_id | BIGINT UNSIGNED NULL | source template reference |
| title | VARCHAR(191) NOT NULL | |
| summary | MEDIUMTEXT NULL | sanitized rich text |
| status | VARCHAR(32) NOT NULL | lifecycle |
| owner_staff_id | INT UNSIGNED NULL | responsible staff |
| current_revision_id | BIGINT UNSIGNED NULL | published/current review revision |
| support_start_date | DATE NULL | |
| support_end_date | DATE NULL | |
| delivery_due_at | DATETIME NULL | optional |
| sent_at | DATETIME NULL | first/latest semantics documented in service; history in events |
| first_viewed_at | DATETIME NULL | convenience denormalization |
| accepted_at | DATETIME NULL | convenience denormalization |
| completed_at | DATETIME NULL | |
| cancelled_at | DATETIME NULL | |
| archived_at | DATETIME NULL | soft archive |
| created_by | INT UNSIGNED NOT NULL | staff |
| created_at | DATETIME NOT NULL | |
| updated_at | DATETIME NOT NULL | |
| lock_version | INT UNSIGNED NOT NULL DEFAULT 1 | optimistic concurrency |

Indexes: customer_id, project_id, contract_id, status, owner_staff_id, current_revision_id, created_at, updated_at.

## 2. `handoff_sections`

Editable working sections.

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| handoff_id | BIGINT UNSIGNED NOT NULL |
| section_key | VARCHAR(96) NOT NULL |
| section_type | VARCHAR(48) NOT NULL |
| title | VARCHAR(191) NOT NULL |
| body | MEDIUMTEXT NULL |
| sort_order | INT NOT NULL |
| visibility | VARCHAR(24) NOT NULL DEFAULT 'client' |
| required | TINYINT(1) NOT NULL DEFAULT 0 |
| merge_output_allowed | TINYINT(1) NOT NULL DEFAULT 0 |
| config_json | LONGTEXT NULL |
| created_at/updated_at | DATETIME |

Unique `(handoff_id, section_key)`, index `(handoff_id, sort_order)`.

## 3. `handoff_deliverables`

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| handoff_id | BIGINT UNSIGNED NOT NULL |
| section_id | BIGINT UNSIGNED NULL |
| title | VARCHAR(191) NOT NULL |
| deliverable_type | VARCHAR(48) NULL |
| description | MEDIUMTEXT NULL |
| delivery_status | VARCHAR(32) NOT NULL |
| url | VARCHAR(2048) NULL |
| acknowledgment_required | TINYINT(1) NOT NULL DEFAULT 0 |
| sort_order | INT NOT NULL |
| metadata_json | LONGTEXT NULL |
| created_at/updated_at | DATETIME |

Attachments use native Perfex attachment association; no handoff file-path columns.

## 4. `handoff_resources`

Safe references/links.

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| handoff_id | BIGINT UNSIGNED NOT NULL |
| section_id | BIGINT UNSIGNED NULL |
| provider | VARCHAR(64) NULL |
| provider_resource_type | VARCHAR(64) NULL |
| provider_resource_id | VARCHAR(191) NULL |
| label | VARCHAR(191) NOT NULL |
| url | VARCHAR(2048) NULL |
| safe_metadata_json | LONGTEXT NULL |
| sensitivity | VARCHAR(24) NOT NULL DEFAULT 'public_metadata' |
| sort_order | INT NOT NULL |
| created_at/updated_at | DATETIME |

`sensitivity` may never represent raw secret payload. Provider adapters validate allowed metadata.

## 5. `handoff_participants`

Durable participant identity and invitation state.

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| handoff_id | BIGINT UNSIGNED NOT NULL |
| contact_id | INT UNSIGNED NOT NULL |
| role | VARCHAR(24) NOT NULL | reviewer/accepter |
| required | TINYINT(1) NOT NULL DEFAULT 0 |
| sequence_no | INT UNSIGNED NULL |
| status | VARCHAR(32) NOT NULL |
| email_snapshot | VARCHAR(191) NULL |
| invite_token_hash | CHAR(64) NULL |
| token_expires_at | DATETIME NULL |
| invited_at | DATETIME NULL |
| first_viewed_at | DATETIME NULL |
| change_requested_at | DATETIME NULL |
| accepted_at | DATETIME NULL |
| revoked_at | DATETIME NULL |
| created_at/updated_at | DATETIME |

Unique `(handoff_id, contact_id, role)` or equivalent policy. Index token hash, contact_id, status.

## 6. `handoff_revisions`

Immutable published revisions.

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| handoff_id | BIGINT UNSIGNED NOT NULL |
| revision_no | INT UNSIGNED NOT NULL |
| schema_version | INT UNSIGNED NOT NULL |
| snapshot_json | LONGTEXT NOT NULL |
| snapshot_sha256 | CHAR(64) NOT NULL |
| acceptance_clause_id | BIGINT UNSIGNED NULL |
| acceptance_text_snapshot | MEDIUMTEXT NOT NULL |
| acceptance_text_sha256 | CHAR(64) NOT NULL |
| published_by | INT UNSIGNED NOT NULL |
| published_at | DATETIME NOT NULL |
| superseded_at | DATETIME NULL |

Unique `(handoff_id, revision_no)`, unique or indexed snapshot hash.

## 7. `handoff_change_requests`

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| handoff_id | BIGINT UNSIGNED NOT NULL |
| revision_id | BIGINT UNSIGNED NOT NULL |
| participant_id | BIGINT UNSIGNED NOT NULL |
| scope_type | VARCHAR(32) NOT NULL | overall/section/deliverable |
| scope_key | VARCHAR(191) NULL | stable snapshot key, not mutable table id only |
| comment | MEDIUMTEXT NOT NULL |
| status | VARCHAR(24) NOT NULL | open/resolved/dismissed |
| resolution_note | MEDIUMTEXT NULL |
| resolved_by | INT UNSIGNED NULL |
| created_at | DATETIME NOT NULL |
| resolved_at | DATETIME NULL |

## 8. `handoff_acceptances`

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| handoff_id | BIGINT UNSIGNED NOT NULL |
| revision_id | BIGINT UNSIGNED NOT NULL |
| participant_id | BIGINT UNSIGNED NOT NULL |
| contact_id | INT UNSIGNED NOT NULL |
| signer_name | VARCHAR(191) NOT NULL |
| signer_email_snapshot | VARCHAR(191) NOT NULL |
| signature_reference | VARCHAR(255) NULL |
| acceptance_text_sha256 | CHAR(64) NOT NULL |
| ip_address | VARCHAR(64) NULL |
| user_agent | VARCHAR(512) NULL |
| request_id | VARCHAR(64) NULL |
| accepted_at | DATETIME NOT NULL |
| metadata_json | LONGTEXT NULL |

Unique `(revision_id, participant_id)` for MVP acceptance policy.

Signature storage follows approved Perfex/native attachment convention; DB stores reference, not unsafe arbitrary module path.

## 9. `handoff_certificates`

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| handoff_id | BIGINT UNSIGNED NOT NULL |
| revision_id | BIGINT UNSIGNED NOT NULL |
| certificate_number | VARCHAR(96) UNIQUE |
| payload_json | LONGTEXT NOT NULL |
| payload_sha256 | CHAR(64) NOT NULL |
| pdf_attachment_id | BIGINT UNSIGNED NULL |
| verified_receipt_ref | VARCHAR(191) NULL |
| issued_at | DATETIME NOT NULL |
| issued_by | INT UNSIGNED NULL |

One active certificate per accepted revision; regenerated PDF must represent same immutable payload/hash.

## 10. Templates

### `handoff_templates`
id, name, description, status, schema_version, version_no, definition_json or normalized child records, created_by, timestamps, archived_at.

### `handoff_template_sections`
id, template_id, section_key, section_type, title, body, sort_order, required, merge_output_allowed, config_json.

### `handoff_section_templates`
Reusable standalone sections with same section definition fields.

### `handoff_acceptance_clauses`
id, name, body, version_no, active, created_by, timestamps. Handoff revision snapshots clause text/hash.

## 11. `handoff_audit_events`

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| event_uuid | CHAR(36) UNIQUE |
| handoff_id | BIGINT UNSIGNED NULL |
| actor_type | VARCHAR(24) NOT NULL |
| actor_id | VARCHAR(64) NULL |
| action | VARCHAR(96) NOT NULL |
| resource_type | VARCHAR(48) NOT NULL |
| resource_id | VARCHAR(64) NULL |
| previous_state_json | LONGTEXT NULL |
| resulting_state_json | LONGTEXT NULL |
| correlation_id | VARCHAR(64) NULL |
| ip_address | VARCHAR(64) NULL |
| user_agent | VARCHAR(512) NULL |
| created_at | DATETIME NOT NULL |

Audit serializer must redact/suppress secrets and unnecessary personal content.

## 12. Event outbox / idempotency

Prefer shared platform tables/runtime. If unavailable at implementation time:
- `handoff_outbox_events`: event UUID/type/version/payload/status/attempts/available_at/created_at/dispatched_at.
- `handoff_idempotency_keys`: actor namespace/key/request hash/response status/body hash/created/expires.

These are adapter implementation details and should be replaceable by shared platform services.

## Relationships

- handoffs N:1 customer/project/contract.
- handoffs 1:N sections, deliverables, resources, participants, revisions, change requests, acceptances, audit events.
- revision is immutable snapshot of working content.
- acceptance N:1 revision and participant.
- certificate 1:1 accepted revision in ordinary flow.
- templates are copied into Handoff working records.

## Foreign keys

Perfex modules often rely on logical relationships rather than strict DB FKs. Use FK constraints only where consistent with supported Perfex schema/migration behavior. Internal Handoff tables should use real FKs with cascade/restrict rules where safe; cross-Perfex tables use indexed logical relationships and service-level validation.

## Archive/retention

- Draft Handoff may be hard-deleted only before publication if authorized and no audit/legal policy requires retention.
- Published/sent/accepted Handoffs are archived, not deleted.
- Revisions and acceptances are immutable.
- Certificates retained with accepted record.
- Invitation token hashes may be cleared after expiry/acceptance according to retention policy while audit retains non-secret evidence.
- IP/user-agent retention is configurable if compliance requires minimization.

## Migration strategy

The current prototype has no published release and is not a legacy compatibility target. Migration `001` establishes the new domain baseline and deliberately removes/deprecates prototype columns/routes as part of the rebuild.

Subsequent migrations are contiguous (`002`, `003`, ...). If a release requires preserving a slot without schema change, add a deliberate no-op migration with rationale.

No migration may silently copy legacy uploaded HTML/ZIP content into the new structured domain.
