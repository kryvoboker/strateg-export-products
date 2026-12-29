#!/usr/bin/env bash
# Runs PHP on the code of the worktree .claude/worktrees/<name> in a one-off
# container (ADR 0011, ADR 0031, docs/setup/README.md "Worktrees"). It is on the
# internal agent network and uses only the PostgreSQL and Redis of the worktree.
# All containers carry the label spme.worktree=<name>.
# The script runs outside the Claude Code sandbox: call it by its absolute path
# in the main checkout, never the copy in a worktree.
# Usage: worktree-run.sh <name> <test|run> <php arguments...>
#        worktree-run.sh <name> serve
#   worktree-run.sh <name> test vendor/bin/phpunit --filter=FooTest
#   worktree-run.sh <name> run artisan queue:work --stop-when-empty --tries=1
#   serve: starts the site in the background and prints its address for a browser
set -euo pipefail
HERE=$(cd "$(dirname "$0")" && pwd)
# shellcheck source=worktree-common.sh
. "$HERE/worktree-common.sh"
USAGE="usage: worktree-run.sh <name> <test|run> <php arguments...> | <name> serve"
[ $# -ge 2 ] || fail "$USAGE"
load_worktree "$1"
MODE="$2"; shift 2
case "$MODE" in
  test) APP_ENV=testing; [ $# -ge 1 ] || fail "$USAGE" ;;
  run) APP_ENV=local; [ $# -ge 1 ] || fail "$USAGE" ;;
  serve) APP_ENV=local; [ $# -eq 0 ] || fail "$USAGE" ;;
  *) fail "$USAGE" ;;
esac
require_worktree
[ -e "$WT/app-code/app/vendor/CACHEDIR.TAG" ] && [ ! -L "$WT/app-code/app/vendor" ] \
  || fail "the worktree is not prepared: run $ROOT/.docker/dev/bin/worktree-up.sh $NAME"
docker version >/dev/null # its error says why Docker cannot be reached
[ "$(container_state "$DB_HOST")" = "running healthy" ] && [ "$(container_state "$REDIS_HOST")" != gone ] \
  || fail "the database or Redis does not run: run $ROOT/.docker/dev/bin/worktree-up.sh $NAME"

APP_URL=http://dev.strateg-export-products.com
WEB="$PREFIX-web"
PROXY="$PREFIX-proxy"
# The label agent.session lets the agent session that started a container stop it without a question (shared ADR 0169).
SAFE=(--rm --user "$(id -u):$(id -g)" --label "$LABEL" --cap-drop ALL
  --label "agent.session=${CLAUDE_CODE_SESSION_ID:-}"
  --security-opt no-new-privileges:true)

if [ "$MODE" = serve ]; then
  [ "$(container_state "$PROXY")" = gone ] && [ "$(container_state "$WEB")" = gone ] \
    || fail "the site already runs: docker port $PROXY; stop it with docker stop $PROXY $WEB"
  # A container on the internal network cannot publish a port. This proxy only
  # passes connections to the site, so PHP itself still has no way out.
  docker run "${SAFE[@]}" -d --name "$PROXY" \
    --network dev-strateg-export-products-net --network "$NET" -p 127.0.0.1::8080 \
    --entrypoint sh dev-strateg-export-products-nginx:1.0-alpine-slim \
    -c 'printf %s "$1" > /tmp/nginx.conf && exec nginx -e stderr -c /tmp/nginx.conf' sh \
    "daemon off; pid /tmp/nginx.pid; error_log stderr; events {} stream { resolver 127.0.0.11; server { listen 8080; set \$site $WEB:8000; proxy_pass \$site; } }" \
    >/dev/null
  APP_URL="http://$(docker port "$PROXY" 8080/tcp | head -n 1)"
fi

# Settings of app-code/app/.env that change behaviour, without its secrets. The
# worktree has no .env; the keys to the outside are blank in case one appears.
APP_KEY="base64:$(printf %s "$NAME" | openssl dgst -sha256 -binary | base64)"
SETTINGS=(
  APP_ENV="$APP_ENV" APP_KEY="$APP_KEY" APP_DEBUG=true APP_URL="$APP_URL"
  APP_LOCALE=uk "APP_ALLOWED_LOCALES=en,uk" APP_TIMEZONE=Europe/Kyiv
  "ALLOWED_OPENCART_PROJECTS_TYPES=opencart 3,opencart 4"
  FILESYSTEM_DISK=public LOG_STACK=daily SHEETS_PATH=sheets
  FILAMENT_ASSETS_PATH=vendor/filament AVATARS_PATH=images/avatars
  DEFAULT_PRODUCT_NO_IMAGE_PATH=images/no-image.png
  DEFAULT_USER_NO_AVATAR_PATH=images/no-avatar.png
  NEW_STORAGE_PATH="$APP/storage" NEW_PUBLIC_PATH="$APP/httpdocs"
  DB_CONNECTION=pgsql DB_HOST="$DB_HOST" DB_PORT=5432 DB_PREFIX=spme_
  DB_DATABASE=worktree DB_USERNAME=worktree DB_PASSWORD="$DB_HOST"
  CACHE_STORE=redis REDIS_HOST="$REDIS_HOST" REDIS_PORT=6379 REDIS_PASSWORD="$REDIS_HOST"
  QUEUE_CONNECTION=database SESSION_DRIVER=database
  MAIL_MAILER=smtp MAIL_HOST=dev-strateg-export-products-mailpit MAIL_PORT=1025
  MAIL_FROM_ADDRESS="$NAME@agents.test"
  AI_TRANSLATION_ENABLED=false OPEN_AI_API_KEY= GOOGLE_DEVELOPER_KEY=
  MONOLOG_TELEGRAM_BOT_API_KEY= LOG_SLACK_WEBHOOK_URL=
)
PHP=(docker run "${SAFE[@]}" --init --network "$NET" --entrypoint php)
for setting in "${SETTINGS[@]}"; do PHP+=(-e "$setting"); done
PHP+=(
  -v "$ROOT/.docker/dev/php/php.ini:/usr/local/etc/php/php.ini:ro"
  -v "$WT/app-code/app:$APP/app"
  -v "$WT/app-code/httpdocs:$APP/httpdocs"
  -v "$WT/app-code/storage:$APP/storage"
)
IMAGE=(dev-strateg-export-products-php-fpm:1.0 -d memory_limit=1G)

[ "$MODE" = serve ] || exec "${PHP[@]}" --name "$PREFIX-$MODE-$$" "${IMAGE[@]}" "$@"

"${PHP[@]}" -d --name "$WEB" -e PHP_CLI_SERVER_WORKERS=4 -w "$APP/httpdocs" "${IMAGE[@]}" \
  -S 0.0.0.0:8000 ../app/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php \
  >/dev/null || { docker stop "$PROXY" >/dev/null; exit 1; }
echo "site: $APP_URL/opa-chirik"
echo "stop: docker stop $PROXY $WEB"
