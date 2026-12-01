#!/bin/sh
# Container entrypoint: prepare Laravel, then start Apache in the foreground.
set -e
cd /var/www/html

export PORT="${PORT:-10000}"

# SQLite file (recreated on every fresh container) + writable dirs
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database
[ -f database/database.sqlite ] || touch database/database.sqlite

# If APP_KEY was not provided as an environment variable, generate a temporary one
if [ -z "$APP_KEY" ]; then
    export APP_KEY="$(php artisan key:generate --show)"
    echo "WARNING: APP_KEY not set - using a temporary key (sessions reset on restart)."
fi

php artisan package:discover --ansi
php artisan migrate --force
php artisan db:seed --force      # idempotent: skips when users already exist

# Cache config/routes/views (bakes the env vars in, so Apache does not need them)
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
