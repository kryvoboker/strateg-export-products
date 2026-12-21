[Back to ADR index](../../README.md) · [Documentation index](../../../README.md)

# 0007. Redis as the Dev Cache and Lock Store

- **Date:** 2026-12-14
- **Status:** Accepted
- **Decided by:** the developer, 2026-12-14 (passwordless ping-only health-check user; read-only container with logs to stdout and `dir /tmp` on tmpfs; safe switchover; the agent may run `schedule:clear-cache` and `cache:clear database` during the switchover)
- **Related work:** Beads `strateg-export-products-6vt.1` (epic `strateg-export-products-6vt`), OpenSpec change `add-redis-cache-store`; [ADR 0005](0005-subagent-orchestration-bindings.md), [ADR 0006](0006-isolated-phpunit-environment.md)

## Context

The dev stack kept the application cache and every lock in the PostgreSQL tables `cache` and `cache_locks`: the OpenCart session-token lock (`InteractsWithShopApi`), the product-family binding lock (`ProductShopBindingService`) and the scheduler mutexes `withoutOverlapping(181)` of `ProcessQueueOnceCommand` and `withoutOverlapping(5)` of `RecoverStaleProductExportsCommand`. Agent slots (ADR 0005) need their own cache and lock namespace each, which Redis databases `2n`/`2n+1` give and a shared database store does not.

`config/cache.php` and `config/database.php` already define a `redis` store whose cache entries go to `REDIS_CACHE_DB` and whose locks go to the `default` connection (`REDIS_DB`), with the phpredis client. The `cron` image already had the `redis` extension; `php-fpm` did not. The queue stays `database`.

## Decision

- **Service.** `dev-strateg-export-products-redis` (Redis 8, Alpine, built from `.docker/dev/redis/`) on `dev-strateg-export-products-net` only, port `127.0.0.1:3344:6379` for host tools. A production Redis publishes no host port.
- **No persistence.** `save ""`, `appendonly no`, no volume, `read_only: true`, logs to stdout (`logfile ""`), `dir /tmp` on a tmpfs. Every restart starts empty. Durable state (queue, batches, items, shop session tokens) stays in PostgreSQL.
- **Databases.** `0` locks (`REDIS_DB`), `1` cache entries (`REDIS_CACHE_DB`), `2`–`15` agent slots. `cache:clear` flushes only database `1`, so it does not release locks.
- **ACL.** `user default off`; one named dev user with full access (`REDIS_USERNAME`, `REDIS_PASSWORD`); `user healthcheck on nopass -@all +ping`, which has no key patterns. The health check runs `redis-cli --user healthcheck ping` with a dummy `REDISCLI_AUTH` and reads no secret. The real `.docker/dev/redis/redis.conf` is git-ignored; `redis.conf.example` is tracked with placeholders.
- **Runtimes.** `php-fpm` gets the `redis` extension. `php-fpm` and `cron` depend on Redis with `condition: service_healthy` and `restart: true`: they start after Redis is healthy and Compose restarts them when Redis is restarted through Compose or recreated by `up`.
- **Selection in the environment.** The developer sets `CACHE_STORE=redis` and `REDIS_*` in `.docker/dev/env/.env`. `config/cache.php` keeps its default `database`; no application code or config changes.
- **Switchover.** Only on an idle queue: no `queue:work` process in `cron`, no reserved row in `jobs`, no `processing` row in `spme_*_batches` / `spme_*_items`. Then, while the old store is still active, `php artisan schedule:clear-cache` and `php artisan cache:clear <old store>`; then the stack restarts with the new store. The procedure and the rollback are in [Deployment](../../../deployment.md#redis-cache-and-lock-store).
- **Operating rule.** Never restart Redis alone while `cron` runs. Restart it through Compose (which restarts the dependents) or restart the whole stack.

## Alternatives Considered

- **AOF/RDB persistence with a `.db/redis` volume** (the pattern of the reference project): a persisted `withoutOverlapping(181)` mutex would block the queue worker for up to 181 minutes after a crash. Rejected.
- **Health check that reads the dev password from `redis.conf`:** spreads the secret into another script, and `requirepass` does not apply once `default` is off. Rejected.
- **Switching without draining the queue**, relying on `RecoverStaleProductExportsCommand`: it covers only export items; a worker killed mid-job can leave other item types in `processing`. Rejected.
- **Keeping the database store:** cannot give agent slots separate lock namespaces without separate databases. Rejected.

## Consequences

- Cache entries and locks of the dev stack live in Redis; the `cache` and `cache_locks` tables stay in the schema unused and serve again after a rollback.
- Every Redis restart drops all locks and cache entries. Caches rebuild on demand; the database queue reserves jobs with row locks, so no job runs twice even if a second worker starts.
- When Docker itself restarts a crashed Redis container, Compose does not restart `php-fpm` and `cron`; the operating rule above covers that case.
- PHPUnit stays on the `array` cache (ADR 0006), so Redis behavior is verified by manual checks and agent scenario runs, not by the suite.
- Agent slot ACL users and their env files are added in `strateg-export-products-6vt.4`.
