[← Documentation Index](../README.md) · [Back to README](../../README.md) · [Getting Started →](../getting-started.md)

# Setup and Operations

Read this guide at the start of every work session, then apply the [project rules](../RULES.md).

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

Start and stop the stack with `make build-dev`, `make up-dev`, and `make down-dev`. See [Getting Started](../getting-started.md) for details.

Before the first start with Redis, the developer:

1. Copies `.docker/dev/redis/redis.conf.example` to `.docker/dev/redis/redis.conf` (git-ignored) and replaces each `change-me` with the dev user name and password. Use letters and digits only: Compose expands `$` in `.env` values, so a password with `$` reaches the application cut and Redis answers `WRONGPASS`.
2. Sets `CACHE_STORE=redis`, `REDIS_HOST=dev-strateg-export-products-redis`, `REDIS_PORT=6379`, `REDIS_USERNAME`, `REDIS_PASSWORD`, `REDIS_DB=0` and `REDIS_CACHE_DB=1` in `.docker/dev/env/.env` ([Configuration](../configuration.md#cache-and-locks)).
3. Runs `make build-dev` and `make up-dev`. When the stack already runs on the `database` store, follow the switchover in [Deployment](../deployment.md#redis-cache-and-lock-store) instead.

Before the first start with the agent network ([ADR 0010](../adr/2026/12/0010-agent-network.md)), the developer creates it once; Compose treats it as external and `up` fails while it is missing:

    docker network create --driver bridge --internal --opt com.docker.network.bridge.gateway_mode_ipv4=isolated strateg-export-agents-net

Before the first start with Mailpit, the developer adds `127.0.0.1 mailpit.dev.strateg-export-products.com` to `/etc/hosts`, sets `MAIL_MAILER=smtp`, `MAIL_HOST=dev-strateg-export-products-mailpit` and `MAIL_PORT=1025` in `.docker/dev/env/.env` (no quotes, [Configuration](../configuration.md#mail)), then runs `docker compose -f .docker/dev/docker-compose.yml up -d --build dev-strateg-export-products-mailpit` and recreates `php-fpm` and `cron` with `docker compose -f .docker/dev/docker-compose.yml up -d dev-strateg-export-products-php-fpm dev-strateg-export-products-cron` (`docker compose restart` does not re-read `env_file`).

Run application commands inside the PHP container:

    docker compose -f .docker/dev/docker-compose.yml exec -T dev-strateg-export-products-php-fpm <command>

Do not install or update `composer` or `npm` dependencies, update Docker images, or restart containers yourself. Ask the developer.

## Required Work Sequence

1. **Beads** — verify the workspace, then find or create and claim an issue.
2. **Context7** — only when external library or API behavior is in question.
3. **Mem0** — search reusable knowledge; accept only records that start with `Strateg Export Products: `.

## Tool Health Gate

Run these checks when onboarding or when tool health is stale. Installation output alone is not an operational check. If a required tool fails, stop implementation, diagnose read-only, record the sanitized command and error, and report it.

| Tool       | Run on | Check                                                                     | Expected result                                                           |
|------------|--------|---------------------------------------------------------------------------|---------------------------------------------------------------------------|
| Beads      | host   | `bd where`                                                                | Workspace is this repository's `.beads`, prefix `strateg-export-products` |
| Local Mem0 | host   | `agent remote-mem0-search "<topic>"`                                      | JSON `results` payload, exit code 0                                       |
| OpenSpec   | host   | `openspec list`                                                           | Lists changes or reports none                                             |
| Graphify   | host   | `graphify --help`                                                         | Command list; `graphify-out/` is created by `graphify update .`           |
| Context7   | host   | `npx ctx7@latest library "<official library name>" "<specific question>"` | Library IDs returned                                                      |

Notes:

- Run Local Mem0, Graphify, and Context7 on the host, not in Docker.
- Beads is limited to this repository. Never read or modify another project's Beads data.
- Refresh `graphify-out/` with `graphify update .` after code changes; `graphify query` reads it.
- A missing Dolt remote warning from Beads is expected in the local-only profile.

## Beads Basics

    bd where                       # confirm the workspace first
    bd ready                       # find available work
    bd show <id>                   # read an issue
    bd update <id> --claim         # claim before working
    bd close <id>                  # close completed work

Task content, acceptance criteria, dependencies, and progress live in Beads only. Do not create task documents under `docs/tasks/`.

## Git Profile

Conservative, local-only. Do not commit, push, pull, or sync unless explicitly requested. Preserve unrelated user changes. Do not add or run application tests unless the user asks; see [Testing](../testing.md).

## See Also

- [Documentation index](../README.md) — all documents and owners.
- [Document conventions](../DOCUMENTS.md) — canonical sources and artifact locations.
- [Getting Started](../getting-started.md) — start the containers.