FROM php:8.3-apache

# Aktifkan OPcache & modul Apache rewrite + headers
RUN docker-php-ext-install opcache \
    && a2enmod rewrite headers

# Arahkan DocumentRoot Apache ke /var/www/html/public agar file konfigurasi terisolasi
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Konfigurasi PHP produksi (tanpa tampilkan error internal)
RUN { \
    echo 'display_errors=Off'; \
    echo 'log_errors=On'; \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=64'; \
    echo 'opcache.max_accelerated_files=4000'; \
    echo 'opcache.validate_timestamps=1'; \
} > /usr/local/etc/php/conf.d/maheer-prod.ini

WORKDIR /var/www/html
COPY public/ ./public/

RUN mkdir -p /var/www/html/storage/logs \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod -R 750 /var/www/html/storage

EXPOSE 80
