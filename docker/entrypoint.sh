#!/bin/sh
set -eu

export PORT="${PORT:-8080}"

# Materialize Aiven CA certificate if provided via MYSQL_ATTR_SSL_CA_PEM
if [ -n "${MYSQL_ATTR_SSL_CA_PEM:-}" ]; then
    CA_TARGET="/tmp/aiven-ca.pem"
    if printf '%s' "$MYSQL_ATTR_SSL_CA_PEM" | grep -q "BEGIN CERTIFICATE"; then
        printf '%s\n' "$MYSQL_ATTR_SSL_CA_PEM" > "$CA_TARGET"
    else
        printf '%s' "$MYSQL_ATTR_SSL_CA_PEM" | base64 -d > "$CA_TARGET"
    fi
    chmod 644 "$CA_TARGET"
    export MYSQL_ATTR_SSL_CA="$CA_TARGET"
fi

# Render Nginx virtual host using Render's assigned PORT
mkdir -p /etc/nginx/http.d
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/http.d/default.conf

# Ensure runtime writable directories belong to www-data
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Clear stale caches and build optimized caches when APP_KEY is set
if [ -n "${APP_KEY:-}" ]; then
    php artisan config:clear
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

# Safe idempotent boot-time migration & canonical confession initialization
# (preferred on Render Free plan where preDeployCommand / Shell are unavailable)
if [ "${RUN_MIGRATIONS_ON_BOOT:-false}" = "true" ]; then
    php artisan migrate --force
    php artisan luna:init-confession
fi

# Start PHP-FPM in background and keep Nginx in foreground
php-fpm -D
exec nginx -g "daemon off;"
