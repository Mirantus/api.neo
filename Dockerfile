#  Build Stage
FROM php:latest AS build
WORKDIR /app
COPY --from=composer:2.2 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN apt-get update && apt-get install -y zip libzip-dev apache2 libapache2-mod-wsgi-py3 && docker-php-ext-install zip
RUN composer install
COPY . .

# Production Stage
FROM php:5.5-apache AS production
COPY --from=build /app /var/www
RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli pdo pdo_mysql && a2enmod rewrite