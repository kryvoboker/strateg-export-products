[← Document Conventions](../DOCUMENTS.md) · [Back to README](../../README.md) · [Project Rules →](../RULES.md)

# Architecture Decision Records

Durable decision history. Path pattern: `docs/adr/<YYYY>/<MM>/<NNNN>-<short-title>.md`. The serial `NNNN` increases globally. See [Document conventions](../DOCUMENTS.md).

| ADR                                                                  | Date       | Status   | Decision                                                  |
|----------------------------------------------------------------------|------------|----------|-----------------------------------------------------------|
| [0001](2026/10/0001-canonical-documentation-structure.md)            | 2026-10-22 | Accepted | Canonical documentation structure and single architecture file |
| [0002](2026/10/0002-cache-only-shop-language-data.md)                 | 2026-10-27 | Accepted | Cache shop-language option rows as scalar arrays |
| [0003](2026/10/0003-recover-stale-product-export-status.md)            | 2026-10-28 | Accepted | Recover stale product export states without automatic retries |
| [0004](2026/12/0004-local-agent-files-and-root-playground.md)        | 2026-12-11 | Accepted | Local-only agent files, root playground, no AI Factory paths |
| [0005](2026/12/0005-subagent-orchestration-bindings.md)             | 2026-12-14 | Accepted; slots superseded by 0031 | Subagent orchestration bindings and per-slot agent environment |
| [0006](2026/12/0006-isolated-phpunit-environment.md)                | 2026-12-14 | Accepted | PHPUnit runs in a forced in-memory environment behind a fail-fast guard |
| [0007](2026/12/0007-redis-cache-and-lock-store.md)                  | 2026-12-14 | Accepted | Redis as the dev cache and lock store, without persistence |
| [0008](2026/12/0008-worktree-scripts.md)                            | 2026-12-21 | Accepted; location superseded by 0024 | Worktree scripts; every worktree in `.worktrees/` |
| [0009](2026/12/0009-mailpit-dev-mail.md)                            | 2026-12-21 | Accepted | Mailpit as the dev mail catcher, no relay, no persistence |
| [0010](2026/12/0010-agent-network.md)                               | 2026-12-23 | Accepted | Internal agent network without internet or host access |
| [0011](2026/12/0011-agent-container-script.md)                      | 2026-12-23 | Accepted; slots superseded by 0031 | `worktree-run.sh`: one PHP command in the slot agent container |
| [0012](2026/12/0012-agent-commit-script.md)                         | 2026-12-23 | Accepted | `worktree-commit.sh`: agents commit named files on the slice branch |
| [0013](2026/12/0013-block-sdk-clients-in-tests.md)                  | 2026-12-23 | Accepted | `Tests\TestCase` blocks unfaked OpenAI, Google Sheets and Telegram calls |
| [0014](2026/12/0014-private-batch-error-files.md)                   | 2026-12-23 | Accepted | Private batch error files, downloaded in the admin panel |
| [0015](2026/12/0015-root-redirect-to-admin.md)                      | 2026-12-23 | Accepted | `/` redirects to the admin panel; the welcome page is removed |
| [0016](2026/12/0016-phpstan-configuration-policy.md)                | 2026-12-23 | Accepted | PHPStan levels, cast parsing, PHPDoc certainty, no baseline, one config per area |
| [0017](2026/12/0017-source-name-of-copied-catalog-entities.md)      | 2026-12-23 | Accepted | Name order for attributes, brands and manufacturers copied to another shop |
| [0018](2026/12/0018-update-url-source-order.md)                     | 2026-12-23 | Accepted | Product update URL: options, then the shop's update field, then the export field |
| [0019](2026/12/0019-backup-url-shop-column.md)                      | 2026-12-23 | Accepted | Product backup URL: options, then the new shop field `part_api_url_backup_prods` |
| [0020](2026/12/0020-point-product-updates.md)                       | 2026-12-23 | Accepted | Updates change only chosen fields; list changes carry a `replace` or `rows` scope |
| [0021](2026/12/0021-restore-sends-shop-snapshot.md)                 | 2026-12-23 | Accepted | A restore sends the shop's own snapshot text and checksum, not the local product |
| [0022](2026/12/0022-several-backups-per-product-and-shop.md)        | 2026-12-24 | Accepted | A product keeps several backups per shop; the model limit replaces the unique index |
| [0023](2026/12/0023-single-owner-per-topic.md)                      | 2026-12-24 | Accepted | One owning document per topic; self-contained skills |
| [0024](2026/12/0024-worktrees-in-claude-directory.md)              | 2026-12-25 | Accepted; slice folder superseded by 0025 | Every agent worktree in `.claude/worktrees/` |
| [0025](2026/12/0025-silent-slice-worktrees.md)                     | 2026-12-25 | Accepted; slice folder superseded by 0031 | Slice folders in `playground/worktrees/`; agents manage slices without questions |
| [0026](2026/12/0026-false-cell-in-is-active.md)                    | 2026-12-25 | Accepted | A boolean `FALSE` in `Is Active` deactivates the product |
| [0027](2026/12/0027-keep-rows-without-language-on-save.md)        | 2026-12-25 | Accepted | Saving an unbound product keeps its rows without a language |
| [0028](2026/12/0028-show-data-without-language-in-default-tab.md) | 2026-12-25 | Accepted | Data without a language is shown in the default language of the chosen shop |
| [0029](2026/12/0029-file-row-acts-on-named-shop.md)               | 2026-12-25 | Accepted | A file row with `Product Id` and `Shop Id` acts only on that shop or fails |
| [0030](2026/12/0030-isolate-failed-file-rows.md)                  | 2026-12-25 | Accepted | A failed file row leaves no changes and does not fail the other rows |
| [0031](2026/12/0031-own-services-per-worktree.md)               | 2026-12-25 | Accepted | Every worktree has its own PostgreSQL, Redis, files and browser address |
| [0032](2026/12/0032-restore-batch-result-from-items.md)         | 2026-12-25 | Accepted | One service sets the result of a restore batch from its items |
| [0033](2026/12/0033-guard-export-retry.md)                      | 2026-12-25 | Accepted | A retry skips unbound products and asks before it repeats an unknown result |
| [0034](2026/12/0034-finish-stopped-restores.md)                | 2026-12-27 | Accepted | A restore stopped by a timeout or a killed worker ends as failed |
| [0035](2026/12/0035-finish-stopped-product-jobs.md)            | 2026-12-27 | Accepted | Updates, deletes and imports stopped the same way end as failed |
| [0036](2026/12/0036-isolate-failed-import-rows.md)             | 2026-12-27 | Accepted | An unexpected error in one import row fails only that row |
| [0037](2026/12/0037-error-file-of-restore-batches.md)          | 2026-12-28 | Accepted | A failed or partly failed restore batch has a last error and an error file |
| [0038](2026/12/0038-error-file-of-sent-updates-and-deletes.md) | 2026-12-28 | Accepted | Updates and deletes sent to a shop have a last error and an error file |
| [0039](2026/12/0039-empty-delete-retry-keeps-batch.md)         | 2026-12-28 | Accepted | A retry of failed deletes changes only the batches in which it queued an item |
| [0040](2026/12/0040-finish-update-batch-without-items.md)      | 2026-12-28 | Accepted | An update batch for which nothing could be queued ends as failed |
| [0041](2026/12/0041-recognize-file-header-variants.md)         | 2026-12-28 | Accepted | Update and delete files recognize the usual spellings of a column header |
| [0042](2026/12/0042-recognize-import-header-variants.md)       | 2026-12-28 | Accepted | Import files use the same header rule as update and delete files |
| [0043](2026/12/0043-import-real-number-values.md)              | 2026-12-29 | Accepted | Imports read real cell values and complete numbers in text; an unreadable number fails its row |
| [0044](2026/12/0044-send-every-update-file-row.md)             | 2026-12-29 | Accepted | Every row of an update file is an update of its own, also for the same product |
| [0045](2026/12/0045-read-complete-update-numbers.md)           | 2026-12-29 | Accepted | Update files read complete numbers in text by the import rule; an unreadable number fails its row |
| [0046](2026/12/0046-choose-update-language-and-image.md)       | 2026-12-29 | Accepted | An update can name one language and one image; a file row without a language code changes the default language |
| [0047](2026/12/0047-import-categories-of-the-manual-form.md)  | 2026-12-29 | Accepted | The categories of the manual import form reach the product; a row that would lose data is an error |
| [0048](2026/12/0048-reuse-equal-shop-catalog-records.md)  | 2026-12-29 | Accepted | A binding uses the equal categories, attributes, manufacturers and brands of the shop instead of adding new ones |
| [0049](2026/12/0049-keep-several-prices-of-a-group.md)   | 2026-12-30 | Accepted | A product keeps several discounts and specials of a customer group; an empty end date means no time limit |
| [0050](2026/12/0050-keep-the-languages-of-an-import.md)  | 2026-12-30 | Accepted | An import stores each text in the language that its row names; the manual form has a shop field |
| [0051](2026/12/0051-link-import-rows-by-product-id.md)  | 2026-12-30 | Accepted | An import file with `Product Id` in its lists links the rows by it, others by row number; rows without a product are reported |
| [0052](2026/12/0052-check-update-file-rows.md)  | 2026-12-30 | Accepted | An update file stays linked by row number; a row that names another product fails, and rows without a product are reported |
| [0053](2026/12/0053-restore-price-dates.md)  | 2026-12-30 | Accepted | A local restore converts the UTC dates of discounts and specials in a backup to the application time zone |

## See Also

- [Architecture](../ARCHITECTURE.md) — current module boundaries.
- [Setup and operations](../setup/README.md) — environment and tool checks.
