#!/bin/sh
# Healthy only when PING returns PONG.
# Runs as the ACL user "healthcheck" (nopass, -@all +ping, no key patterns):
# a nopass user accepts any password, so REDISCLI_AUTH holds a dummy value
# and no secret is read from any file.
set -e

REDISCLI_AUTH="healthcheck"
export REDISCLI_AUTH

[ "$(redis-cli --user healthcheck ping)" = "PONG" ]
