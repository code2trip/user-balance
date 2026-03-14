# Dockerfile
FROM php:8.3-fpm

# Установка системных пакетов
RUN apt-get update && apt-get install -y \
    git curl libpq-dev zip unzip libonig-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_pgsql mbstring tokenizer xml

# Установка Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Создание рабочей директории
WORKDIR /var/www

# Копирование всех файлов проекта
COPY . .

# Установка зависимостей Laravel
RUN composer install

# Кэширование конфигурации
RUN php artisan config:cache

# Настройки прав
RUN chown -R www-data:www-data /var/www

EXPOSE 9000
CMD ["php-fpm"]
