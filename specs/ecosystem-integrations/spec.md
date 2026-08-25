# Feature Spec — Optional Perfex Ecosystem Integrations

## Principle
No optional module is required for Handoff core. Integrations use provider interfaces/events/services and preserve ownership.

## Magic Login
Owns authentication convenience. Handoff supplies participant/deep-link context and still authorizes.

## Vault
Owns client-facing secrets/access. Handoff stores a Vault reference plus safe label/type/status. Reveal stays in Vault.

## Forms
Owns generic structured collection. Handoff may link to a Form Request/submission when delivery workflow requires it; change requests remain Handoff domain.

## Domain & Hosting Manager / Property Monitor
Own property/domain/hosting/status data. Handoff can render safe delivery-time metadata blocks and deep links.

## Onboarding
Owns orchestration. Handoff exposes:
- action: open/create/review handoff;
- completion check: required Handoff accepted/completed;
- requirement metadata;
- deep link;
- events.

## Approval Workflow
Owns internal approval chains. Handoff exposes an approvable subject when policy requires internal review before Ready/Send.

## Notifications Inbox
Consumes native notifications/events.

## Organisation Self-Service
May provide authority/contact-role assertions for eligible accepters; explicit Handoff participant mapping remains recorded.

## Verified Receipts
May register/verify Handoff certificate hash. Handoff owns acceptance/certificate content.

## Documenso
Optional advanced e-sign envelope. Verified webhook completion maps to Handoff acceptance through adapter, exact revision/clause hash required.

## Chatwoot
Owns new support conversations. Handoff may show "Get Support" contextual action with customer/project/Handoff identifiers and emit accepted/completed context for configured automations.

## AI/MCP/Ara
Consumes Handoff service through permission-aware tools:
- search/read;
- readiness check;
- draft safe section/deliverable;
- create from template;
- send/remind only with caller permission and confirmation policy;
- resolve/complete where authorized.
AI cannot reveal Vault secrets or bypass acceptance identity.

## OpenBao
No client-facing integration. Handoff never exposes machine/service secrets.
