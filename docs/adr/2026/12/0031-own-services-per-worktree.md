[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0031. Own Services for Every Worktree

- **Date:** 2026-12-25
- **Status:** Accepted
- **Decided by:** the developer, 2026-12-25 (several agents work at the same time without disturbing each other)
- **Supersedes:** the slots, slot databases, slot Redis users and slot env files of [ADR 0005](0005-subagent-orchestration-bindings.md) and [ADR 0011](0011-agent-container-script.md), and the slice folder of [ADR 0025](0025-silent-slice-worktrees.md)
- **Related work:** Beads `strateg-export-products-3ke`; [ADR 0010](0010-agent-network.md)

## Context

The worktree scripts served only subagent slices on `task/<id>` branches. An ordinary task worktree could not be prepared or tested. Compared with the shared requirements (`~/.agents/docs/worktrees.md` section 6, outside this repository):

- slot databases and Redis users lived on the development servers, had to be prepared by hand and were left behind after a slice;
- `vendor/` and `app-code/httpdocs/` came from the main checkout, so a change there was not tested;
- a worktree could not be opened in a browser.

## Decision

- `worktree-up.sh <name>` prepares any registered worktree, on any branch. It still creates a missing one on `task/<name>`.
- Each worktree has its own copy of `vendor/` and of the built assets, and uses its own `app-code/httpdocs/` and `app-code/storage/`.
- `worktree-db.sh` starts a PostgreSQL and a Redis container for the worktree, with all data in memory. PostgreSQL is filled from a fresh dump of the development database; `worktree-seed.sql` then deletes queued jobs and sessions from the copy.
- The login works only in these containers: the password is the container name, so another worktree and the development servers refuse it. The development PostgreSQL and Redis leave the agent network.
- `worktree-run.sh <name> <test|run> <command>` has no slot argument and builds the environment itself. Env files with secrets are no longer passed to an agent container.
- `worktree-run.sh <name> serve` runs the site with the PHP built-in server and prints a free loopback address. A container on an internal network cannot publish a port, so a small Nginx container passes the connections. PHP stays without internet access.
- `docker stop` removes a container and its data.

## Alternatives Considered

- **Keep the slots and add task worktrees to them:** a limited number, manual preparation, and writes on the development server. Rejected.
- **The shared templates (`~/.agents/templates/worktree/`) instead of the project scripts:** the project scripts already had checks the templates lack (registered worktree, links). Only their database start and copy steps were taken over.
- **Publish the port from the PHP container on a normal network:** simpler, but agent code would reach the internet and other projects. Rejected.
- **Share `vendor/` read-only:** saves about 470 MB for each worktree, but a changed dependency would be tested with the old code. Rejected.

## Consequences

- A prepared worktree takes about 500 MB on disk and about 300 MB of memory while its containers run.
- Tests and exchanges can still reach mailpit and the local test shop `dev.strateg.ua` on the agent network. The rules for the shared test shop stay in force.
- The built-in server is not Nginx with PHP-FPM: changes of the Nginx configuration are checked in the development stack.
- Frontend builds stay with the developer.
- The databases `spme_agent_<n>` and `spme_agent_template`, the role `spme_agent`, the Redis slot users and `.docker/dev/env/agents/` are no longer used. The developer decides when to remove them.
