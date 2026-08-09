#!/bin/sh
set -eu

APP_ROOT="${APP_ROOT:-/var/www/prestame-erp}"

mkdir -p "$APP_ROOT/_lib/tmp" "$APP_ROOT/_lib/file/cache" "$APP_ROOT/_lib/file/doc" "$APP_ROOT/_lib/file/img"
chown -R www-data:www-data "$APP_ROOT/_lib/tmp" "$APP_ROOT/_lib/file" 2>/dev/null || true

if [ -n "${SC_DB_HOST:-}" ] || [ -n "${SC_DB_NAME:-}" ] || [ -n "${SC_DB_USER:-}" ]; then
    php /usr/local/bin/configure-scriptcase.php
else
    echo "SC_DB_* variables not set; keeping existing Scriptcase database configuration."
fi

exec docker-php-entrypoint "$@"
