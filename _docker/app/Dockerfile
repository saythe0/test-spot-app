FROM php:8.4-fpm

# 1) Системные зависимости (минимально и без рекомендованных)
RUN apt-get update && apt-get install -y --no-install-recommends \
    apt-utils \
    curl ca-certificates \
    git \
    libicu-dev \
    libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    libzip-dev \
    unzip zip \
    libpq-dev \
 && rm -rf /var/lib/apt/lists/*

# 2) PHP extensions (параллельно)
# GD с поддержкой jpeg/freetype
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" \
    gd \
    pdo pdo_pgsql \
    intl \
    exif \
    bcmath \
    zip \
    pcntl \
    opcache

# 3) phpredis из PECL
RUN pecl install -o -f redis \
 && docker-php-ext-enable redis \
 && rm -rf /tmp/pear

# Composer
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN curl -sS https://getcomposer.org/installer | php -- \
    --filename=composer \
    --install-dir=/usr/local/bin

# PHP ini
COPY ./_docker/app/php.ini /usr/local/etc/php/conf.d/php.ini

WORKDIR /var/www
