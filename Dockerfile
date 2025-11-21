FROM php:8.3-fpm

# PHP extensions and system dependencies
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libicu-dev libonig-dev libxml2-dev \
 && docker-php-ext-install pdo pdo_mysql zip intl \
 && rm -rf /var/lib/apt/lists/*

 # Composer
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html

# entrypoint (Laravel auto-setup)
COPY docker/php/entrypoint.sh /usr/local/bin/app-entrypoint
RUN chmod +x /usr/local/bin/app-entrypoint
ENTRYPOINT ["/usr/local/bin/app-entrypoint"]
CMD ["php-fpm"]

# convertion CRLF to LF for entrypoint script
RUN apt-get update && apt-get install -y dos2unix
RUN dos2unix /usr/local/bin/app-entrypoint

# Node.js (Vite)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
RUN apt-get install -y nodejs

# install frontend dependencies and build assets
RUN cd /var/www/html && \
    if [ -f package.json ]; then npm install && npm run build; fi
