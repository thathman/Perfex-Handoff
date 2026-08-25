# Contracts — API/Event Envelope

Event envelope:
```json
{
  "event_id": "uuid",
  "event_type": "handoff.accepted",
  "event_version": 1,
  "occurred_at": "ISO-8601",
  "correlation_id": "string",
  "actor": {"type":"contact","id":"31"},
  "resource": {"type":"handoff","id":"41"},
  "customer_id": 9,
  "project_id": 77,
  "contract_id": 12,
  "data": {"revision_id":102,"certificate_id":55}
}
```

Consumers must deduplicate by `event_id`. Payload is safe metadata only.
