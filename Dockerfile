FROM php:8.3-apache-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd intl mbstring pdo_mysql mysqli zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts \
    && cp config/app_local.example.php config/app_local.php \
    && mkdir -p logs tmp/cache/models tmp/cache/persistent tmp/cache/views tmp/sessions \
        webroot/uploads/content-blocks webroot/uploads/avatars \
    && ln -s ../uploads/content-blocks webroot/content-blocks/uploads \
    && chown -R www-data:www-data logs tmp webroot/uploads \
    && chmod -R u+rwX,g+rwX logs tmp webroot/uploads \
    && sed -i 's/^Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's#DocumentRoot /var/www/html#DocumentRoot /var/www/html/webroot#' /etc/apache2/sites-available/000-default.conf \
    && printf '%s\n' '<Directory /var/www/html/webroot>' '    AllowOverride All' '    Require all granted' '</Directory>' \
        > /etc/apache2/conf-available/cakephp.conf \
    && a2enconf cakephp

ENV PORT=10000 \
    DEBUG=false

EXPOSE 10000

# On start: write the optional database CA certificate, prepare the database (fresh install or
# pending migrations, see scripts/PrepareDatabase.php), then start Apache.
CMD ["sh", "-c", "if [ -n \"$AIVEN_CA_CERT_B64\" ]; then printf '%s' \"$AIVEN_CA_CERT_B64\" | base64 -d > /tmp/aiven-ca.pem || exit 1; chmod 644 /tmp/aiven-ca.pem; fi; php scripts/PrepareDatabase.php || exit 1; chown -R www-data:www-data tmp logs; mkdir -p webroot/uploads/content-blocks webroot/uploads/avatars && chown www-data:www-data webroot/uploads webroot/uploads/content-blocks webroot/uploads/avatars && exec apache2-foreground"]
