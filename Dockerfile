FROM dunglas/frankenphp:1-php8.5

RUN install-php-extensions gd pdo_mysql zip pcntl opcache \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && chown -R www-data:www-data storage bootstrap/cache public /data /config

USER www-data
EXPOSE 8000

# Auto migrate + data awal setiap start (database belum ada saat build), lalu Octane. Skala kecil: 2 worker cukup.
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --class=InitialDataSeeder --force && exec php artisan octane:start --server=frankenphp --host=0.0.0.0 --port=8000 --workers=2 --max-requests=500"]
