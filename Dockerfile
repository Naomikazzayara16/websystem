# Use PHP 8.2 FPM Alpine as base image
FROM php:8.2-fpm-alpine

# Add repository
RUN echo "https://dl-cdn.alpinelinux.org/alpine/v3.18/main" >> /etc/apk/repositories && \
    echo "https://dl-cdn.alpinelinux.org/alpine/v3.18/community" >> /etc/apk/repositories

# Install system dependencies
RUN apk update && apk add --no-cache \
    nginx \
    supervisor \
    postgresql-dev \
    libzip-dev \
    libpng-dev \
    zip \
    unzip \
    git \
    linux-headers \
    curl \
    libxml2-dev \
    oniguruma-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    zlib-dev \
    shadow

# Create necessary directories for supervisor
RUN mkdir -p /var/log/supervisor && \
    mkdir -p /etc/supervisor/conf.d

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    pdo \
    pdo_mysql \
    pdo_pgsql \
    zip \
    exif \
    pcntl \
    gd \
    bcmath \
    intl \
    opcache

# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy Laravel files
COPY . .

# Install dependencies
RUN composer install --optimize-autoloader --no-dev

# Copy configuration files
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/custom.ini

# Create storage directory symlink
RUN php artisan storage:link

# Set proper permissions
RUN mkdir -p /var/www/html/storage/app/public/files/employee/images && \
    chmod 777 /var/www/html/storage && \
    chmod -R 777 /var/www/html/storage/app && \
    chmod -R 777 /var/www/html/storage/app/public && \
    chmod -R 777 /var/www/html/storage/framework && \
    chmod -R 777 /var/www/html/storage/logs && \
    chmod -R 777 /var/www/html/bootstrap/cache && \
    chmod -R 777 /var/www/html/public && \
    chown -R www-data:www-data /var/www/html && \
    # Ensure nginx can access these directories
    chgrp -R nginx /var/www/html/storage /var/www/html/public

# Generate application key
RUN php artisan key:generate

# Expose port 80
EXPOSE 80

# Start supervisord
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
