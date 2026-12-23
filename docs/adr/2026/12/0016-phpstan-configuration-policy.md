[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0016. PHPStan Configuration Policy

- **Date:** 2026-12-23
- **Status:** Accepted
- **Related work:** Beads `strateg-export-products-7p0.1` (epic `strateg-export-products-7p0`)

## Context

The epic brings every PHPStan config to zero errors without changing behavior. Measured with PHPStan 2.2.16 and Larastan 3.12.2:

| Config (level)     | Before | With `parseModelCastsMethod` | Also `treatPhpDocTypesAsCertain: false` |
|--------------------|--------|------------------------------|-----------------------------------------|
| app (10)           | 975    | 894                          | 823                                     |
| Filament (8)       | 281    | 262                          | 261                                     |
| tests (5)          | 55     | 39                           | 35                                      |

All 35 models that declare casts use the `casts()` method, which Larastan does not read by default. It took JSON columns such as `options` for strings and reported valid `is_array()` checks as impossible and the code after them as unreachable. Removing that code to satisfy the tool would break it.

The `local` configs only included their `production` counterparts, and all configs shared one result cache file, so a run of one config discarded the cache of another (5.5 s instead of 1.7 s for a repeated run).

## Decision

- `parseModelCastsMethod: true`.
- `treatPhpDocTypesAsCertain: false`: guards that only a PHPDoc type makes redundant stay, because they protect against database and shop API data.
- Levels: app, routes, config 10; Filament 8; tests 5; database 8 (raised from 5, no errors).
- No baseline. An `ignoreErrors` entry needs a written reason.
- One `phpstan.local*.neon` per area plus `phpstan.base.neon`; the `phpstan.production*.neon` files are removed.
- Each config has its own `resultCachePath`.
- The seven Larastan queue checks are on.
- Parallel settings stay at their defaults.

## Alternatives Considered

- **Level 8 for app code:** 271 errors instead of 894 (both with certain PHPDoc types), but `mixed` values are no longer checked. Rejected.
- **A baseline:** hides the debt that the epic removes. Rejected.
- **`checkModelProperties`:** 30 more errors in app and 27 in Filament. Left out of this epic.
- **Smaller parallel jobs:** about 2 s faster, but more workers share the container's 64 MB `/dev/shm`; parallel runs already failed there with `SIGBUS`. Rejected.

## Consequences

- A check that contradicts only a PHPDoc type is no longer reported.
- Run the configs one after another, not in parallel.

## See Also

- [Testing](../../../testing.md) — how to run static analysis.
