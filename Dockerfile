# syntax=docker/dockerfile:1.7
#
# Deux images sont produites depuis ce fichier, à partir des mêmes étapes de
# build — elles proviennent donc toujours du même commit :
#
#   --target app  : l'application (FrankenPHP sert les assets et PHP)
#   --target ssr  : le serveur de rendu Inertia
#
# ---------------------------------------------------------------------------
# Étape 1 — assets front : bundle client + bundle SSR
# ---------------------------------------------------------------------------
FROM node:22-alpine AS assets

WORKDIR /build

# Couche mise en cache tant que les dépendances ne changent pas.
COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js tailwind.config.js ./
COPY resources ./resources

RUN npm run build:client && npm run build:ssr

# ---------------------------------------------------------------------------
# Étape 2 — dépendances PHP
# ---------------------------------------------------------------------------
FROM composer:2 AS vendor

WORKDIR /build

# Idem : vendor/ n'est reconstruit que si composer.lock bouge.
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --prefer-dist \
        --no-interaction

COPY . .

# `dump-autoload` déclenche package:discover, qui démarre l'application. Elle
# doit donc pouvoir booter sans .env ni base de données — c'est garanti par
# AppServiceProvider, qui tolère une base injoignable.
RUN composer dump-autoload --optimize --classmap-authoritative --no-interaction

# ---------------------------------------------------------------------------
# Étape 3 — image applicative
# ---------------------------------------------------------------------------
FROM dunglas/frankenphp:1-php8.3-alpine AS app

WORKDIR /app

RUN install-php-extensions \
        pdo_mysql \
        bcmath \
        intl \
        gd \
        exif \
        zip \
        opcache \
    && apk add --no-cache mysql-client curl

COPY docker/php.ini /usr/local/etc/php/conf.d/99-douxelia.ini
COPY docker/Caddyfile /etc/caddy/Caddyfile
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

COPY --from=vendor /build /app
COPY --from=assets /build/public/build /app/public/build

# `storage/app/public` est monté en volume : le lien symbolique, lui, doit
# exister dans l'image.
RUN rm -rf /app/public/storage \
    && ln -s /app/storage/app/public /app/public/storage \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache

ENTRYPOINT ["entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

# ---------------------------------------------------------------------------
# Étape 4 — serveur de rendu SSR
# ---------------------------------------------------------------------------
# Le bundle est autonome (`ssr.noExternal` dans vite.config.js) : aucun
# node_modules n'est nécessaire à l'exécution.
FROM node:22-alpine AS ssr

WORKDIR /srv

COPY --from=assets /build/bootstrap/ssr/ssr.js ./ssr.js

USER node
EXPOSE 13714

CMD ["node", "ssr.js"]
