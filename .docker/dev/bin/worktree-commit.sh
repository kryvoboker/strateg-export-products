#!/usr/bin/env bash
# Commits the named files of the slice worktree .claude/worktrees/<id> on its branch
# task/<id> (ADR 0012, docs/orchestration.md "Commits"). Agents need it because
# .git/worktrees is read-only inside the Claude Code sandbox.
# The script runs outside the sandbox on files an agent can edit, so it ignores
# the .git file of the worktree and runs no hooks. Call it by its absolute path
# in the main checkout, never the copy in a worktree.
# Usage: worktree-commit.sh <id> <message> <file>...
#   Files are relative to the worktree root; name a deleted file too. The
#   message must contain a Co-Authored-By line.
set -euo pipefail
fail() { echo "$1" >&2; exit 2; }

[ $# -ge 3 ] || fail "usage: worktree-commit.sh <id> <message> <file>..."
ROOT=$(dirname "$(git -C "$(dirname "$0")" rev-parse --path-format=absolute --git-common-dir)")
ID="$1"; MESSAGE="$2"; shift 2
[[ "$ID" =~ ^[a-z0-9][a-z0-9.-]*$ && "$ID" != *..* ]] \
  || fail "id must be lowercase letters, digits, dots and dashes (a Beads id)"
grep -q '^Co-Authored-By: ..* <..*>$' <<<"$MESSAGE" \
  || fail "the message needs a line 'Co-Authored-By: <your model> <address>'"

WT="$ROOT/.claude/worktrees/$ID"
META="$ROOT/.git/worktrees/$ID"
[ -d "$WT" ] && [ "$(readlink -f "$WT")" = "$WT" ] || fail "no worktree $WT"
[ -f "$META/gitdir" ] && [ "$(cat "$META/gitdir")" = "$WT/.git" ] \
  || fail "no registered worktree $WT"
for file in "$@"; do
  [[ "$file" != /* && "/$file/" != */../* ]] || fail "$file: use a path inside the worktree"
  [ -L "$WT/$file" ] || [ ! -d "$WT/$file" ] || fail "$file is a folder: name each file"
done

cd "$WT"
wt_git() {
  git --git-dir="$META" --work-tree="$WT" --literal-pathspecs \
    -c core.hooksPath=/dev/null -c core.fsmonitor=false "$@"
}
[ "$(wt_git symbolic-ref -q HEAD)" = "refs/heads/task/$ID" ] \
  || fail "the worktree is not on branch task/$ID"
wt_git add -- "$@"
wt_git commit --quiet --only -m "$MESSAGE" -- "$@"
wt_git log -1 --stat --format='committed %h on task/'"$ID"': %s'
