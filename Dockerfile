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

FROM node:24-alpine AS ssr
WORKDIR /app
COPY --from=assets /app/node_modules ./node_modules
COPY --from=assets /app/bootstrap/ssr ./bootstrap/ssr
EXPOSE 13714
CMD ["node", "bootstrap/ssr/ssr.js"]

FROM dunglas/frankenphp:1-php8.4 AS app
RUN install-php-extensions pdo_pgsql intl zip pcntl opcache bcmath gd
WORKDIR /app
COPY --from=vendor /app /app
COPY --from=assets /app/public/build ./public/build
RUN rm -rf node_modules tests \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache
ENV OCTANE_SERVER=frankenphp
EXPOSE 8000
CMD ["php", "artisan", "octane:frankenphp", "--host=0.0.0.0", "--port=8000"]
