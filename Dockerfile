FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    curl-dev \
    libxml2-dev \
    libzip-dev \
    bash \
    nodejs \
    npm \
    make \
    gcc \
    icu-dev && \
    rm -rf /var/cache/apk/*


RUN docker-php-ext-install -j$(nproc) dom \
    curl \
    zip \
    intl && \
    docker-php-ext-enable intl

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./

RUN composer install --no-dev --optimize-autoloader --no-scripts

COPY . .

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache && \
    chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 9000

CMD ["php-fpm"]
