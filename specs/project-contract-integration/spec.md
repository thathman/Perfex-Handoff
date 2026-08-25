# Feature Spec — Native Project and Contract Integration

## Goal
Handoff must feel like a built-in Perfex Project completion capability and a natural companion to Contracts.

## Project admin
- Handoff tab/card within Project.
- Status, current revision, required participant state, last activity.
- Create Handoff when absent.
- Open/Preview/Send/Remind when applicable.
- Changes Requested badge/action.
- Accepted summary/certificate.
- Complete Project action after accepted, subject to permission/config; not silently automatic by default.
- Handoff lifecycle events appear in project activity.

## Project client
- Project Delivery card/tab.
- Action-required state is prominent.
- Native review/acceptance.
- Accepted record stays accessible after project completion according to retention.

## Contracts
- Handoff may link one primary contract in MVP.
- Contract admin/client context shows linked Handoff and delivery status when authorized.
- Handoff shows contract subject/status/signature state.
- Supported contract content/template contexts can use safe Handoff merge fields.
- Contract signature remains owned by Perfex Contract.
- Handoff acceptance remains owned by Handoff.

## Tasks/milestones
No automatic generation in MVP, but service extension point permits future "add completed task/milestone as deliverable" without making Task the source of Handoff acceptance.

## Activity
Use Perfex-native project activity APIs/hooks where possible; avoid writing raw notes with fabricated actor IDs.
