FROM php:8.4-fpm-alpine

ARG APP_UID=1000
ARG APP_GID=1000

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN apk add --no-cache \
        bash \
        icu-dev \
        libzip-dev \
        unzip \
        zip \
    && docker-php-ext-install \
        intl \
        mysqli \
        opcache \
        pdo_mysql \
        zip

COPY docker/php/opcache.ini $PHP_INI_DIR/conf.d/opcache.ini

RUN addgroup -g ${APP_GID} app \
    && adduser -D -u ${APP_UID} -G app app \
    && sed -i 's/^user = .*/user = app/' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/^group = .*/group = app/' /usr/local/etc/php-fpm.d/www.conf \
    && mkdir -p /var/www /home/app/.composer \
    && chown -R app:app /var/www /home/app

WORKDIR /var/www

USER app
