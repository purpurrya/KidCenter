FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.ts tsconfig.json ./
COPY resources ./resources
RUN npm run build

FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

FROM node:24-bookworm-slim AS ssr
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --omit=dev --omit=optional

FROM dunglas/frankenphp:1-php8.4 AS prod
RUN install-php-extensions pdo_pgsql intl zip pcntl opcache bcmath gd \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'upload_max_filesize = 20M\npost_max_size = 25M\nmemory_limit = 256M\n' > "$PHP_INI_DIR/conf.d/app.ini"
COPY --from=ssr /usr/local/bin/node /usr/local/bin/node
WORKDIR /app
COPY --from=vendor /app /app
COPY --from=ssr /app/node_modules ./node_modules
COPY --from=assets /app/public/build ./public/build
COPY --from=assets /app/bootstrap/ssr ./bootstrap/ssr
RUN rm -rf tests \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache
ENV OCTANE_SERVER=frankenphp
EXPOSE 8000 13714
CMD ["php", "artisan", "octane:frankenphp", "--host=0.0.0.0", "--port=8000"]
