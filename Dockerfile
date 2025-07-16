# Force PHP 8.0 (official CakePHP 5.x requirement)
FROM php:8.0-apache

# Update system packages to latest security patches
RUN apt-get update && apt-get upgrade -y

# Install exact dependencies for CakePHP 5.1.6
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    libicu-dev \
    default-mysql-client \
    && docker-php-ext-install pdo_mysql mbstring zip gd intl opcache

# Configure PHP (matching XAMPP settings)
RUN echo "memory_limit=512M" > /usr/local/etc/php/conf.d/cakephp.ini

# Install Composer v2.2 (last stable for CakePHP 5.1.6)
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer --version=2.2.18 \
    && php -r "unlink('composer-setup.php');"

# Copy project files (preserve XAMPP file structure)
COPY . /var/www/html/

# Install dependencies with version lock
RUN composer install --no-dev --ignore-platform-reqs \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/tmp \
    && a2enmod rewrite