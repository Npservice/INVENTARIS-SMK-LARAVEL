# syntax=docker/dockerfile:1

FROM dunglas/frankenphp:1-php8.5-alpine AS base

RUN install-php-extensions gd pdo_mysql zip pcntl opcache \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

WORKDIR /app

# Tahap build: composer dan cache-nya tidak ikut ke image akhir.
FROM base AS build

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --optimize --no-dev

# Image akhir: hanya PHP + aplikasi. Folder yang perlu ditulis saja yang milik www-data.
FROM base AS app

COPY --from=build /app /app
COPY --from=build --chown=www-data:www-data /app/storage /app/storage
COPY --from=build --chown=www-data:www-data /app/bootstrap/cache /app/bootstrap/cache
COPY --from=build --chown=www-data:www-data /app/public /app/public
RUN chown -R www-data:www-data /data /config

USER www-data
EXPOSE 8000

# Auto migrate + data awal setiap start (database belum ada saat build), lalu Octane. Skala kecil: 2 worker cukup.
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --class=InitialDataSeeder --force && exec php artisan octane:start --server=frankenphp --host=0.0.0.0 --port=8000 --workers=2 --max-requests=500"]
