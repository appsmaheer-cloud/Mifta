FROM php:8.3-apache

# Install ekstensi PDO MySQL & OPcache
RUN docker-php-ext-install pdo_mysql opcache \
    && a2enmod rewrite headers

# Konfigurasi PHP produksi (tanpa tampilkan error internal)
RUN { \
    echo 'display_errors=Off'; \
    echo 'log_errors=On'; \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=64'; \
    echo 'opcache.max_accelerated_files=4000'; \
    echo 'opcache.validate_timestamps=1'; \
    echo 'session.cookie_httponly=1'; \
    echo 'session.use_strict_mode=1'; \
} > /usr/local/etc/php/conf.d/maheer-prod.ini

WORKDIR /var/www/html
COPY . /var/www/html/

RUN mkdir -p /var/www/html/storage/logs \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod -R 750 /var/www/html/storage

EXPOSE 80
