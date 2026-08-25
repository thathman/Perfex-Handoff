# Feature Spec — Structured Handoff Builder

## Purpose
Replace the rejected single-file upload model with a structured, native Perfex builder.

## Scope
A Handoff working copy contains ordered sections, deliverables, resources, support dates, participants, and acceptance settings.

### Required section/block types for MVP
- rich_text
- deliverables
- resources_links
- documentation
- support_warranty
- client_responsibilities
- outstanding_items
- acceptance

The UI may present domain-specific friendly names while persistence uses stable types.

## Behavior
- Create from Project preselects customer/project and offers valid related contract.
- Customer cannot be changed to one inconsistent with project without clearing/revalidating context.
- Contract picker only shows compatible records.
- Sections have stable `section_key`, title, type, order, visibility, required flag, merge-output flag.
- Deliverables have title, description, status, optional safe URL, attachments, acknowledgement flag.
- Resources may reference providers such as Vault but only persist safe metadata/reference IDs.
- Builder autosave is optional; optimistic concurrency is required.
- Preview uses the same client renderer and resolved safe context as published review, marked as preview.
- Readiness validation reports missing recipients/acceptance/content clearly.

## Templates
Three reusable concepts:
1. Handoff Template: full structure/defaults.
2. Section Template: reusable section.
3. Acceptance Clause: reusable acceptance text.

Applying a template copies/version-pins definitions. Editing a template later does not mutate the Handoff.

## Merge fields
Rich text uses `HandoffMergeFieldService`, with a picker grouped by Company, Customer, Contact, Project, Contract, Staff, Handoff, Custom Fields, Optional Providers.
Provider declares escaping/sensitivity/destination. Unknown/unavailable tags render a safe unresolved-state warning to staff before publish.

## Non-goals
- generic form builder;
- secret store;
- arbitrary HTML editor;
- uploaded handoff document;
- conditional workflow designer in MVP.
