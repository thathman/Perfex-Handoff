# Perfex Handoff

Perfex Handoff is being rebuilt as a native **project delivery, client review, revision, acceptance, and post-delivery record** for Perfex CRM.

## Current status

**Planning / implementation preparation.**

The repository currently contains an early prototype (module header `1.0.0`) that supports basic client/project/contract association, email sign-off, and a project client tab. That prototype also contains an uploaded ZIP/HTML handoff renderer that has been explicitly rejected and will be removed during the rebuild.

There are currently no published GitHub Releases for this repository. Do not treat prototype behavior as a compatibility contract.

## Target capabilities

Planned v1 direction:
- structured Handoff Builder — no uploaded handoff document;
- Project-first native Perfex workflow;
- Contract integration and Perfex-style acceptance/signature;
- templates, section templates, and acceptance clauses;
- merge fields from Perfex into Handoff and safe Handoff fields back into supported Perfex templates;
- deliverables, resources, documentation, support/warranty, outstanding items;
- explicit client participants;
- immutable revisions and change requests;
- acceptance certificate and audit trail;
- native client portal experience;
- email templates, notifications, cron reminders/expiry;
- REST/API and domain events;
- optional integrations with Magic Login, Vault, Onboarding, Approval Workflow, Chatwoot, Documenso, and the wider Perfex ecosystem;
- hardened updater/release process.

## Important architecture rules

- Perfex remains the business source of truth.
- The native Perfex client portal remains the client experience.
- Handoff does not store credentials or API secrets.
- Perfex Vault owns client-facing credentials; OpenBao owns machine/service secrets.
- Chatwoot owns new support operations.
- Forms owns generic structured collection.
- Onboarding owns onboarding orchestration.
- Optional modules integrate through stable services/events/adapters rather than direct table coupling.
- Development/testing is local-first on Forgejo/Dell; GitHub is the public/release mirror.
- **No GitHub Actions are used for CI/testing.**

## Requirements

Target Perfex requirement will be finalized during implementation against the supported Perfex 3.x test matrix. The current prototype header declares Perfex `3.0.*`.

## Installation

The current `main` branch is a prototype and is **not the planned production architecture**. Do not deploy it as the final Handoff product.

Production installation/update instructions will be published with the first implementation release after migration, updater, local staging, and release-gate testing are complete.

## Product documentation

Start here:
- [Product Specification](docs/product/PRODUCT_SPEC.md)
- [MVP](docs/product/MVP.md)
- [Build Phases](docs/product/BUILD_PHASES.md)
- [Architecture](docs/product/ARCHITECTURE.md)
- [Integrations](docs/product/INTEGRATIONS.md)
- [API](docs/product/API.md)
- [Data Model](docs/product/DATA_MODEL.md)
- [Permissions](docs/product/PERMISSIONS.md)
- [Test Plan](docs/product/TEST_PLAN.md)
- [Decision Log](docs/product/DECISIONS.md)
- [Gap Analysis](docs/product/GAP_ANALYSIS.md)
- [Implementation Tasks](docs/product/IMPLEMENTATION_TASKS.md)
- [Roadmap](docs/product/ROADMAP.md)

Feature specifications live under `specs/`.

## Development status labels

- **Implemented:** existing prototype only; see Gap Analysis.
- **Planned:** implementation-ready product direction in `docs/product/`.
- **Future:** items explicitly placed in the roadmap or advanced feature specs.

Do not advertise planned/future capabilities as already implemented.
