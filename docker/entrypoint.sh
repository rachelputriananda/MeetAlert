#!/bin/sh
set -e
cd /var/www/html

# Laravel reads config from real env vars; an empty .env keeps artisan happy.
[ -f .env ] || touch .env

mkdir -p storage/app/db storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache

# APP_KEY: from env, otherwise generated once and kept on the storage volume.
if [ -z "$APP_KEY" ]; then
    [ -s storage/app/.app_key ] || php -r 'echo "base64:".base64_encode(random_bytes(32));' > storage/app/.app_key
    APP_KEY="$(cat storage/app/.app_key)"
    export APP_KEY
fi

# Web Push VAPID keys: from env, otherwise generated once and kept on the volume
# (changing them invalidates every browser subscription).
if [ -z "$VAPID_PUBLIC_KEY" ] || [ -z "$VAPID_PRIVATE_KEY" ]; then
    if [ ! -s storage/app/.vapid ]; then
        php -r 'require "vendor/autoload.php"; $k = Minishlink\WebPush\VAPID::createVapidKeys(); echo $k["publicKey"], "\n", $k["privateKey"], "\n";' > storage/app/.vapid
        chmod 600 storage/app/.vapid
    fi
    VAPID_PUBLIC_KEY="$(sed -n 1p storage/app/.vapid)"
    VAPID_PRIVATE_KEY="$(sed -n 2p storage/app/.vapid)"
    export VAPID_PUBLIC_KEY VAPID_PRIVATE_KEY
fi
export VAPID_SUBJECT="${VAPID_SUBJECT:-${APP_URL:-https://meetalert.zafii.tech}}"

# SQLite database lives on the storage volume.
[ -f "$DB_DATABASE" ] || touch "$DB_DATABASE"

chown -R www-data:www-data storage bootstrap/cache

php artisan package:discover --ansi
php artisan config:cache
php artisan route:cache || true
php artisan view:cache

su -s /bin/sh www-data -c "php artisan migrate --force"

# Scheduler: meetings:send-reminders every minute.
( while true; do su -s /bin/sh www-data -c "php artisan schedule:run" >/dev/null 2>&1; sleep 60; done ) &

exec "$@"
