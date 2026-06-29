FROM php:8.5-cli-alpine

RUN apk add --no-cache bash git openssh \
    && docker-php-ext-install bcmath \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /app

COPY composer.json ./
RUN composer install --no-interaction --no-scripts --no-progress --prefer-dist

COPY . .

RUN composer dump-autoload --optimize

CMD ["php", "integration_demo.php"]
