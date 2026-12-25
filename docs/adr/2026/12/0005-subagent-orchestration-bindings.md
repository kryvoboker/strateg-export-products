[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0005. Subagent Orchestration Bindings

- **Date:** 2026-12-14
- **Status:** Accepted; the PHPUnit test database `spme_agent_<n>_test` is superseded by [ADR 0006](0006-isolated-phpunit-environment.md); the slots are superseded by [ADR 0031](0031-own-services-per-worktree.md)
- **Decided by:** the developer, 2026-12-14 (agent databases, network isolation, test shop use, Redis and mailpit, document location)
- **Related work:** Beads epic `strateg-export-products-6vt`, issue `strateg-export-products-dfy`

## Context

The shared orchestration rules (`~/.agents/docs/orchestration.md`, outside the repository) let an agent split work into slices for subagents, each in its own git worktree. They require every project to bind its own parameters: application code paths, test paths and commands, post-merge checks, shared files, isolation resources and worktree commands.

Facts of this project that shape the bindings:

- The `php-fpm` and `cron` containers mount only the main checkout's `app-code/app`, so they cannot run a worktree's code.
- `phpunit.xml` does not switch to an isolated database. Part of the tests set up in-memory SQLite themselves; the rest use the default connection.
- The application exchanges data with OpenCart-like shops and calls AI providers. The running `dev.strateg.ua` project on the developer's host is a test shop, already on the project's Docker network.
- The dev stack has no Redis (cache, sessions and queue use the database) and no mail catcher.

A first version of this decision ran agents' tests offline (`--network none`, in-memory SQLite, array cache, sync queue). The developer rejected it on 2026-12-14: agents work with capable models and must check behavior against real services.

## Decision

- Keep the bindings in a tracked page, [docs/orchestration.md](../../../orchestration.md). The agent files (`.claude/agents/worktree-worker.md`, `worktree-reviewer.md`) stay local-only, as ADR 0004 requires.
- Each running slice gets a **slot** (`1`–`6`; `7` for the orchestrator's post-merge checks) with its own resources:
  - two PostgreSQL databases on the dev server, owned by a dedicated role `spme_agent`: `spme_agent_<n>`, a copy of the dev database made from `spme_agent_template`, for scenario checks; `spme_agent_<n>_test`, empty and migrated, for PHPUnit;
  - two Redis databases (`2n`, `2n+1`) and a cache prefix;
  - a mail address in the project mailpit;
  - a product prefix `AGENT<n>-` for exchanges with `dev.strateg.ua`.
- Agents run PHP tooling in a one-off container of the project image on an internal Docker network (`strateg-export-agents-net`) that reaches PostgreSQL, Redis, mailpit and `dev.strateg.ua` only. Inside their slot, agents run migrations, the queue worker, the scheduler and allowed artisan commands.
- Agents exchange data with `dev.strateg.ua` in parallel, each only with the products it created. The orchestrator dumps the `dev.strateg.ua` database before a round with exchange checks.
- Redis as the application cache and mailpit are added to the dev stack as separate tasks (`6vt.1`, `6vt.2`) with their own ADRs. The internal network (`6vt.3`) and the agent role, template and gateway registration (`6vt.4`) are prerequisites as well; no subagent works on application code before they are done.
- Slices that change the rules of shop binding, multilingual fan-out, the remote shop API boundary, backups and restore, or migrations of existing data are always complex and run on `opus`. Queue services and batch or item jobs need at least `sonnet`.

## Alternatives Considered

- **Offline container** (`--network none`, in-memory SQLite, array cache, sync queue): safe and needs no stack changes, but cannot check PostgreSQL behavior, the real queue, the scheduler, Redis locks, mail or shop exchanges. Rejected by the developer.
- **Empty migrated database per agent** instead of a copy of the dev database: no copied shop data, but synthetic data only. Not chosen.
- **The project network as it is** (`dev-strateg-export-products-net`): no stack change, but it has internet egress, so only data would keep agents away from production shops and AI providers. Not chosen.
- **One agent at a time on the test shop with dump and restore around it:** fewer collisions, but slower. Not chosen; product prefixes separate the agents.
- **Bindings only in the local `CLAUDE.md`:** the decision would be lost with the local files. Not chosen.

## Consequences

- The parallel limit is 6, set by the Redis databases (`0`–`15`, of which `0` and `1` belong to the dev stack).
- The developer prepares and maintains the environment: Redis and mailpit services, the internal network (including a change in the `dev.strateg.ua` compose file, another repository), the `spme_agent` role and its env file, the template database, and dropping slot databases before reuse (`DROP DATABASE` is forbidden for agents).
- The template copy holds dev data; the orchestrator keeps every shop in it pointed to `dev.strateg.ua` or disabled, and no real keys in it.
- Agents' tests may now write to their slot test database; tests that set up SQLite themselves stay as they are.
- `dev.strateg.ua` accumulates `AGENT<n>-` products; cleaning them up is the developer's decision.
- `.worktrees/` is excluded from git through `.git/info/exclude`.
- The verification run of the first, offline variant on `main` (2026-12-14) found failures that do not depend on the environment; they are tracked in Beads (`strateg-export-products-e7a`).
