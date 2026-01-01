FROM php:8.2-apache

# Apache mods
RUN a2enmod rewrite

# Install dependencies
RUN apt-get update && apt-get install -y \
    git zip unzip libpq-dev libicu-dev libzip-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo pdo_pgsql intl zip gd

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working dir
WORKDIR /var/www/html

# Copy apache virtual host (optional)
COPY  ./docker/default.conf    /etc/apache2/sites-available/000-default.conf

# Copy project files (use docker-compose bind mount in dev)
# If building a production image you would COPY . .
