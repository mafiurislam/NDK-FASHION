#!/usr/bin/env bash
set -e

echo "==> Deploying Pantaloons Laravel + SQLite App on Hostinger..."

if [ ! -f .env ]; then
    cp .env.example .env
    echo "==> Created .env from .env.example"
fi

if [ ! -f database/database.sqlite ]; then
    if [ -f database/database.sqlite.seed ]; then
        cp database/database.sqlite.seed database/database.sqlite
        echo "==> Restored initial database/database.sqlite from seed template"
    else
        touch database/database.sqlite
        echo "==> Created empty database/database.sqlite"
    fi
    chmod 664 database/database.sqlite
fi

mkdir -p storage/framework/cache/data storage/framework/cache/locks storage/framework/sessions storage/framework/testing storage/framework/views storage/logs bootstrap/cache public/uploads/products public/uploads/banners public/uploads/brands public/uploads/categories public/uploads/branding
chmod -R 775 storage bootstrap/cache database public/uploads

if [ ! -f vendor/autoload.php ]; then
    composer install --no-dev --optimize-autoloader --no-interaction
fi

if grep -Eq '^APP_KEY=[[:space:]]*$' .env; then
    php artisan key:generate --force --no-interaction
fi

php artisan migrate --force --no-interaction
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Deployment complete! Admin Login: /admin/login (admin12345 / admin123)"
