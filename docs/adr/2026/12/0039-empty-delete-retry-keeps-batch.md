[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0039. A Delete Retry That Queues Nothing Keeps the Batch

- **Date:** 2026-12-28
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-n61`, OpenSpec change `keep-batch-on-empty-delete-retry`

## Context

[ADR 0038](0038-error-file-of-sent-updates-and-deletes.md) says that a queue action recalculates the batches it changed. The retry of delete batches recalculated every selected batch.

The calculation is made for batches that were sent. A prepared batch with only new items has no result in it and went to `processing`, although nothing was queued. A bulk delete skips such a batch, so it stayed there. A partly failed prepared batch whose failed rows have no shop went to `failed`, and so did a batch that was not prepared yet.

## Decision

- The retry of delete batches recalculates only the batches in which it queued an item.
- Every other selected batch keeps its status, counters, finish time, last error and error file.

## Alternatives Considered

- **Skip only batches without failed items:** a prepared batch whose failed rows have no shop would still go from partly failed to failed. Rejected.
- **Another default status in the calculation:** the retry would still change the counters, the finish time and the status of a batch it did not touch. Rejected.

## Consequences

- A prepared batch can be deleted in bulk after a retry that found nothing to send.
- A retry that queues nothing no longer corrects a wrong stored result. That was a side effect.
- Batches that are already in progress for this reason are not repaired. Their items can be deleted from the page of the batch.

## See Also

- [Product data workflows](../../../product-data-workflows.md) — what the operator sees.
