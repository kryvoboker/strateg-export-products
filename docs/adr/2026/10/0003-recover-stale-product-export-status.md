# Recover Stale Product Export States

- Date: 2026-10-28
- Status: Accepted

## Context

Product exports could remain in a processing state after their queue job disappeared or reached a terminal failure. A failure while writing diagnostics could also prevent the export item from reaching a persisted failed state. Batch-level export indicators and counters therefore could remain misleading indefinitely.

## Decision

Represent queued work separately from work claimed by a worker. Persist terminal failure state before attempting best-effort logging, and handle Laravel's terminal job failure callback idempotently. Reconcile old queued or processing items against pending, delayed, and reserved database queue jobs under transactional locks. When a stale item has no corresponding queue job, mark it failed and require operator review; never automatically repeat a potentially ambiguous remote export. Recalculate batch status and counters from persisted item records.

Set the worker timeout below the queue `retry_after` value and require the effective stale threshold to exceed the queue retry window and worker timeout with a safety margin. Show queued, active, and review-required export states in the batch interface.

## Alternatives Considered

- Automatically retry missing export jobs: rejected because the remote shop may have accepted a request before the worker disappeared, so retrying could create duplicate remote products.
- Keep a single processing state and repair batches manually: rejected because it leaves stale work indistinguishable from active work and does not prevent logging failures from masking terminal state.
- Mark every timed-out item as an ordinary failure: rejected because a worker lost during a remote request leaves the remote outcome unknown and requires inspection before retry.

## Consequences

- Export items have a distinct queued state and transition to processing only when claimed.
- A scheduled recovery command eventually resolves stale indicators while preserving an audit reason and ambiguous remote outcome.
- Operators must inspect the remote shop before retrying a recovered processing item.
- Focused automated tests cover queue presence, recovery idempotence, and terminal failure persistence. Browser verification of a live normal export and controlled recovery remains an acceptance gate for this change.
