# Multi-stage Dockerfile for DDD Building Blocks Bundle
# Stage 1: Base image with PHP 8.3
FROM php:8.3-fpm-alpine AS base

# Install system dependencies
RUN apk add --no-cache \
    git \
    unzip \
    libzip-dev \
    postgresql-dev \
    linux-headers \
    $PHPIZE_DEPS

# Install PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    zip \
    opcache

# Install PECL extensions
RUN pecl install redis xdebug && \
    docker-php-ext-enable redis xdebug

# Configure PHP
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Stage 2: Development environment
FROM base AS development

# Install development tools
RUN apk add --no-cache \
    bash \
    make

# Xdebug configuration for development
RUN echo "xdebug.mode=debug,coverage" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini && \
    echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini && \
    echo "xdebug.client_host=host.docker.internal" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

WORKDIR /app

# Create non-root user
RUN addgroup -g 1000 ddduser && \
    adduser -D -u 1000 -G ddduser ddduser

USER ddduser

CMD ["php-fpm"]

# Stage 3: Production environment
FROM base AS production

# Production PHP configuration
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# OPcache configuration for production
RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini && \
    echo "opcache.memory_consumption=256" >> /usr/local/etc/php/conf.d/opcache.ini && \
    echo "opcache.max_accelerated_files=20000" >> /usr/local/etc/php/conf.d/opcache.ini && \
    echo "opcache.validate_timestamps=0" >> /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /app

# Copy application files
COPY --chown=www-data:www-data . /app

# Install production dependencies only
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Create non-root user
RUN addgroup -g 1000 ddduser && \
    adduser -D -u 1000 -G ddduser ddduser && \
    chown -R ddduser:ddduser /app

USER ddduser

CMD ["php-fpm"]
