FROM php:8.4-cli

ARG WWWGROUP=1000
ARG WWWUSER=1000

RUN apt-get update && apt-get install -y git unzip libzip-dev sqlite3 \
    && docker-php-ext-install zip pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN groupadd --force -g ${WWWGROUP} sail \
    && useradd -ms /bin/bash --no-user-group -g ${WWWGROUP} -u ${WWWUSER} sail \
    && git config --system --add safe.directory /var/www/html

USER sail

WORKDIR /var/www/html