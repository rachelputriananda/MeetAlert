# MeetAlert production image (Coolify). PHP 8.3 + Apache, SQLite on the storage volume.
FROM php:8.3-apache-bookworm

ENV DEBIAN_FRONTEND=noninteractive \
    COMPOSER_ALLOW_SUPERUSER=1 \
    APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN apt-get update && apt-get install -y --no-install-recommends \
        unzip libzip-dev libicu-dev libonig-dev libgmp-dev libsqlite3-dev sqlite3 \
    && docker-php-ext-install -j"$(nproc)" pdo_sqlite zip intl bcmath gmp mbstring opcache \
    && rm -rf /var/lib/apt/lists/*

# Apache Debian memetakan /icons/ ke ikon bawaannya; matikan supaya public/icons aplikasi terlayani.
RUN a2enmod rewrite headers \
    && sed -ri 's!^(\s*Alias /icons/)!#\1!' /etc/apache2/mods-available/alias.conf \
    && echo 'ServerName localhost' > /etc/apache2/conf-enabled/servername.conf \
    && sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
    && printf 'opcache.enable=1\nopcache.validate_timestamps=0\nexpose_php=Off\nupload_max_filesize=8M\npost_max_size=8M\n' > /usr/local/etc/php/conf.d/zz-app.ini \
    && printf '<FilesMatch "^service-worker\\.js$">\n  Header set Cache-Control "no-cache"\n</FilesMatch>\n' > /etc/apache2/conf-enabled/meetalert-sw.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --no-autoloader --prefer-dist
COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && rm -f bootstrap/cache/packages.php bootstrap/cache/services.php \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh
EXPOSE 80
ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
