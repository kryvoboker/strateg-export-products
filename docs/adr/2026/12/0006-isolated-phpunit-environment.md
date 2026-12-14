[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0006. Isolated PHPUnit Environment

- **Date:** 2026-12-14
- **Status:** Accepted
- **Decided by:** the developer, 2026-12-14 (SQLite in memory for PHPUnit, `memory_limit` in `phpunit.xml`)
- **Supersedes:** the PHPUnit test database `spme_agent_<n>_test` of [ADR 0005](0005-subagent-orchestration-bindings.md)
- **Related work:** Beads `strateg-export-products-6vt.5` (epic `strateg-export-products-6vt`), OpenSpec change `isolate-phpunit-tests`

## Context

`phpunit.xml` forced only `APP_ENV=testing`. Inside the `php-fpm` container the Docker `env_file` variables sit in `$_SERVER`, which Laravel reads before `$_ENV` and `getenv()`, so the test run used the dev PostgreSQL database and the dev cache, session, queue and mail settings. 25 test files drop and re-create tables such as `shops` and `product_shop` on the default connection in their `setUp()`.

On 2026-12-14 a direct `vendor/bin/phpunit` run of the unchanged suite destroyed the data of the only dev database; it was restored from OpenCart (`strateg-export-products-92e`). ADR 0005 also planned a PostgreSQL test database per agent slot, which keeps the same risk for slot data and needs extra databases.

## Decision

- **Forced environment.** `phpunit.xml` sets `APP_ENV=testing`, `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `QUEUE_CONNECTION=sync` and `MAIL_MAILER=array`, each through `<server>` (wins over the container's `$_SERVER` values) and `<env force="true">` (keeps `$_ENV` and `getenv()` in line). It also sets `memory_limit=512M`: the suite needs about 150 MB and the container allows 128M.
- **Fail-fast guard.** `Tests\TestCase` overrides `setUpTraits()` and, before `RefreshDatabase` or any other database trait and before the test's own `setUp()`, compares the effective config with the isolated values. On a mismatch the test fails with a message naming each wrong setting. The guard reads config only and opens no connection.
- **No stray HTTP.** `Tests\TestCase::setUp()` calls `Http::preventStrayRequests()`; requests made through the Laravel HTTP client must be faked.
- **One explicit exception.** `SingleProductExportToShopOneLiveTest` returns `true` from `requiresLiveServices()`, so the guard and the HTTP block skip it; its own gate (`LIVE_OPENCART_EXPORT_TEST=true`, default connection `pgsql`) still decides whether it runs, and under `phpunit.xml` it skips itself. Any other test run with `phpunit.live.xml` stops at the guard.
- **Agent slots.** PHPUnit in agent slots uses the same in-memory environment. The slot test database `spme_agent_<n>_test` is dropped from ADR 0005; PostgreSQL behavior, Redis locks, the queue, mail and shop exchanges are checked in scenario runs on `spme_agent_<n>` with `run.env`.

## Alternatives Considered

- **`<env force="true">` only:** does not replace values already in `$_SERVER`, so the container's database would still win. Rejected.
- **`.env.testing` only:** Dotenv is immutable; real environment variables win over the file. Rejected.
- **Setting config in `createApplication()`:** works, but hides the test environment in code and runs after service providers may already have resolved connections. Rejected.
- **Guard after `parent::setUp()`:** Laravel runs the database traits inside `parent::setUp()`, so the guard would fire only after `RefreshDatabase` had touched the database. Rejected.
- **PostgreSQL test database per slot (ADR 0005):** checks PostgreSQL-specific SQL in PHPUnit, but a misconfigured run can still reach shared data and each slot needs another database. Replaced by this decision.

## Consequences

- A full run of `php artisan test` or `vendor/bin/phpunit` leaves the dev database, Redis and mail untouched. Verified on 2026-12-14: 161 tests, the dev database had the same 43 tables and row counts before and after.
- Tests that need PostgreSQL-specific SQL cannot run under `phpunit.xml`; such behavior is checked in scenario runs or with the live configuration.
- Tests that read dev data stop checking anything. `ViewProductImportBatchItemsPageTest` now skips itself; rewriting it is tracked in `strateg-export-products-6vt.6`.
- SDK clients that do not use the Laravel HTTP client (OpenAI, Google Sheets, Telegram) are not blocked by `preventStrayRequests()`; tracked in `strateg-export-products-6vt.7`.
- New tests extend `Tests\TestCase`; a test that overrides `setUpTraits()` must call the parent method.
