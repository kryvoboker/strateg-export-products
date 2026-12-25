#!/usr/bin/env bash
# Creates the slice worktree .claude/worktrees/<id> on branch task/<id> from <base>
# (default: main) for subagent orchestration (ADR 0008, ADR 0024, docs/orchestration.md).
# Every worktree of this project lives in <root>/.claude/worktrees/ and nowhere else.
# git worktree add fails inside the Claude Code sandbox: the developer runs this
# script with "!" or excludes it from the sandbox.
# Usage: worktree-up.sh <id> [base-branch]
set -euo pipefail
ROOT=$(dirname "$(git -C "$(dirname "$0")" rev-parse --path-format=absolute --git-common-dir)")
ID="${1:?usage: worktree-up.sh <id> [base-branch]}"
BASE="${2:-main}"
[[ "$ID" =~ ^[a-z0-9][a-z0-9.-]*$ && "$ID" != *..* ]] \
  || { echo "id must be lowercase letters, digits, dots and dashes (a Beads id)" >&2; exit 2; }
DIR="$ROOT/.claude/worktrees"
WT="$DIR/$ID"
[ "$(readlink -m "$DIR")" = "$DIR" ] || { echo "$DIR must not be or go through a link" >&2; exit 2; }
[ ! -e "$WT" ] || { echo "$WT already exists" >&2; exit 2; }
cd "$ROOT"
git rev-parse --verify --quiet "refs/heads/$BASE" >/dev/null \
  || { echo "base branch $BASE does not exist" >&2; exit 2; }
mkdir -p "$DIR"
git worktree add "$WT" -b "task/$ID" "$BASE" >/dev/null
echo "ready: $WT (task/$ID from $BASE at $(git rev-parse --short "$BASE"))"
