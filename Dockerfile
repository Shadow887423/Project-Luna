# Stage 1: Build Vite frontend assets
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json vite.config.js ./
RUN npm ci --no-audit --no-fund

COPY resources/ ./resources/
RUN npm run build

# Stage 2: Install production PHP dependencies
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --optimize-autoloader \
    --no-scripts

# Stage 3: Production PHP-FPM + Nginx runtime
FROM php:8.3-fpm-alpine

WORKDIR /var/www/html

RUN apk add --no-cache \
    nginx \
    gettext \
    ca-certificates \
    curl \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    openssl \
    postgresql-dev \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        pdo_pgsql \
        mbstring \
        bcmath \
        opcache \
        zip \
        intl \
    && rm -rf /var/cache/apk/*

COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-luna.ini
COPY docker/php/www-luna.conf /usr/local/etc/php-fpm.d/zz-luna.conf
COPY docker/nginx/default.conf.template /etc/nginx/templates/default.conf.template
COPY docker/entrypoint.sh /usr/local/bin/luna-entrypoint.sh

RUN sed -i 's/\r$//' /usr/local/bin/luna-entrypoint.sh \
    && chmod +x /usr/local/bin/luna-entrypoint.sh \
    && mkdir -p /run/nginx /var/log/nginx /var/www/html/storage/framework/cache \
       /var/www/html/storage/framework/sessions /var/www/html/storage/framework/views \
       /var/www/html/storage/logs /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && php artisan package:discover --ansi

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/luna-entrypoint.sh"]
