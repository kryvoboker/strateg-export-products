[← Deployment](deployment.md) · [Back to README](../README.md) · [API Reference →](api.md)

# Testing

## Policy

Tests for code are mandatory (`~/.agents/AGENTS.md` 4.4). Every change to code comes with automated tests, written and run before the task is reported as done; no separate request is needed:

- **Bug fix:** first a test that reproduces the bug and fails, then the fix.
- **New or changed behavior:** tests that cover it, including edge and error cases.
- **Refactoring:** the existing tests pass before and after; add them first where the code has none.

Run the affected tests, and the full suite when the change is broad, and report the command and the result. Never delete, skip or weaken an existing test without the developer's permission. When an automated test is impossible, say so, verify by other means and state what stays unverified. Changes to documentation only need no tests. In an orchestrated slice the tester writes the tests ([Orchestration](orchestration.md)).

The live shop test is the exception: it runs only with explicit authorization (Verification Limits below).

## Layout

Tests live in `app-code/app/tests/` (PHPUnit through Laravel).

| Suite   | Directory       | Content                                                                         |
|---------|-----------------|---------------------------------------------------------------------------------|
| Unit    | `tests/Unit`    | Services, jobs logic, models, Filament forms and tables, update instructions    |
| Feature | `tests/Feature` | Catalog behavior, Filament pages, jobs, and product imports                     |

Configuration: `phpunit.xml` (and `phpunit.live.xml` with the same suites). Static analysis and style configs sit beside them: `pint.json`, `phpcs.xml`, `phpmd.xml`, `phpstan*.neon`, `psalm*.xml`.

## Running Tests

Run inside the PHP container:

    docker compose -f .docker/dev/docker-compose.yml exec -T dev-strateg-export-products-php-fpm php artisan test --compact

Narrow the run with `--filter=<TestName>` or a file path. Run the smallest relevant test first.

## Static Analysis

PHPStan with Larastan, one config per area ([ADR 0016](adr/2026/12/0016-phpstan-configuration-policy.md)). Run in the PHP container:

    docker compose -f .docker/dev/docker-compose.yml exec -T dev-strateg-export-products-php-fpm vendor/bin/phpstan analyse -c phpstan.local.neon --memory-limit=2G

| Config                        | Paths                                      | Level |
|-------------------------------|--------------------------------------------|-------|
| `phpstan.local.neon`          | `app` (without Filament), `routes`, `config` | 10    |
| `phpstan.local.admin.neon`    | `app/Filament`, `app/Providers/Filament`   | 8     |
| `phpstan.local.tests.neon`    | `tests`                                    | 5     |
| `phpstan.local.database.neon` | `database`                                 | 8     |

- Shared settings are in `phpstan.base.neon`. There is no baseline; every `ignoreErrors` entry needs a written reason.
- Run the configs one after another. Parallel runs can exhaust the container's 64 MB `/dev/shm`, and PHPStan then fails with `SIGBUS`.
- Never run `phpstan dump-parameters`: it prints the container environment, passwords included.

## Verification Limits

- `phpunit.xml` forces an isolated environment (ADR 0006): SQLite in memory as the default connection, `array` cache, session and mail, and the `sync` queue, through `<server>` and `<env force="true">`, so container and agent env files cannot override it. It also sets `memory_limit=512M`; the full suite needs about 150 MB.
- `tests/TestCase.php` checks the effective config before any database trait (`RefreshDatabase`) and before a test's own `setUp()`, and fails the test with the names of the non-isolated settings. It also calls `Http::preventStrayRequests()`: fake every Laravel HTTP request. The OpenAI, Google Sheets and Telegram clients have their own transport, so `TestCase` gives each a blocked one ([ADR 0013](adr/2026/12/0013-block-sdk-clients-in-tests.md)): an unfaked call throws the same `StrayRequestException`. To fake one, after `parent::setUp()` bind `OpenAI\Client` with a mocked Guzzle client, use `Sheets::shouldReceive()`, or call `Longman\TelegramBot\Request::setClient()`.
- PostgreSQL-specific SQL and dev data are not available to tests. A test must create the schema and data it needs.
- `SingleProductExportToShopOneLiveTest` calls a real shop and is the only exception to the guard (`requiresLiveServices()`). It is skipped unless `LIVE_OPENCART_EXPORT_TEST=true` is set and the default connection is `pgsql` with the schema, so it runs only with `phpunit.live.xml`. Never run it without explicit authorization. Any other test run with `phpunit.live.xml` stops at the guard.
- Do not run destructive database commands (`TRUNCATE`, `DROP DATABASE`) to prepare tests.
- Frontend changes are verified by `npm run build` or `npm run dev`, which the developer runs.

## See Also

- [Setup and operations](setup/README.md) — environment and commands.
- [Project rules](RULES.md) — safety rules.
- [Architecture](ARCHITECTURE.md) — modules under test.
- [Orchestration](orchestration.md) — agent environment for subagent worktrees.
