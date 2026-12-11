[Back to README](../../README.md) · [Documentation index](../README.md) · [Document conventions](../DOCUMENTS.md)

# Architecture Decision Records

Durable decision history. Path pattern: `docs/adr/<YYYY>/<MM>/<NNNN>-<short-title>.md`. The serial `NNNN` increases globally. See [Document conventions](../DOCUMENTS.md#adr-naming).

| ADR                                                                  | Date       | Status   | Decision                                                  |
|----------------------------------------------------------------------|------------|----------|-----------------------------------------------------------|
| [0001](2026/10/0001-canonical-documentation-structure.md)            | 2026-10-22 | Accepted | Canonical documentation structure and single architecture file |
| [0002](2026/10/0002-cache-only-shop-language-data.md)                 | 2026-10-27 | Accepted | Cache shop-language option rows as scalar arrays |
| [0003](2026/10/0003-recover-stale-product-export-status.md)            | 2026-10-28 | Accepted | Recover stale product export states without automatic retries |

## See Also

- [Architecture](../ARCHITECTURE.md) — current module boundaries.
- [Setup and operations](../setup/README.md) — required work sequence.
