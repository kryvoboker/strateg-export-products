#!/usr/bin/env bash
# Runs one PHP command in the one-off agent container of the slice worktree
# .claude/worktrees/<id> (ADR 0011, docs/orchestration.md "Agent container"). The
# container is on the internal agent network and carries the label
# spme.worktree=<id>, so worktree-down.sh stops a leftover one. Its name is
# spme-agent-<slot>: a slot runs one command at a time.
# The script runs outside the Claude Code sandbox: call it by its absolute path
# in the main checkout, never the copy in a worktree.
# Usage: worktree-run.sh <id> <slot 1-7> <test|run> <php arguments...>
#   worktree-run.sh <id> 1 test vendor/bin/phpunit --filter=FooTest
#   worktree-run.sh <id> 1 run artisan queue:work --stop-when-empty --tries=1
set -euo pipefail
USAGE="usage: worktree-run.sh <id> <slot 1-7> <test|run> <php arguments...>"
fail() { echo "$1" >&2; exit 2; }

[ $# -ge 4 ] || fail "$USAGE"
ROOT=$(dirname "$(git -C "$(dirname "$0")" rev-parse --path-format=absolute --git-common-dir)")
ID="$1"; SLOT="$2"; MODE="$3"; shift 3
[[ "$ID" =~ ^[a-z0-9][a-z0-9.-]*$ && "$ID" != *..* ]] \
  || fail "id must be lowercase letters, digits, dots and dashes (a Beads id)"
[[ "$SLOT" =~ ^[1-7]$ ]] || fail "slot must be 1 to 7"
[[ "$MODE" == test || "$MODE" == run ]] || fail "$USAGE"

WT="$ROOT/.claude/worktrees/$ID"
WORK="$ROOT/.claude/worktrees/.work/$ID"
AGENTS_ENV="$ROOT/.docker/dev/env/agents"
APP=/var/webroot/sites/export-products.strateg.ua
NET=strateg-export-agents-net

git -C "$ROOT" worktree list --porcelain | grep -qxF "worktree $WT" \
  || fail "no registered worktree $WT"
for file in "$AGENTS_ENV/agent-db.env" "$AGENTS_ENV/agent-redis-$SLOT.env" "$WORK/$MODE.env"; do
  [ -f "$file" ] || fail "missing env file $file"
done
[ -d "$WORK/storage" ] || fail "missing storage folder $WORK/storage"
# Agents write in these two folders: a link there would mount or read a path outside them.
for path in "$WT/app-code/app" "$WORK/$MODE.env" "$WORK/storage"; do
  [ "$(readlink -f "$path")" = "$path" ] || fail "$path must not be or go through a link"
done
grep -qxF "DB_DATABASE=spme_agent_$SLOT" "$WORK/$MODE.env" \
  || fail "$WORK/$MODE.env is not for slot $SLOT (DB_DATABASE=spme_agent_$SLOT)"
docker network inspect "$NET" >/dev/null 2>&1 \
  || fail "network $NET is missing: create it as docs/setup/README.md says"
# Mount point of the shared vendor/ (git-ignored); docker would create it as root.
mkdir -p "$WT/app-code/app/vendor"

exec docker run --rm --init --network "$NET" --name "spme-agent-$SLOT" \
  --label "spme.worktree=$ID" --entrypoint php \
  --env-file "$AGENTS_ENV/agent-db.env" \
  --env-file "$AGENTS_ENV/agent-redis-$SLOT.env" \
  --env-file "$WORK/$MODE.env" \
  -v "$ROOT/.docker/dev/php/php.ini:/usr/local/etc/php/php.ini:ro" \
  -v "$WT/app-code/app:$APP/app" \
  -v "$ROOT/app-code/app/vendor:$APP/app/vendor:ro" \
  -v "$ROOT/app-code/httpdocs:$APP/httpdocs:ro" \
  -v "$WORK/storage:$APP/storage" \
  dev-strateg-export-products-php-fpm:1.0 -d memory_limit=1G "$@"
