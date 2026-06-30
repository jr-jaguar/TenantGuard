FROM php:8.5-cli-alpine

RUN apk add --no-cache --virtual .build-deps autoconf gcc g++ make oniguruma-dev \
    && docker-php-ext-install mbstring \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json ./
RUN composer install --no-interaction --no-progress --prefer-dist --optimize-autoloader

COPY . .

RUN composer dump-autoload --optimize

CMD ["php", "integration_demo.php"]
