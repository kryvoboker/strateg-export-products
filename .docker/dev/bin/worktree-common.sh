# shellcheck shell=bash
# shellcheck disable=SC2034 # the scripts that source this file read these values
# Shared start of worktree-up.sh, worktree-db.sh and worktree-run.sh (ADR 0031);
# they source it, it is not run on its own.

NET=strateg-export-agents-net # internal: no internet, no host ports (ADR 0010)
APP=/var/webroot/sites/export-products.strateg.ua # inside the PHP container

fail() { echo "$1" >&2; exit 2; }

# Checks the worktree name $1 and sets ROOT (main checkout), NAME, WT, LABEL and
# the container names. The host names are also the passwords of the database and
# Redis, so a wrong host never accepts the login.
load_worktree() {
  NAME="$1"
  [[ "$NAME" =~ ^[a-z0-9][a-z0-9.-]*$ && "$NAME" != *..* ]] \
    || fail "the name must be lowercase letters, digits, dots and dashes"
  ROOT=$(dirname "$(git -C "$HERE" rev-parse --path-format=absolute --git-common-dir)")
  WT="$ROOT/.claude/worktrees/$NAME"
  LABEL="spme.worktree=$NAME"
  PREFIX="spme-wt-${NAME//./_}"
  DB_HOST="$PREFIX-db"
  REDIS_HOST="$PREFIX-redis"
  # A Docker host name has at most 63 characters.
  [ "${#REDIS_HOST}" -le 63 ] || fail "the name $NAME is too long"
}

# The worktree must be registered in git. Agents write in it and these scripts run
# outside the sandbox: a link in place of a folder would lead outside the worktree.
require_worktree() {
  git -C "$ROOT" worktree list --porcelain | grep -qxF "worktree $WT" \
    || fail "no registered worktree $WT"
  local path
  for path in "$WT/app-code/app" "$WT/app-code/httpdocs" "$WT/app-code/storage"; do
    [ -d "$path" ] && [ "$(readlink -f "$path")" = "$path" ] \
      || fail "$path must be a folder and not go through a link"
  done
}

# Prints "running healthy", "running none", ... or "gone".
container_state() {
  docker inspect -f '{{.State.Status}} {{if .State.Health}}{{.State.Health.Status}}{{else}}none{{end}}' \
    "$1" 2>/dev/null | grep . || echo gone
}
