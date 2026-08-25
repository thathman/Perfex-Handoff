# Data Model Notes — Client Review/Acceptance

Uses:
- `handoff_participants`
- `handoff_revisions`
- `handoff_change_requests`
- `handoff_acceptances`
- `handoff_certificates`

Key invariants:
1. revision snapshot is append-only;
2. acceptance has unique `(revision_id, participant_id)`;
3. change request always references revision;
4. token hash is never returned by read APIs;
5. accepted certificate payload is derived from immutable revision/acceptance evidence.
