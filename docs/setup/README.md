[← Documentation Index](../README.md) · [Back to README](../../README.md) · [Getting Started →](../getting-started.md)

# Setup and Operations

Read this guide at the start of every work session, then apply the [project rules](../RULES.md). It owns the environment facts and the tool checks; other pages link here.

## Environment

| Item             | Value                                                                                      |
|------------------|--------------------------------------------------------------------------------------------|
| Application      | Strateg Export Products (Laravel 13, Filament 5, Livewire 4, PostgreSQL 18)                |
| Application code | `app-code/app/` (Laravel source in `app-code/app/app/`)                                    |
| Compose file     | `.docker/dev/docker-compose.yml`                                                           |
| PHP container    | `dev-strateg-export-products-php-fpm`                                                      |
| Database         | `dev-strateg-export-products-postgresql` (host port `3343`)                                |
| Cache and locks  | `dev-strateg-export-products-redis` (host `127.0.0.1:3344`, no persistence, [ADR 0007](../adr/2026/12/0007-redis-cache-and-lock-store.md)) |
| Mail catcher     | `dev-strateg-export-products-mailpit` (UI `http://mailpit.dev.strateg-export-products.com`, dev only, [ADR 0009](../adr/2026/12/0009-mailpit-dev-mail.md)) |
| Admin panel      | `http://dev.strateg-export-products.com/opa-chirik`                                        |
| Environment vars | `.docker/dev/env/` (never commit or print values)                                          |

[Getting Started](../getting-started.md) describes how to start, check and stop the stack.

Before the first start with Redis, the developer:

1. Copies `.docker/dev/redis/redis.conf.example` to `.docker/dev/redis/redis.conf` (git-ignored) and replaces each `change-me` with the dev user name and password. Use letters and digits only: Compose expands `$` in `.env` values, so a password with `$` reaches the application cut and Redis answers `WRONGPASS`.
2. Sets the Redis variables in `.docker/dev/env/.env` ([Configuration](../configuration.md#cache-and-locks)).
3. Runs `make build-dev` and `make up-dev`. When the stack already runs on the `database` store, follow the switchover in [Deployment](../deployment.md#redis-cache-and-lock-store) instead.

Before the first start with the agent network ([ADR 0010](../adr/2026/12/0010-agent-network.md)), the developer creates it once; Compose treats it as external and `up` fails while it is missing:

    docker network create --driver bridge --internal --opt com.docker.network.bridge.gateway_mode_ipv4=isolated strateg-export-agents-net

Before the first start with Mailpit, the developer adds `127.0.0.1 mailpit.dev.strateg-export-products.com` to `/etc/hosts`, sets the mail variables in `.docker/dev/env/.env` (no quotes, [Configuration](../configuration.md#mail)), then runs `docker compose -f .docker/dev/docker-compose.yml up -d --build dev-strateg-export-products-mailpit` and recreates `php-fpm` and `cron` with `docker compose -f .docker/dev/docker-compose.yml up -d dev-strateg-export-products-php-fpm dev-strateg-export-products-cron` (`docker compose restart` does not re-read `env_file`).

Run application commands inside the PHP container:

    docker compose -f .docker/dev/docker-compose.yml exec -T dev-strateg-export-products-php-fpm <command>

## Worktrees

Every agent task has its own git worktree in `.claude/worktrees/<name>`. The running containers mount the main checkout, so code of a worktree is run and tested only with these scripts ([ADR 0031](../adr/2026/12/0031-own-services-per-worktree.md)). Call them by the absolute path in the main checkout, as one bare command:

    <root>/.docker/dev/bin/worktree-up.sh <name>
    <root>/.docker/dev/bin/worktree-run.sh <name> test vendor/bin/phpunit --no-progress --colors=never
    <root>/.docker/dev/bin/worktree-run.sh <name> run artisan migrate --force
    <root>/.docker/dev/bin/worktree-run.sh <name> serve

| Script | What it does |
|---|---|
| `worktree-up.sh <name>` | Copies `vendor/` and the built assets into the worktree and starts its services. Safe to repeat |
| `worktree-db.sh <name>` | Starts only the services: PostgreSQL with a fresh copy of the development database, and Redis. `worktree-up.sh` calls it |
| `worktree-run.sh <name> <test\|run> <command>` | Runs one `php` command on the code of the worktree. `test` sets `APP_ENV=testing`, `run` sets `APP_ENV=local` |
| `worktree-run.sh <name> serve` | Starts the site and prints its address on a free port of `127.0.0.1` and the command that stops it |

- **Isolation.** Database, Redis, queue and storage belong to the worktree; its login does not work on the development servers. The network has no internet. Mail goes to Mailpit, sent from `<name>@agents.test`. The local test shop `dev.strateg.ua` is reachable ([rules](../orchestration.md#rules-for-the-shared-test-shop)).
- **Reset the data:** stop both containers and run `worktree-up.sh <name>` again.
- **After a change of `composer.lock` or the built assets** in the main checkout, an existing worktree keeps its old copy.
- **Clean up**, before `agent worktree-remove <name>`: `docker stop spme-wt-<name>-db spme-wt-<name>-redis` (a dot in the name becomes `_`), and the site when it runs. `docker ps --filter label=spme.worktree=<name>` shows what is left.
- Every container of these scripts gets the label `agent.session` with the id of the Claude Code session that started it (empty outside Claude Code), so that session stops it without a question, also from the main checkout (shared ADR 0169).
- The scripts need Docker, so they run outside the Claude Code sandbox: the developer excludes them in `.claude/settings.local.json` by their absolute paths only.

## Tool Health Gate

The shared agent rules (`~/.agents/AGENTS.md`) say when to run these checks and what to do when one fails; the work sequence, Beads and git rules are there too.

| Tool       | Run on | Check                                                                     | Expected result                                                           |
|------------|--------|---------------------------------------------------------------------------|---------------------------------------------------------------------------|
| Beads      | host   | `bd where`                                                                | Workspace is this repository's `.beads`, prefix `strateg-export-products` |
| Local Mem0 | host   | `agent remote-mem0-search "<topic>"`                                      | JSON `results` payload, exit code 0                                       |
| OpenSpec   | host   | `openspec list`                                                           | Lists changes or reports none                                             |
| Graphify   | host   | `graphify --help`                                                         | Command list; `graphify-out/` is created by `graphify update .`           |
| Context7   | host   | `agent ctx7-library "<official library name>" "<specific question>"`      | Library IDs returned                                                      |

`graphify query` reads `graphify-out/`, which `graphify update .` refreshes.

## See Also

- [Documentation index](../README.md) — all documents and owners.
- [Document conventions](../DOCUMENTS.md) — canonical sources and artifact locations.
- [Getting Started](../getting-started.md) — start the containers.
- [Testing](../testing.md) — test and static analysis commands.
