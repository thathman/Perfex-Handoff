# Feature Spec — Client Review, Revisions, and Acceptance

## Goal
Provide a native, auditable review cycle rather than a binary send/sign flow.

## Participants
Perfex contact-backed participants:
- reviewer;
- accepter.
MVP requires at least one required accepter. Data model supports multiple participants/sequencing.

## Publish
Publishing validates and creates immutable snapshot:
- content/ordering;
- safe resolved merge values where required;
- deliverables/resources/attachment metadata;
- acceptance clause snapshot/hash;
- schema version/hash.

## Send/access
Send addresses explicit participant records.
Preferred access: native portal session; Magic Login may authenticate deep link.
Fallback: hashed high-entropy participant/purpose-bound token with expiry/revoke/rate limit.

## View
First view recorded once per participant/revision; subsequent views may update last-view metadata without noisy notifications.

## Change requests
Participant may request change:
- overall;
- section;
- deliverable.
Request references immutable revision and stable scope key. Staff resolves/dismisses with audit note. New content requires a new revision.

## Acceptance
Accepter can accept only current eligible revision.
Capture signature/acknowledgement, identity snapshots, clause hash, time, IP/user-agent/correlation.
Duplicate/replay returns existing result; it never inserts duplicate acceptance.

## Certificate
On policy satisfaction issue immutable certificate payload + SHA-256 and PDF through safe renderer/native attachment.
