# Деплой сервиса «Сальдо» (Laravel 13, PHP 8.4) на Railway через Docker.
FROM php:8.4-cli

# Системные пакеты и расширения PHP (pdo_sqlite включён в образе по умолчанию).
RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip libzip-dev \
 && docker-php-ext-install pdo pdo_mysql zip \
 && rm -rf /var/lib/apt/lists/*

# Composer из официального образа.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Зависимости без dev, подготовка SQLite-базы, прав на запись.
RUN composer install --no-dev --optimize-autoloader --no-interaction \
 && mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache \
 && touch database/database.sqlite \
 && chmod -R 775 storage bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false

# Миграции + учебные данные, затем запуск на порту, который выдаёт Railway.
CMD php artisan migrate --force --seed \
 && php artisan serve --host 0.0.0.0 --port ${PORT:-8080}
