[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0010. Internal Docker Network for Agent Containers

- **Date:** 2026-12-23
- **Status:** Accepted; the membership of PostgreSQL and Redis is superseded by [ADR 0031](0031-own-services-per-worktree.md)
- **Decided by:** the developer (internal network without internet egress, ADR 0005, 2026-12-14); the `isolated` gateway mode was added during implementation, 2026-12-23
- **Related work:** Beads `strateg-export-products-6vt.3` (epic `strateg-export-products-6vt`); [ADR 0005](0005-subagent-orchestration-bindings.md), [ADR 0009](0009-mailpit-dev-mail.md)

## Context

Agents run code in one-off containers (ADR 0005). That code must reach PostgreSQL, Redis, mailpit and the test shop `dev.strateg.ua`, and nothing else: no production shops, AI providers or Google APIs. On `dev-strateg-export-products-net` a container has full internet access.

Docker's documentation (Context7, `/docker/docs`) says that a plain `--internal` bridge network still has an address on the host, so its containers reach every host service that listens on any address. On this machine that includes Traefik and the published ports of other projects. The gateway mode `isolated` (Docker 28 or newer, only together with `--internal`) gives the bridge no host address.

The shop URL in `spme_shops` is `http://dev-strateg-nginx`, the container name of the test shop's Nginx, which Docker resolves on every network the container joins.

## Decision

- **Network.** `strateg-export-agents-net`: bridge, `internal`, `com.docker.network.bridge.gateway_mode_ipv4=isolated`, no IPv6. Created once by command ([Setup](../../../setup/README.md)) and declared `external` in Compose, like the other shared networks, because the Compose file of `dev.strateg.ua` joins it too.
- **Members.** `dev-strateg-export-products-postgresql`, `-redis` and `-mailpit` from this repository, and `dev-strateg-nginx` from `dev.strateg.ua`, in addition to their existing networks. `php-fpm`, `cron` and `nginx` stay out: agents never call the running application.
- **No alias for the shop.** The container name already matches the shop URL.

## Alternatives Considered

- **Plain `internal: true`:** leaves host ports reachable, including databases of other projects. Rejected.
- **A network owned by this Compose file:** `dev.strateg.ua` could not start before this stack, and `make down-dev` would try to remove a network in use. Rejected.
- **Egress firewall rules on the host:** need `sudo` and live outside the repository. Rejected.

## Consequences

- Compose `up` in either project fails with a clear error while the network is missing.
- Agent containers cannot use `host.docker.internal`; Xdebug to the host does not work there.
- The limit covers the agent's container only. The test shop keeps its own internet access, so an agent request can still make the shop call out.
- Access inside the member services is limited by their own credentials: the PostgreSQL role `spme_agent` and one Redis user per slot. Mailpit has none (ADR 0009).
