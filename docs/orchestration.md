[Back to README](../README.md) · [Documentation index](README.md) · [Testing →](testing.md)

# Orchestration: Strateg Export Products Bindings

Agents that split work into slices and hand them to subagents follow the shared rules in `~/.agents/docs/orchestration.md` (outside this repository): when to orchestrate, the implementer, tester and reviewer roles, task class, model and effort, the plan, branches, briefs, reports and merges. This page holds only what Strateg Export Products binds or adds (shared section 11). Decisions: [ADR 0005](adr/2026/12/0005-subagent-orchestration-bindings.md), [ADR 0008](adr/2026/12/0008-worktree-scripts.md) (worktree scripts), [ADR 0024](adr/2026/12/0024-worktrees-in-claude-directory.md) (worktree location), [ADR 0025](adr/2026/12/0025-silent-slice-worktrees.md) (slice folder, no questions), [ADR 0010](adr/2026/12/0010-agent-network.md) (agent network), [ADR 0011](adr/2026/12/0011-agent-container-script.md) (agent container script), [ADR 0012](adr/2026/12/0012-agent-commit-script.md) (agent commit script).

> **Prerequisites.** The Redis cache, mailpit, the internal agent network, the `spme_agent` role with its template database and the worktree scripts are in place (Beads epic `strateg-export-products-6vt`). Before a round, the orchestrator checks that the database of every slot it needs exists (Orchestrator setup below).

Placeholders used below:

| Placeholder | Value |
|---|---|
| `<root>` | `/home/kamaz/www/strateg-projects/strateg-export-products` (main checkout) |
| `<id>` | The slice's Beads issue id, for example `strateg-export-products-abc.1` |
| `<n>` | The slot, `1` to `6` for agents (one per running slice), `7` for the orchestrator |
| `<wt>` | `<root>/.claude/worktrees/<id>` (the slice worktree, git-ignored through `.gitignore`); no worktree of this project lives anywhere else |
| `<work>` | `<root>/playground/worktrees/<id>` (the slice folder: `test.env`, `run.env`, `storage/`; disposable, git-ignored with `playground/`) |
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
| Parallel limit | 6: slots `1`–`6` are for agents, slot `7` is reserved for the orchestrator's post-merge checks (Redis has databases `0`–`15`; `0` and `1` belong to the dev stack). |
| Application code | `app-code/app/app/`, `app-code/app/config/`, `app-code/app/database/`, `app-code/app/routes/`, `app-code/app/resources/` (views, `lang/`, CSS, JS), `app-code/app/bootstrap/`. Everything under `docs/` and `openspec/` is documentation. |
| Test paths | `app-code/app/tests/Unit/` and `app-code/app/tests/Feature/` only. `tests/Feature/ProductImports/SingleProductExportToShopOneLiveTest.php` and `phpunit.live.xml` are never run by an agent. |
| Test commands | The agent container (below) with the test environment: a single test with `--filter=<TestName>` or a file path, then the whole suite. |
| Scenario checks | The agent container with the run environment: artisan commands, the queue worker, the scheduler and exchanges with `dev.strateg.ua`, as the brief allows. |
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
- Any database other than the agent's own slot database: the dev database, `spme_agent_template`, another agent's slot, the `dev.strateg.ua` database. Never `DROP DATABASE`, `TRUNCATE`, or `migrate:fresh`.
- Any container network other than `<net>`, and any change to the env files or mounts of the agent container.
- The live shop test, `phpunit.live.xml`, `LIVE_OPENCART_EXPORT_TEST`.
- Frontend builds: `npm`, `npx`, `make vite`, `make vite-build` (the developer runs them on the host).
- Edits of `.docker/`, `Makefile`, `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `app-code/httpdocs/`, and the test and lint configs (`phpunit*.xml`, `phpstan*.neon`, `pint.json`, `phpcs.xml`, `phpmd.xml`, `psalm*.xml`).

## Shared files (owner: orchestrator unless the plan names one agent)

- `docs/adr/README.md`, `docs/README.md`, `docs/DOCUMENTS.md`, `docs/supports.md`, `docs/openapi.yaml`, `docs/patches/`, `docs/HANDOFF.md`.
- `.beads/`, `graphify-out/`, `openspec/specs/`, and an OpenSpec change's `proposal.md`, `design.md` and `specs/`.
- `CLAUDE.md` and `.claude/` (local-only).
- `app-code/app/app/Supports/helpers.php`, `app-code/app/routes/console.php`, `app-code/app/config/`, `app-code/app/resources/lang/`, `app-code/app/database/migrations/`: the plan gives each to at most one agent per round.

## Agent environment

Each running slice gets one slot `<n>`. Nothing in a slot is shared with another slot; the tester and the reviewer of a slice reuse the implementer's slot, worktree and storage.

| Service | Per slot `<n>` | Shared by all slots |
|---|---|---|
| Code | Worktree `<wt>` on branch `task/<id>`, made from `main` | `vendor/` and `app-code/httpdocs/` of the main checkout, read-only |
| PostgreSQL | `spme_agent_<n>`: a copy of the dev database (from `spme_agent_template`) for scenario checks. PHPUnit uses no slot database: `phpunit.xml` forces SQLite in memory (ADR 0006) | The PostgreSQL server `dev-strateg-export-products-postgresql`, role `spme_agent` |
| Redis (cache and locks) | Database `2n` (default connection) and `2n+1` (cache), prefix `spme_agent_<n>_` | The project Redis server; databases `0` and `1` belong to the dev stack |
| Queue | `QUEUE_CONNECTION=database` in the slot's own database; jobs run only when the agent starts a worker | — |
| Scheduler | Runs only when the agent calls `schedule:run`; the dev `cron` container never touches slot databases | — |
| Mail | Sender and test recipients `agent-<n>@agents.test` | The project mailpit; agents read their own messages by address through its API |
| Test shop | Only products the agent creates, with model and SKU prefix `AGENT<n>-` | The running `dev.strateg.ua` shop, reached through `<net>` |
| Storage | `<work>/storage` | — |
| Network | — | `<net>`: PostgreSQL, Redis, mailpit and `dev.strateg.ua` only, no internet and no host ports: no production shops, AI providers or Google APIs. The shop is `http://dev-strateg-nginx` there; the name `dev.strateg.ua` does not resolve |

