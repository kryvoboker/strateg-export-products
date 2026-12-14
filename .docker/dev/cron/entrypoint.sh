#!/bin/sh
set -e

# The crontab directory is mounted read-only from the repository.
# Normalize line endings (CRLF -> LF) into a container-local copy
# so the repository file is never modified.
CRONTAB_SOURCE=/etc/crontabs/crontab
CRONTAB_RUNTIME=/tmp/crontab

if [ ! -f "${CRONTAB_SOURCE}" ]; then
    echo "Crontab file ${CRONTAB_SOURCE} not found" >&2
    exit 1
fi

tr -d '\r' < "${CRONTAB_SOURCE}" > "${CRONTAB_RUNTIME}"
chmod 0600 "${CRONTAB_RUNTIME}"
echo "Crontab file prepared successfully"

# Apply umask for runtime
umask "${UMASK:-0002}"

# Start supercronic
exec /usr/local/bin/supercronic "${CRONTAB_RUNTIME}"
