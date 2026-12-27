[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0035. Stopped Updates, Deletes and Imports End as Failed

- **Date:** 2026-12-27
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-ei0`, OpenSpec change `finish-stopped-product-jobs`

## Context

[ADR 0034](0034-finish-stopped-restores.md) closed restores that were stopped by the worker timeout or by the loss of the worker. The jobs of updates, deletes and imports had the same defect: their items or batches stayed in `processing`. A stopped import could also leave a product without its descriptions, images or attributes, and a stopped update could save only one of its two rows.

## Decision

- The five jobs have `failed()`, as in ADR 0034. No request is sent again by itself.
- A stopped update or delete item fails with a message that the result in the shop is unknown, for updates together with the paired export item. A result that was saved before the stop is kept, and the batch is calculated in every case.
- A stopped preparation is closed only while the batch has no `prepare_finished_at`, because `failed()` can run when the operator already works with the batch. An update or delete batch with saved items gets its result from them; without items it fails. In an import the rows without a result become failed and the batch is calculated from its rows.
- Each import row is one transaction: the product, its related data, the row and the queued binding to a shop. A binding that cannot be queued is only logged and does not undo the row.
- The two rows of an update are saved in one transaction. An update or delete item and its queued job are also saved in one transaction, with `beforeCommit()` as in ADR 0034.

## Alternatives Considered

- **A scheduled recovery:** rejected for the reasons in ADR 0034.
- **Delete the incomplete product of a stopped import in `failed()`:** its related data and new catalog entities are hard to find afterwards. Rejected.
- **Keep a failed item when its job cannot be queued, as restores do:** these actions already report the error to the operator in the admin panel. Rejected.

## Consequences

- The consequences of ADR 0034 for the queue connection, the time until a stop is noticed and old stuck batches apply here too.
- A file that always needs more time than the worker timeout fails each time. The operator has to split it.
- A retry of a stopped delete asks the shop for a backup first, so it can fail when the product is already deleted there.
- An unexpected error in one row still stops the whole import (Beads `strateg-export-products-005`).

## See Also

- [Product data workflows](../../../product-data-workflows.md) — what the operator sees.
