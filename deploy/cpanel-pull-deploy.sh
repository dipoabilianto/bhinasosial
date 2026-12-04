#!/usr/bin/env bash
#
# Deploy cPanel dengan model PULL: dijalankan cron setiap beberapa menit.
# GitHub Actions hanya membangun branch "production" (berisi public/build).
# Server tidak menerima koneksi SSH dari GitHub.
#
# Contoh cron:
#   */3 * * * * /home/natali877/bhinasosial-app/deploy/cpanel-pull-deploy.sh >> /home/natali877/bhinasosial-app/storage/logs/deploy.log 2>&1
#
set -Eeuo pipefail

APP_DIR="${APP_DIR:-$HOME/bhinasosial-app}"
BRANCH="${BRANCH:-production}"
PHP=/usr/local/bin/php
COMPOSER=/home/natali877/.local/bin/composer

cd "$APP_DIR"

echo "[$(date '+%F %T')] check $BRANCH"

git -c pack.threads=1 -c fetch.parallelism=1 fetch --prune origin "$BRANCH" --quiet
LOCAL=$(git rev-parse HEAD)
REMOTE=$(git rev-parse "origin/$BRANCH")

if [ "$LOCAL" = "$REMOTE" ]; then
    exit 0
fi

echo "[$(date '+%F %T')] deploying $REMOTE (from $LOCAL)"

if [ -x deploy/cpanel-backup.sh ]; then
    bash deploy/cpanel-backup.sh
fi

"$PHP" artisan down --retry=30 >/dev/null 2>&1 || true
trap '"$PHP" artisan up >/dev/null 2>&1 || true' EXIT

git reset --hard "origin/$BRANCH"

"$COMPOSER" install --no-dev --optimize-autoloader --no-interaction --no-scripts
"$PHP" artisan package:discover --ansi
"$PHP" artisan migrate --force

# storage:link via ln (exec/proc_open dimatikan di cPanel, artisan storage:link gagal)
if [ ! -e public/storage ]; then
    ln -s "$APP_DIR/storage/app/public" public/storage
fi

"$PHP" artisan optimize:clear
"$PHP" artisan config:cache
"$PHP" artisan route:cache
"$PHP" artisan view:cache

chmod -R ug+rwX storage bootstrap/cache

"$PHP" artisan up
trap - EXIT

echo "[$(date '+%F %T')] deploy selesai: $REMOTE"
