FROM php:8.1-apache
RUN docker-php-ext-install pdo_mysql
COPY docker/php/000-default.conf /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite
WORKDIR /var/www/html
