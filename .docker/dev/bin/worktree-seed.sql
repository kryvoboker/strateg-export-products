-- Loaded after the dump into the temporary database of an agent worktree (worktree-db.sh, ADR 0031), never anywhere else.
-- The copy must not continue the work of the development database: no queued jobs, no signed-in sessions.
DELETE FROM spme_jobs;
DELETE FROM spme_sessions;
