FROM php:8.5-cli

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN install-php-extensions ds gmp zip \
    && echo "memory_limit=-1" > /usr/local/etc/php/conf.d/memory.ini

WORKDIR /app
