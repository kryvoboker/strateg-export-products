#!/usr/bin/env bash
# Starts the temporary PostgreSQL and Redis of the worktree .claude/worktrees/<name>
# (ADR 0031). PostgreSQL is filled from a fresh dump of the development database.
# All data is in memory and gone after `docker stop`: stop the containers and run
# this again for a clean copy. Safe to repeat: what already runs stays.
# worktree-up.sh calls it.
# Usage: worktree-db.sh <name>
set -euo pipefail
HERE=$(cd "$(dirname "$0")" && pwd)
# shellcheck source=worktree-common.sh
. "$HERE/worktree-common.sh"
load_worktree "${1:?usage: worktree-db.sh <name>}"
require_worktree
docker network inspect "$NET" >/dev/null \
  || fail "network $NET cannot be read: see the message above and docs/setup/README.md"

IDS="uid=$(id -u),gid=$(id -g)"
# The label agent.session lets the agent session that started a container stop it without a question (shared ADR 0169).
SAFE=(--rm -d --user "$(id -u):$(id -g)" --network "$NET" --label "$LABEL"
  --label "agent.session=${CLAUDE_CODE_SESSION_ID:-}"
  --cap-drop ALL --security-opt no-new-privileges:true)

if [ "$(container_state "$REDIS_HOST")" = gone ]; then
  docker run "${SAFE[@]}" --name "$REDIS_HOST" --tmpfs "/data:$IDS" --entrypoint redis-server \
    dev-strateg-export-products-redis:1.0-alpine \
    --save "" --appendonly no --requirepass "$REDIS_HOST" >/dev/null
fi

STATE=$(container_state "$DB_HOST")
if [ "$STATE" = gone ]; then
  # The gateway keeps the dump for 30 days in a private folder.
  OUTPUT=$(agent db-dump strateg-export-products 2>&1) || { echo "$OUTPUT" >&2; exit 1; }
  DUMP=$(sed -n 's/^file: \(.*\) ([^()]*)$/\1/p' <<<"$OUTPUT")
  [ -r "$DUMP" ] || fail "no readable dump file in the output of 'agent db-dump'"
  # The health check uses TCP: while the image loads the dump, the server listens
  # only on its Unix socket, so "healthy" also means that the dump is loaded.
  docker run "${SAFE[@]}" --name "$DB_HOST" \
    --tmpfs "/worktree-data:$IDS,mode=0700,size=1g" -e PGDATA=/worktree-data/pg \
    -e POSTGRES_USER=worktree -e POSTGRES_PASSWORD="$DB_HOST" -e POSTGRES_DB=worktree \
    -v "$DUMP:/docker-entrypoint-initdb.d/1-dump.sql:ro" \
    -v "$HERE/worktree-seed.sql:/docker-entrypoint-initdb.d/2-seed.sql:ro" \
    --health-cmd 'pg_isready -q -h 127.0.0.1 -U worktree -d worktree' \
    --health-interval 1s --health-timeout 5s --health-retries 1000 \
    dev-strateg-export-products-postgresql:1.0-alpine \
    postgres -c fsync=off -c max_wal_size=128MB >/dev/null
  # --rm deletes the log of a failed container, so its errors are shown as they
  # come: only the start of error lines, because other text can hold data.
  docker logs -f "$DB_HOST" > >(grep -E 'ERROR|FATAL' | cut -c1-200 >&2) 2>&1 &
  LOGS=$!
  trap 'kill "$LOGS" 2>/dev/null || true' EXIT
fi

for _ in $(seq 90); do
  STATE=$(container_state "$DB_HOST")
  case "$STATE" in
    "running healthy") echo "database and Redis ready: $DB_HOST $REDIS_HOST"; exit 0 ;;
    gone | exited* | dead*) break ;;
  esac
  sleep 1
done
sleep 1 # lets the last error lines through
echo "$DB_HOST is '$STATE' after loading the dump; stop it with 'docker stop $DB_HOST' if it still runs" >&2
exit 1
