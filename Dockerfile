FROM php:7.4-fpm

ENV TZ=America/Bogota

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        default-mysql-client \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libxml2-dev \
        libzip-dev \
        unzip \
        wkhtmltopdf \
        zip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        gd \
        intl \
        mbstring \
        mysqli \
        opcache \
        pdo_mysql \
        soap \
        zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/prestame-erp.ini
COPY docker/configure-scriptcase.php /usr/local/bin/configure-scriptcase.php
COPY docker/entrypoint.sh /usr/local/bin/prestame-erp-entrypoint

RUN chmod +x /usr/local/bin/prestame-erp-entrypoint

WORKDIR /var/www/prestame-erp

COPY . /var/www/prestame-erp

RUN mkdir -p _lib/tmp _lib/file/cache _lib/file/doc _lib/file/img \
    && chown -R www-data:www-data _lib/tmp _lib/file \
    && find _lib/tmp _lib/file -type d -exec chmod 775 {} \;

ENTRYPOINT ["prestame-erp-entrypoint"]
CMD ["php-fpm"]
