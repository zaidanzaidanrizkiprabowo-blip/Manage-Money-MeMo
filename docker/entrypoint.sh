#!/usr/bin/env sh
set -e

PORT="${PORT:-80}"

# Update Apache to listen on platform-assigned $PORT (Railway / Render)
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite database file exists when using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    if [ ! -f "$DB_PATH" ]; then
        touch "$DB_PATH"
    fi
    chown www-data:www-data "$DB_PATH"
fi

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Create storage symlink if missing
php artisan storage:link || true

# Run migrations automatically on boot
php artisan migrate --force

# Cache configuration, routes, and views for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
