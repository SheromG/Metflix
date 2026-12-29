FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc vite.config.js ./
RUN npm ci
COPY resources ./resources
RUN npm run build

FROM dunglas/frankenphp:1-php8.4-bookworm AS app
WORKDIR /app
RUN install-php-extensions zip && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .
COPY --from=assets /app/public/build ./public/build
COPY Caddyfile /etc/frankenphp/Caddyfile
ENV PORT=80 APP_NAME=Metflix APP_ENV=demo APP_DEBUG=false LOG_CHANNEL=stderr DB_CONNECTION=sqlite SESSION_DRIVER=cookie
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && php artisan view:cache \
    && touch database/database.sqlite \
    && php artisan migrate --seed --force \
    && (php artisan metflix:sync || true) \
    && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data database storage bootstrap/cache /data/caddy /config/caddy
USER www-data
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
