#!/usr/bin/env bash
# Prepares the worktree .claude/worktrees/<name>, on any branch (ADR 0031,
# docs/setup/README.md "Worktrees"): copies the git-ignored files it needs and
# starts its temporary PostgreSQL and Redis. Safe to repeat: what is there stays.
# A worktree that does not exist yet is created on branch task/<name> from
# <base> (default: main), for a slice (docs/orchestration.md).
# Every worktree of this project lives in <root>/.claude/worktrees/ and nowhere else.
# The script runs outside the Claude Code sandbox: call it by its absolute path
# in the main checkout, never the copy in a worktree.
# Usage: worktree-up.sh <name> [base-branch]
set -euo pipefail
HERE=$(cd "$(dirname "$0")" && pwd)
# shellcheck source=worktree-common.sh
. "$HERE/worktree-common.sh"
load_worktree "${1:?usage: worktree-up.sh <name> [base-branch]}"
BASE="${2:-main}"

if [ ! -e "$WT" ]; then
  DIR="$ROOT/.claude/worktrees"
  [ "$(readlink -m "$DIR")" = "$DIR" ] || fail "$DIR must not be or go through a link"
  git -C "$ROOT" rev-parse --verify --quiet "refs/heads/$BASE" >/dev/null \
    || fail "base branch $BASE does not exist"
  mkdir -p "$DIR"
  git -C "$ROOT" worktree add "$WT" -b "task/$NAME" "$BASE" >/dev/null
  echo "created: task/$NAME from $BASE at $(git -C "$ROOT" rev-parse --short "$BASE")"
fi
require_worktree

# Folders that can be made again. CACHEDIR.TAG is written last: it marks a
# complete copy and keeps the folder out of the backup of `agent worktree-remove`.
for path in app-code/app/vendor app-code/httpdocs/build; do
  [ ! -e "$WT/$path/CACHEDIR.TAG" ] || continue
  [ -d "$ROOT/$path" ] || fail "no folder $ROOT/$path to copy"
  [ ! -L "$WT/$path" ] || fail "$WT/$path must not be a link"
  mkdir -p "$WT/$path"
  [ -z "$(ls -A "$WT/$path")" ] \
    || fail "$WT/$path is not a finished copy: delete the folder and repeat"
  cp -a "$ROOT/$path/." "$WT/$path/"
  echo "Signature: 8a477f597d28d172789f06886806bc55" >"$WT/$path/CACHEDIR.TAG"
done
# Public files of the storage folder; the target is a path inside the container.
[ -L "$WT/app-code/httpdocs/storage" ] \
  || ln -s "$APP/storage/app/public" "$WT/app-code/httpdocs/storage"

"$HERE/worktree-db.sh" "$NAME"
echo "ready: $WT"
echo "clean up: docker stop $DB_HOST $REDIS_HOST"
