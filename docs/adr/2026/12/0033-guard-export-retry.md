[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0033. A Retry of Failed Exports Checks the Binding and the Result in the Shop

- **Date:** 2026-12-25
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-fwi`, OpenSpec change `guard-export-retry`

## Context

The three retries of failed exports (batches, selected items, one item) queued every failed item without a check. A product that is not bound to the shop failed again with the same error. An export whose result in the shop is unknown was sent again without a review, which can overwrite changes made in the shop.

Only the stale recovery marked an unknown result. A job timeout, a shop timeout, a server error and a successful answer without a product ID left no mark.

## Decision

- One method of `ProductExportQueueService` holds the retry rule. It reads the current binding instead of the recorded reason, and skips an item with an unknown result unless the user confirms in the dialog that the shop was checked. The confirmation is off by default.
- Each item is locked and queued on its own, so overlapping retries queue it once. Only batches with a queued item become exporting.
- `ProcessProductExportItemJob` sets `remote_outcome_ambiguous` when its last export request may have reached the shop and was not clearly refused. A refusal is a 4xx status, or an `error` in the body without a 5xx status. A `warning` is not a refusal. Nothing was sent when cURL reports error 6 or 7.
- A batch with such an item requires review.
- The job removes tokens from the stored error message and the log. A connection error names the request URL with the API token, and the message is now also shown for the batch.

The cURL error number is read from the start of the exception message. Guzzle 8 removes `getHandlerContext()`, and a changed text only leads to one more confirmation.

## Alternatives Considered

- **Mark every failure after the start of the job:** a missing token or an unbound product would need a confirmation without a reason. Rejected.
- **Show the confirmation only when such items exist:** one more query for each opened dialog, while the result message already names the skipped items. Rejected.

## Consequences

- More batches show that the export requires review.
- Failed items from before this change have no mark and are retried without a confirmation.
- A shop can save the product and still answer with an `error`. This counts as a refusal.
- Retries of updates and deletes do not follow this rule.
- PHPUnit runs on SQLite, which ignores row locks. A change of the locking needs a run of overlapping retries on PostgreSQL.
