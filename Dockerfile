FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libpq-dev libonig-dev libzip-dev zip unzip git \
    && docker-php-ext-configure gd --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql pdo_pgsql mbstring zip pcntl exif \
    && pecl install redis-5.3.7 \
    && docker-php-ext-enable redis \
    && pecl install xdebug-3.1.6 || true \
    && docker-php-ext-enable xdebug || true \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# user permissions
RUN usermod -u 1000 www-data

# expose fastcgi port
EXPOSE 9000

CMD ["php-fpm"]
