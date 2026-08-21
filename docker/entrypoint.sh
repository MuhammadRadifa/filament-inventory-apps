#!/bin/sh
set -e

cd /var/www/html

if [ ! -d vendor ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q "^APP_KEY=base64" .env; then
    php artisan key:generate --force
fi

echo "Waiting for database..."
until php artisan migrate:status >/dev/null 2>&1; do
    php artisan migrate --force >/dev/null 2>&1 && break
    sleep 2
done

php artisan migrate --force
php artisan db:seed --force || true

php artisan config:cache
php artisan route:cache

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
