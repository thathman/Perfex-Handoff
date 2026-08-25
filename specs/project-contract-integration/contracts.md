# Contracts — Project/Contract Integration Service Contract

`HandoffContextService::forProject(projectId, actor)` returns safe Handoff summaries.
`HandoffContextService::forContract(contractId, actor)` returns safe linked Handoff summaries.
`HandoffProjectActions::createFromProject(projectId, templateId?, actor)`
`HandoffProjectActions::completeProjectAfterAcceptance(handoffId, actor)`

No caller receives raw table objects. Responses contain IDs, safe labels, status, URLs generated through authorized route helpers, revision/acceptance summaries, and action capabilities.
