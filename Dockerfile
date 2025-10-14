FROM php:8.3-apache

# install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Apache rewrite module
RUN a2enmod rewrite

# configuration files
COPY ./php/php.ini /usr/local/etc/php/php.ini

# application files
COPY ./php/src /var/www/html/

# permissions
RUN chown -R www-data:www-data /var/www/html/uploads