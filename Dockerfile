FROM php:8.1-apache

RUN apt-get update && apt-get install -y \
    libpng-dev unzip curl \
    && docker-php-ext-install pdo pdo_mysql gd \
    && a2enmod rewrite \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && rm -rf /var/lib/apt/lists/*

COPY apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN mkdir -p templates_c cache && chmod 777 templates_c cache
RUN chown -R www-data:www-data /var/www/html
