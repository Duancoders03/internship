# Base image PHP-FPM
FROM php:8.2-fpm

# Cài các package cần thiết
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Cài composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Tạo thư mục project trong container
WORKDIR /var/www/html

# Copy file composer để cache dependencies
COPY composer.json composer.lock ./

# Cài dependencies Laravel
RUN composer install --no-scripts --no-autoloader

# Copy toàn bộ source code
COPY . .

# Chạy autoload sau khi copy hết source
RUN composer dump-autoload



# Phân quyền cho storage và bootstrap cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose cổng 9000 cho php-fpm
EXPOSE 9000

CMD ["php-fpm"]