### Rules for the shared test shop

- Agents may export, update, delete and restore only products they created in the current slice (prefix `AGENT<n>-`). They never change products, categories, attributes or settings that already exist on `dev.strateg.ua`.
- Before a round with exchange checks, the orchestrator dumps the `dev.strateg.ua` database with `agent db-dump`. Restoring it is the developer's decision.
- Exchange results are verified through the shop API answers and the slot database (`spme_product_shop`, batch and item statuses), never by reading the `dev.strateg.ua` database.

### Environment files

Every setting of agent worktrees lives inside the project, never in the home directory or a session scratchpad: secrets in `<root>/.docker/dev/env/agents/` (git-ignored, and agents' Read and Edit rules deny `env/`), slice files in `<work>` under `<root>/playground/worktrees/`.

| File | Content | Owner |
|---|---|---|
| `<root>/.docker/dev/env/agents/agent-db.env` | `DB_USERNAME`, `DB_PASSWORD` of the role `spme_agent` | The developer; agents pass it with `--env-file` and never read or print it |
| `<root>/.docker/dev/env/agents/agent-redis-<n>.env` | `REDIS_USERNAME=spme_agent_<n>`, `REDIS_PASSWORD` of the slot's Redis user | The developer; the same rules |
| `<work>/test.env` | Test environment: `APP_ENV=testing`; `phpunit.xml` overrides the database, cache, session, queue and mail settings (ADR 0006) | Orchestrator |
| `<work>/run.env` | Run environment: `APP_ENV=local`, slot copy database | Orchestrator |

Both slot files contain (the differences are marked):

```text
APP_ENV=testing                     # run.env: APP_ENV=local
APP_KEY=base64:<throwaway key, one per slot>
APP_DEBUG=true
APP_URL=http://dev.strateg-export-products.com
APP_LOCALE=uk
APP_ALLOWED_LOCALES=en,uk
APP_TIMEZONE=Europe/Kyiv
ALLOWED_OPENCART_PROJECTS_TYPES=opencart 3,opencart 4
AI_TRANSLATION_ENABLED=false
FILESYSTEM_DISK=public
LOG_STACK=daily
SHEETS_PATH=sheets
DEFAULT_PRODUCT_NO_IMAGE_PATH=images/no-image.png
DB_CONNECTION=pgsql
DB_HOST=dev-strateg-export-products-postgresql
DB_PORT=5432
DB_DATABASE=spme_agent_<n>          # PHPUnit replaces it with SQLite in memory; worktree-run.sh checks the slot
DB_PREFIX=spme_                     # without it artisan migrate creates a second, unprefixed set of tables
CACHE_STORE=redis
CACHE_PREFIX=spme_agent_<n>_
REDIS_HOST=dev-strateg-export-products-redis
REDIS_PREFIX=spme_agent_<n>_        # the slot's Redis user may touch only these keys
REDIS_DB=<2n>
REDIS_CACHE_DB=<2n+1>
QUEUE_CONNECTION=database
SESSION_DRIVER=database
MAIL_MAILER=smtp
MAIL_HOST=dev-strateg-export-products-mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS=agent-<n>@agents.test
OPEN_AI_API_KEY=
NEW_STORAGE_PATH=/var/webroot/sites/export-products.strateg.ua/storage
NEW_PUBLIC_PATH=/var/webroot/sites/export-products.strateg.ua/httpdocs
```

Mailpit is described in [ADR 0009](adr/2026/12/0009-mailpit-dev-mail.md); a slot reads its own mail with `agent web-get "http://mailpit.dev.strateg-export-products.com/api/v1/search?query=to:agent-<n>@agents.test"` (the command guard blocks `curl` to the container name) and never reads or deletes another address. Redis is described in [ADR 0007](adr/2026/12/0007-redis-cache-and-lock-store.md). Each slot has its own Redis user `spme_agent_<n>` (`.docker/dev/redis/redis.conf.example`): it reaches only keys that start with `spme_agent_<n>_` and is refused `FLUSHDB`, `FLUSHALL`, `KEYS`, `CONFIG` and the other `@dangerous` commands, so `cache:clear` fails in a slot.

### One-time setup (developer)

Write every value in the agent env files without quotes (`DB_PASSWORD=abc`, not `DB_PASSWORD="abc"`): `docker --env-file` keeps quotes as part of the value, while a shell `.` removes them, so a quoted password set through the shell never matches.

1. Role: `CREATE ROLE spme_agent LOGIN PASSWORD '<password>'` in `psql` of `dev-strateg-export-products-postgresql`, and `agent-db.env` with mode `600`.
2. Redis users: the `spme_agent_<n>` lines of `redis.conf.example` with real passwords in `redis.conf`, a Redis restart, and `agent-redis-<n>.env` with mode `600`.
3. Template: the orchestrator dumps the dev database (`agent db-dump strateg-export-products`). The developer creates `spme_agent_template` owned by `spme_agent` and loads the dump as `spme_agent`, so every object belongs to that role (the gateway runs every statement in a transaction, where `CREATE DATABASE` fails):
   `docker exec -i dev-strateg-export-products-postgresql psql -v ON_ERROR_STOP=1 -U spme_agent -d spme_agent_template < <dump.sql>`
4. The developer makes the template safe: every `spme_shops` row points to `dev.strateg.ua` (`http://dev-strateg-nginx`) or is disabled (`UPDATE spme_shops SET is_active = false WHERE id = <id>`). AI keys live only in env files, never in the database.

### Agent container

Agents run PHP tooling only through `worktree-run.sh` ([ADR 0011](adr/2026/12/0011-agent-container-script.md)), as one bare command line (no `cd`, pipe or variable prefix), by the absolute path of the main checkout:

```bash
<root>/.docker/dev/bin/worktree-run.sh <id> <n> <test|run> <command>
```

It starts a one-off container of the project image with `php` as the entry point, on `<net>`, named `spme-agent-<n>` and labelled `spme.worktree=<id>`. The third argument picks `<work>/test.env` or `<work>/run.env`; the two secret env files of the slot are added by the script. The worktree's `app-code/app` and `<work>/storage` are writable; `vendor/`, `app-code/httpdocs/` and `php.ini` come from the main checkout read-only. A slot runs one command at a time: a second call fails with a container name conflict until the first ends.

The script needs Docker, so it runs outside the Claude Code sandbox: the developer excludes it in `.claude/settings.local.json` by its absolute path only. A relative path would also match the copy in a worktree, which agents can edit.

| Purpose | Argument | `<command>` |
|---|---|---|
| One test | `test` | `vendor/bin/phpunit --no-progress --do-not-record-test-run-history --colors=never --filter=<TestName>` (or a path under `tests/`) |
| Whole suite | `test` | `vendor/bin/phpunit --no-progress --do-not-record-test-run-history --colors=never` |
| Suite with a JUnit report | `test` | `vendor/bin/phpunit --no-output --do-not-record-test-run-history --log-junit <app>/storage/framework/testing/junit.xml` (read it at `<work>/storage/framework/testing/junit.xml`) |
| Migrations of the slice | `run` | `artisan migrate --force` (only the slice's new migrations) |
| Queue | `run` | `artisan queue:work --stop-when-empty --tries=1` |
| Scheduler | `run` | `artisan schedule:run` |
| Other artisan | `run` | Project console commands and `tinker --execute` the brief allows, on the slot database only |
| Style | `test` | `vendor/bin/pint --test <files relative to app-code/app>` |
| Static analysis | `test` | `vendor/bin/phpstan analyse -c phpstan.local.neon --no-progress --memory-limit=1G --error-format=raw <files relative to app-code/app>` |

Notes:

- The script sets `-d memory_limit=1G`: the suite exceeds the 128 MB limit of `php.ini`.
- The container's `<app>/storage` is `<work>/storage` on the host, not `app-code/storage` of the worktree or the main checkout: logs, JUnit reports and other files a command writes there are read from `<work>/storage`.
- `--no-output` prints nothing, so the result is only the exit code and the JUnit file: `0` passed, `1` failures, `2` at least one test error. Exit code `2` without text is normal while `main` has known failing tests: compare the failed test names in the JUnit file with the baseline run, and report only new ones. Exit code `2` with a message comes from `worktree-run.sh` refusing the call; no test ran. Check that the file's time belongs to this run.
- The isolated test environment is described in [Testing](testing.md#verification-limits). PostgreSQL behavior, Redis locks, the queue, mail and shop exchanges are checked in scenario runs with `run.env`. Tests still fake AI clients.
- A worker or scheduler run ends with the command; the agent leaves no container running.
- Built assets come from the main checkout. A slice that changes CSS, JS or Vite input needs `make vite-build` by the developer and a browser check after the merge.

### Commits

`.git/worktrees` is read-only inside the Claude Code sandbox, so `git add` and `git commit` fail in a slice worktree. The implementer and the tester commit only through `worktree-commit.sh` ([ADR 0012](adr/2026/12/0012-agent-commit-script.md)), as one bare command line, by the absolute path of the main checkout:

```bash
<root>/.docker/dev/bin/worktree-commit.sh <id> '<message with a Co-Authored-By line>' <file> <file>...
```

Files are relative to the worktree root and named one by one, deleted files too. The script runs outside the sandbox under the same exclusion rule as `worktree-run.sh` and runs no git hooks. Reading (`git -C <wt> status`, `log`, `diff`, `show`) works inside the sandbox.

### Orchestrator setup

```bash
# Per slice, before the implementer starts. Every line is its own bare call.
<root>/.docker/dev/bin/worktree-up.sh <id>   # .claude/worktrees/<id> on task/<id> from main
mkdir -p <work>/storage/framework/cache/data <work>/storage/framework/views \
  <work>/storage/framework/sessions <work>/storage/framework/testing \
  <work>/storage/logs <work>/storage/app/public <work>/storage/app/private
# Write <work>/test.env and <work>/run.env for slot <n> (template above, fresh APP_KEY).
# Slot database, unless it already exists from an earlier round:
agent db-confirm strateg-export-products "CREATE DATABASE spme_agent_<n> TEMPLATE spme_agent_template OWNER spme_agent"

# After ACCEPT, one branch at a time, each step alone (shared section 9).
git merge --no-ff task/<id>
# After the post-merge checks passed:
docker ps --filter label=spme.worktree=<id>  # must list no container; otherwise wait or report it
agent worktree-remove <id>
git branch -d task/<id>
agent clean-scratch playground/worktrees/<id>
```

Worktree scripts ([ADR 0008](adr/2026/12/0008-worktree-scripts.md)). `git worktree add` and `remove` fail inside the Claude Code sandbox. The orchestrator therefore creates a worktree with `worktree-up.sh`, which the developer excluded from the sandbox by its absolute path like `worktree-run.sh`, and removes it with `agent worktree-remove`. Nobody creates a worktree of this project by hand or in another folder.

None of these steps needs a question to the developer ([ADR 0025](adr/2026/12/0025-silent-slice-worktrees.md)). When `agent worktree-remove` refuses (uncommitted files, an unmerged branch, a branch without own commits), the orchestrator does not look for another way: it puts the reason and `! .docker/dev/bin/worktree-down.sh <id>` or the printed command in its report and goes on.

| Script | What it does | Refuses |
|---|---|---|
| `worktree-up.sh <id> [base]` | Creates `.claude/worktrees/<id>` on a new branch `task/<id>` from `base` (default `main`) | An id that is not a Beads id (lowercase letters, digits, dots, dashes), an existing `.claude/worktrees/<id>`, a missing base branch, `.claude/worktrees` that is or goes through a link |
| `worktree-run.sh <id> <n> <test\|run> <command>` | Runs one PHP command in the agent container of the slice (Agent container above); agents and the orchestrator call it themselves | An unregistered worktree, a slot other than `1`–`7`, a missing env file, storage folder or network, an env file of another slot, a link in place of the app folder, storage or env file |
| `worktree-commit.sh <id> <message> <file>...` | Commits the named files on `task/<id>`; the implementer and the tester call it themselves | An unregistered worktree, another branch, a folder, a path outside the worktree, a message without `Co-Authored-By` |
| `worktree-down.sh <id>` | The developer's fallback, run with `!`. Stops leftover agent containers labelled `spme.worktree=<id>`, removes the worktree, deletes `task/<id>` with `git branch -d` | An unregistered worktree, a branch not merged into `main`, a worktree with uncommitted or untracked files (git) |

A slot database that a finished slice changed is recreated before the slot is reused. Agents and the orchestrator never run `DROP DATABASE` (project rule): the orchestrator gives the developer the exact drop commands. The Redis databases of the slot are cleared by the developer the same way.

Before the first slice starts, the orchestrator runs the whole suite on `main` (Post-merge checks below) and appends the result to the parent issue notes, so later failures can be compared with that baseline.

### Post-merge checks on `main`

A worktree of the merged `main` with slot `7` (`worktree-up.sh <parent-id>-check`, its slot files, then `worktree-run.sh`; its branch has no own commits, so `agent worktree-remove` refuses it and the developer removes it with `worktree-down.sh`): the whole suite, and Pint `--test` and PHPStan on the changed PHP files. Admin UI slices also get a browser check on `dev.strateg-export-products.com` (`AGENTS.md` 11.1) once the `cron` and `php-fpm` containers run the merged code.

## Brief lines (in addition to the shared template)

```text
Slot: <n> (database spme_agent_<n>, Redis DB <2n>/<2n+1>, mail agent-<n>@agents.test, product prefix AGENT<n>-)
Env files: <work>/test.env, <work>/run.env, <root>/.docker/dev/env/agents/agent-db.env, <root>/.docker/dev/env/agents/agent-redis-<n>.env
Storage: <work>/storage
Allowed scenario commands: <artisan commands, queue, scheduler, exchange with dev.strateg.ua> | tests only
Regression notes to read: docs/patches/<files> | none
Risk area: <area from the table above> | none
```

## Orchestrator duties (in addition to the shared list)

- Assigning slots, writing the slot env files, creating the slot database from `spme_agent_template`, and asking the developer to drop and clear slots before reuse.
- Keeping `spme_agent_template` safe: every `spme_shops` row points to `dev.strateg.ua` or is disabled, and no real API keys are stored in it.
- The `dev.strateg.ua` database dump before a round with exchange checks.
- The baseline suite run on `main` before the first slice, recorded in the parent issue notes, and quoted in the brief of a slice without an implementer (nobody else gives the reviewer a before-run).
- Reading `docs/patches/` for the plan and naming the relevant notes in each brief (agents cannot see them in a worktree: the folder is local-only).
- Asking the developer for `make vite-build` when a merged slice changed frontend input, then the browser check.
- `docs/supports.md` and `docs/openapi.yaml` updates when merged slices change public Support methods or the outbound contract.

## See Also

- [Testing](testing.md) — suites and verification limits.
- [Architecture](ARCHITECTURE.md) — modules and investigation guides.
- [Document conventions](DOCUMENTS.md) — ADR and artifact rules.
