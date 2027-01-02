# PHP 8.5 with a web server (FrankenPHP) in one image.
FROM dunglas/frankenphp:1-php8.5

RUN install-php-extensions pdo_mysql zip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Packages first: Docker reuses this step until composer.lock changes.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --no-dev --optimize

# Run as a normal user instead of root.
RUN chown -R www-data:www-data storage bootstrap/cache /config /data
USER www-data

# When the container starts: update the tables, cache the settings, start the server.
CMD ["sh", "-c", "php artisan migrate --force && php artisan optimize && exec frankenphp run --config /etc/caddy/Caddyfile"]
