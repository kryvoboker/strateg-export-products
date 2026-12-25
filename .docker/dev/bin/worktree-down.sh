#!/usr/bin/env bash
# Removes the slice worktree .claude/worktrees/<id> and its merged branch task/<id>
# (ADR 0008, docs/orchestration.md). First stops any one-off agent container
# of that worktree that is still running (label spme.worktree=<id>).
# It refuses a branch not merged into main, and git refuses a worktree with
# uncommitted changes: commit and merge first; anything else is the
# developer's decision.
# git worktree remove fails inside the Claude Code sandbox: the developer runs
# this script with "!" or excludes it from the sandbox.
# Usage: worktree-down.sh <id>
set -euo pipefail
ROOT=$(dirname "$(git -C "$(dirname "$0")" rev-parse --path-format=absolute --git-common-dir)")
ID="${1:?usage: worktree-down.sh <id>}"
[[ "$ID" =~ ^[a-z0-9][a-z0-9.-]*$ && "$ID" != *..* ]] \
  || { echo "id must be lowercase letters, digits, dots and dashes (a Beads id)" >&2; exit 2; }
WT="$ROOT/.claude/worktrees/$ID"
cd "$ROOT"
git worktree list --porcelain | grep -qxF "worktree $WT" \
  || { echo "no registered worktree $WT" >&2; exit 2; }
git merge-base --is-ancestor "task/$ID" main \
  || { echo "task/$ID is not merged into main: merge it first" >&2; exit 2; }
LEFT=$(docker ps -q --filter "label=spme.worktree=$ID")
if [ -n "$LEFT" ]; then
  echo "stopping leftover containers of $ID"
  # shellcheck disable=SC2086 # one id per word
  docker stop $LEFT >/dev/null
fi
git worktree remove "$WT"
git branch -d "task/$ID"
echo "removed $ID"
