FROM php:8.3-cli-alpine

# Install system dependencies and PHP extensions required by Laravel 13 + SQLite
RUN apk add --no-cache \
        bash \
        curl \
        git \
        icu-dev \
        libxml2-dev \
        libzip-dev \
        nodejs \
        npm \
        oniguruma-dev \
        postgresql-dev \
        sqlite \
        sqlite-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        intl \
        mbstring \
        pcntl \
        pdo_pgsql \
        pdo_sqlite \
        xml \
        zip

# Install Composer from the official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy dependency manifests first for better Docker layer caching
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader

COPY package.json package-lock.json ./
RUN npm ci

# Copy application source
COPY . .

# Finish Composer autoload generation and permissions
RUN composer dump-autoload --optimize \
    && chmod +x docker/entrypoint.sh \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 8000 5173

ENTRYPOINT ["sh", "docker/entrypoint.sh"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
