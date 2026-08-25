# Acceptance — Optional Ecosystem Integrations

- Uninstalling/absence of any optional provider does not break core Handoff.
- No integration reads another module's DB tables directly.
- Vault integration never caches a revealed secret.
- Magic Login authentication still passes Handoff authorization.
- Onboarding does not duplicate Handoff state and Handoff does not orchestrate onboarding.
- Approval Workflow remains approval source of truth.
- Chatwoot remains conversation source of truth.
- Documenso completion is accepted only through verified webhook/runtime and maps to exact revision.
- AI/MCP calls the same services/permission checks as UI/API.
- Integration failures are auditable and visible without corrupting Handoff.
