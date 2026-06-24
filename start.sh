#!/usr/bin/env sh
set -e

cd /var/www

if [ ! -f .env ]; then
  cp .env.example .env
fi

mkdir -p database storage/framework/{cache,sessions,views} bootstrap/cache
touch database/database.sqlite

# Default SQLite path for Render / Docker if not provided
if ! grep -q "^DB_DATABASE=" .env; then
  echo "DB_DATABASE=/var/www/database/database.sqlite" >> .env
fi

php artisan key:generate --force
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear || true

php artisan migrate --force
php artisan db:seed --force

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
