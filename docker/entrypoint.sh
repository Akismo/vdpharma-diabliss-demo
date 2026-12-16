#!/bin/sh
set -e

cd /var/www/html

# Render expose l'URL publique du service dans RENDER_EXTERNAL_URL.
if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# Configuration mise en cache à partir des variables d'environnement Render.
php artisan config:clear
php artisan config:cache

# Base de données : migrations puis contenus de démonstration si la base est vide.
php artisan migrate --force
php artisan demo:seed-if-empty

php artisan view:clear
php artisan view:cache
php artisan route:clear
php artisan route:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
