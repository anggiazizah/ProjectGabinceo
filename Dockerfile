FROM php:8.3-fpm

# pdo_pgsql : koneksi ke PostgreSQL
# zip, gd   : dibutuhkan phpoffice/phpspreadsheet (ekspor Excel/PDF pada halaman Laporan)
RUN apt-get update && apt-get install -y \
        git unzip libpq-dev libzip-dev libpng-dev libjpeg-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_pgsql zip gd \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
