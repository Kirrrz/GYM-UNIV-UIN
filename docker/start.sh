#!/usr/bin/env bash
set -e

if [ -z "$APP_KEY" ]; then
    echo "Warning: APP_KEY is not set. Generating an ephemeral key..."
    php artisan key:generate --force --no-interaction
fi

php artisan storage:link --force || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

if [ "${RUN_SEED:-false}" = "true" ]; then
    php artisan db:seed --force --no-interaction
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
