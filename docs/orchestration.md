[Back to README](../README.md) · [Documentation index](README.md) · [Testing →](testing.md)

# Orchestration: Strateg Export Products Bindings

Agents that split work into slices and hand them to subagents follow the shared rules in `~/.agents/docs/orchestration.md` (outside this repository): when to orchestrate, the implementer, tester and reviewer roles, task class, model and effort, the plan, branches, briefs, reports and merges. This page holds only what Strateg Export Products binds or adds (shared section 11). Decisions: [ADR 0005](adr/2026/12/0005-subagent-orchestration-bindings.md), [ADR 0008](adr/2026/12/0008-worktree-scripts.md) (worktree scripts), [ADR 0024](adr/2026/12/0024-worktrees-in-claude-directory.md) (worktree location), [ADR 0025](adr/2026/12/0025-silent-slice-worktrees.md) (slice folder, no questions), [ADR 0010](adr/2026/12/0010-agent-network.md) (agent network), [ADR 0011](adr/2026/12/0011-agent-container-script.md) (agent container script), [ADR 0012](adr/2026/12/0012-agent-commit-script.md) (agent commit script), [ADR 0031](adr/2026/12/0031-own-services-per-worktree.md) (own services of a worktree).

> **Prerequisites.** Mailpit, the internal agent network and the worktree scripts are in place. The scripts are described in [Setup](setup/README.md#worktrees).

Placeholders used below:

| Placeholder | Value |
|---|---|
| `<root>` | `/home/kamaz/www/strateg-projects/strateg-export-products` (main checkout) |
| `<id>` | The slice's Beads issue id, for example `strateg-export-products-abc.1` |
| `<n>` | The number of the slice in the round, `1` to `6`; only the product prefix in the shared test shop uses it |
| `<wt>` | `<root>/.claude/worktrees/<id>` (the slice worktree, git-ignored through `.gitignore`); no worktree of this project lives anywhere else |
| `<app>` | `/var/webroot/sites/export-products.strateg.ua` (paths inside the container) |
| `<net>` | `strateg-export-agents-net` (internal Docker network, no internet and no host access) |

## Agents

Agent files are local-only, like all agent instruction files ([ADR 0004](adr/2026/12/0004-local-agent-files-and-root-playground.md)).

| Agent file | Roles | Default model |
|---|---|---|
| `.claude/agents/worktree-worker.md` | implementer, tester | `sonnet` |
| `.claude/agents/worktree-reviewer.md` | reviewer | `sonnet`, never weaker than the implementer |

## Overrides

| Parameter | Strateg Export Products |
|---|---|
| Models | Shared table, plus the risk areas below. |
| Parallel limit | 6 slices, plus one worktree for the orchestrator's post-merge checks. Each running worktree takes about 300 MB of memory. |
| Application code | `app-code/app/app/`, `app-code/app/config/`, `app-code/app/database/`, `app-code/app/routes/`, `app-code/app/resources/` (views, `lang/`, CSS, JS), `app-code/app/bootstrap/`. Everything under `docs/` and `openspec/` is documentation. |
| Test paths | `app-code/app/tests/Unit/` and `app-code/app/tests/Feature/` only. `tests/Feature/ProductImports/SingleProductExportToShopOneLiveTest.php` and `phpunit.live.xml` are never run by an agent. |
| Test commands | The agent container (below) in mode `test`: a single test with `--filter=<TestName>` or a file path, then the whole suite. |
| Scenario checks | The agent container in mode `run`: artisan commands, the queue worker, the scheduler and exchanges with `dev.strateg.ua`, as the brief allows. |
| Checks (every role, on changed files) | Pint `--test` and PHPStan in the agent container, never on the whole project: `main` already has PHPStan errors and Pint issues. |
| Post-merge checks | The shared ones (write-scope diff, whole suite), plus Pint `--test` and PHPStan on every PHP file the branch changed (compared with the same files on `main` before the merge), and the browser check the plan names for admin UI slices. |

### Risk areas and models

These areas hide invariants that have broken before (`docs/patches/`, local-only). A slice that changes their rules is always **complex**, never mechanical.

| Area | Main classes and paths | Model |
|---|---|---|
| Shop binding | `ProductShopBindingService`, `ProductShopBindingQueueService`, `ProcessProductShopBindingJob`, `ProductShop`, `spme_*_shop` writes | `opus` |
| Multilingual fan-out | `Supports/Services/Ai/*`, `Supports/Services/Translations/*`, `Supports/Services/SeoSlug/*`, `ShopLanguage`, `SeoUrl` | `opus` |
| Remote shop API boundary | `Jobs/Traits/InteractsWithShopApi`, token lifecycle, `ProductPayloadBuilderService` | `opus` |
| Backups and restore | `ProductBackupRestoreService`, restore batch and item jobs, `spme_product_backups` | `opus` |
| Migrations that change existing tables or data | `app-code/app/database/migrations/` | `opus` |
| Queue services, batch and item jobs, status bookkeeping, locks, `ProductResourceOptionsService` cache invalidation, import parsing | `*QueueService`, `Process*BatchJob`, `Process*ItemJob`, `ProcessProductImportBatchJob` | `sonnet` at least |

## Never give to an agent (in addition to the shared list)

- Commands against the running stack: `docker compose`, `docker exec`, `make up-dev`/`down-dev`/`build-dev`/`stpt`. The dev containers run the main checkout on the dev database.
- Any database other than the one of the agent's own worktree: the dev database, another worktree's database, the `dev.strateg.ua` database. Never `DROP DATABASE`, `TRUNCATE`, or `migrate:fresh`.
- Any container network other than `<net>`, and any change to the environment or mounts of the agent container.
- The live shop test, `phpunit.live.xml`, `LIVE_OPENCART_EXPORT_TEST`.
- Frontend builds: `npm`, `npx`, `make vite`, `make vite-build` (the developer runs them on the host).
- Edits of `.docker/`, `Makefile`, `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `app-code/httpdocs/`, and the test and lint configs (`phpunit*.xml`, `phpstan*.neon`, `pint.json`, `phpcs.xml`, `phpmd.xml`, `psalm*.xml`).

## Shared files (owner: orchestrator unless the plan names one agent)

- `docs/adr/README.md`, `docs/README.md`, `docs/DOCUMENTS.md`, `docs/supports.md`, `docs/openapi.yaml`, `docs/patches/`, `docs/HANDOFF.md`.
- `.beads/`, `graphify-out/`, `openspec/specs/`, and an OpenSpec change's `proposal.md`, `design.md` and `specs/`.
- `CLAUDE.md` and `.claude/` (local-only).
- `app-code/app/app/Supports/helpers.php`, `app-code/app/routes/console.php`, `app-code/app/config/`, `app-code/app/resources/lang/`, `app-code/app/database/migrations/`: the plan gives each to at most one agent per round.

## Agent environment

Each slice has its own worktree with its own services. The tester and the reviewer of a slice reuse them.

| Service | Per worktree | Shared |
|---|---|---|
| Code | Worktree `<wt>` on branch `task/<id>`, made from `main`; own `vendor/`, `app-code/httpdocs/` and built assets | — |
| PostgreSQL | Container `spme-wt-<id>-db`: a copy of the dev database made by `worktree-up.sh`, for scenario checks. PHPUnit does not use it: `phpunit.xml` forces SQLite in memory (ADR 0006) | — |
| Redis (cache and locks) | Container `spme-wt-<id>-redis` | — |
| Queue | `QUEUE_CONNECTION=database` in the own database; jobs run only when the agent starts a worker | — |
| Scheduler | Runs only when the agent calls `schedule:run`; the dev `cron` container never touches these databases | — |
| Mail | Sender and test recipients `<id>@agents.test` | The project mailpit; agents read their own messages by address through its API |
| Test shop | Only products the agent creates, with model and SKU prefix `AGENT<n>-` | The running `dev.strateg.ua` shop, reached through `<net>` |
| Storage | `<wt>/app-code/storage` | — |
| Network | — | `<net>`: the worktree containers, mailpit and `dev.strateg.ua` only, no internet and no host ports: no production shops, AI providers or Google APIs. The shop is `http://dev-strateg-nginx` there; the name `dev.strateg.ua` does not resolve |

### Rules for the shared test shop

- Agents may export, update, delete and restore only products they created in the current slice (prefix `AGENT<n>-`). They never change products, categories, attributes or settings that already exist on `dev.strateg.ua`.
- Before a round with exchange checks, the orchestrator dumps the `dev.strateg.ua` database with `agent db-dump`. Restoring it is the developer's decision.
- Exchange results are verified through the shop API answers and the worktree database (`spme_product_shop`, batch and item statuses of the worktree), never by reading the `dev.strateg.ua` database.

### Agent container

Agents run PHP tooling only through `worktree-run.sh` ([ADR 0011](adr/2026/12/0011-agent-container-script.md), [ADR 0031](adr/2026/12/0031-own-services-per-worktree.md)), as one bare command line (no `cd`, pipe or variable prefix), by the absolute path of the main checkout:

```bash
<root>/.docker/dev/bin/worktree-run.sh <id> <test|run> <command>
```

It starts a one-off container of the project image with `php` as the entry point, on `<net>`, labelled `spme.worktree=<id>`. The script sets the whole environment and passes no secrets. A new setting in `app-code/app/.env` that changes behaviour must also be added to the script. Agents read their own mail with `agent web-get "http://mailpit.dev.strateg-export-products.com/api/v1/search?query=to:<id>@agents.test"` and never read or delete another address.

| Purpose | Argument | `<command>` |
|---|---|---|
| One test | `test` | `vendor/bin/phpunit --no-progress --do-not-record-test-run-history --colors=never --filter=<TestName>` (or a path under `tests/`) |
| Whole suite | `test` | `vendor/bin/phpunit --no-progress --do-not-record-test-run-history --colors=never` |
| Suite with a JUnit report | `test` | `vendor/bin/phpunit --no-output --do-not-record-test-run-history --log-junit <app>/storage/framework/testing/junit.xml` (read it at `<wt>/app-code/storage/framework/testing/junit.xml`) |
| Migrations of the slice | `run` | `artisan migrate --force` (only the slice's new migrations) |
| Queue | `run` | `artisan queue:work --stop-when-empty --tries=1` |
| Scheduler | `run` | `artisan schedule:run` |
| Other artisan | `run` | Project console commands and `tinker --execute` the brief allows, on the worktree database only |
| Style | `test` | `vendor/bin/pint --test <files relative to app-code/app>` |
| Static analysis | `test` | `vendor/bin/phpstan analyse -c phpstan.local.neon --no-progress --memory-limit=1G --error-format=raw <files relative to app-code/app>` |

Notes:

- The script sets `-d memory_limit=1G`: the suite exceeds the 128 MB limit of `php.ini`.
- The container's `<app>/storage` is `<wt>/app-code/storage` on the host: logs, JUnit reports and other files a command writes there are read there.
- `--no-output` prints nothing, so the result is only the exit code and the JUnit file: `0` passed, `1` failures, `2` at least one test error. Exit code `2` without text is normal while `main` has known failing tests: compare the failed test names in the JUnit file with the baseline run, and report only new ones. Exit code `2` with a message comes from `worktree-run.sh` refusing the call; no test ran. Check that the file's time belongs to this run.
- The isolated test environment is described in [Testing](testing.md#verification-limits). PostgreSQL behavior, Redis locks, the queue, mail and shop exchanges are checked in scenario runs with `run`. Tests still fake AI clients.
- A worker or scheduler run ends with the command; the agent leaves no container running.
- Built assets are a copy from the main checkout. A slice that changes CSS, JS or Vite input needs `make vite-build` by the developer and a browser check after the merge.

### Commits

`.git/worktrees` is read-only inside the Claude Code sandbox, so `git add` and `git commit` fail in a slice worktree. The implementer and the tester commit only through `worktree-commit.sh` ([ADR 0012](adr/2026/12/0012-agent-commit-script.md)), as one bare command line, by the absolute path of the main checkout:

```bash
<root>/.docker/dev/bin/worktree-commit.sh <id> '<message with a Co-Authored-By line>' <file> <file>...
```

Files are relative to the worktree root and named one by one, deleted files too. The script runs outside the sandbox under the same exclusion rule as `worktree-run.sh` and runs no git hooks. Reading (`git -C <wt> status`, `log`, `diff`, `show`) works inside the sandbox.

### Orchestrator setup

```bash
# Per slice, before the implementer starts. Every line is its own bare call.
<root>/.docker/dev/bin/worktree-up.sh <id>   # creates .claude/worktrees/<id> on task/<id> from main when it is missing, copies files, starts PostgreSQL and Redis

# After ACCEPT, one branch at a time, each step alone (shared section 9).
git merge --no-ff task/<id>
# After the post-merge checks passed:
docker stop spme-wt-<id>-db spme-wt-<id>-redis  # a dot in <id> becomes _
docker ps --filter label=spme.worktree=<id>  # must list no container; otherwise wait or report it
agent worktree-remove <id>
git branch -d task/<id>
```

Worktree scripts ([ADR 0008](adr/2026/12/0008-worktree-scripts.md)). `git worktree add` and `remove` fail inside the Claude Code sandbox. The orchestrator therefore creates a worktree with `worktree-up.sh`, which the developer excluded from the sandbox by its absolute path like `worktree-run.sh`, and removes it with `agent worktree-remove`. Nobody creates a worktree of this project by hand or in another folder.

None of these steps needs a question to the developer ([ADR 0025](adr/2026/12/0025-silent-slice-worktrees.md)). When `agent worktree-remove` refuses (uncommitted files, an unmerged branch, a branch without own commits), the orchestrator does not look for another way: it puts the reason and `! .docker/dev/bin/worktree-down.sh <id>` or the printed command in its report and goes on.

| Script | What it does | Refuses |
|---|---|---|
| `worktree-up.sh <id> [base]` | Prepares an existing worktree on any branch, or creates `.claude/worktrees/<id>` on a new branch `task/<id>` from `base` (default `main`) | A name with other characters than lowercase letters, digits, dots and dashes, a missing base branch, a link in place of a folder, an unfinished copy of `vendor/` |
| `worktree-run.sh <id> <test\|run> <command>`, `worktree-run.sh <id> serve` | Runs one PHP command, or the site for a browser, on the code of the worktree; agents and the orchestrator call it themselves | An unregistered or unprepared worktree, services that do not run, a link in place of a folder |
| `worktree-commit.sh <id> <message> <file>...` | Commits the named files on `task/<id>`; the implementer and the tester call it themselves | An unregistered worktree, another branch, a folder, a path outside the worktree, a message without `Co-Authored-By` |
| `worktree-down.sh <id>` | The developer's fallback, run with `!`. Stops leftover agent containers labelled `spme.worktree=<id>`, removes the worktree, deletes `task/<id>` with `git branch -d` | An unregistered worktree, a branch not merged into `main`, a worktree with uncommitted or untracked files (git) |

Before the first slice starts, the orchestrator runs the whole suite on `main` (Post-merge checks below) and appends the result to the parent issue notes, so later failures can be compared with that baseline.

### Post-merge checks on `main`

A worktree of the merged `main` (`worktree-up.sh <parent-id>-check`, then `worktree-run.sh`; its branch has no own commits, so `agent worktree-remove` refuses it and the developer removes it with `worktree-down.sh`): the whole suite, and Pint `--test` and PHPStan on the changed PHP files. Admin UI slices also get a browser check on `dev.strateg-export-products.com` (`AGENTS.md` 11.1) once the `cron` and `php-fpm` containers run the merged code.

## Brief lines (in addition to the shared template)

```text
Isolation: containers spme-wt-<id>-db and spme-wt-<id>-redis (ready), mail <id>@agents.test, product prefix AGENT<n>-
Storage: <wt>/app-code/storage
Allowed scenario commands: <artisan commands, queue, scheduler, exchange with dev.strateg.ua> | tests only
Regression notes to read: docs/patches/<files> | none
Risk area: <area from the table above> | none
```

## Orchestrator duties (in addition to the shared list)

- Preparing each worktree with `worktree-up.sh`, giving each slice its number `<n>`, and stopping its containers before removal.
- The `dev.strateg.ua` database dump before a round with exchange checks.
- The baseline suite run on `main` before the first slice, recorded in the parent issue notes, and quoted in the brief of a slice without an implementer (nobody else gives the reviewer a before-run).
- Reading `docs/patches/` for the plan and naming the relevant notes in each brief (agents cannot see them in a worktree: the folder is local-only).
- Asking the developer for `make vite-build` when a merged slice changed frontend input, then the browser check.
- `docs/supports.md` and `docs/openapi.yaml` updates when merged slices change public Support methods or the outbound contract.

## See Also

- [Testing](testing.md) — suites and verification limits.
- [Architecture](ARCHITECTURE.md) — modules and investigation guides.
- [Document conventions](DOCUMENTS.md) — ADR and artifact rules.
