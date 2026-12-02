FROM php:8.2-cli

# Installera systemberoenden som krävs för Composer och SQLite
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# Hämta Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Sätt arbetsmapp och kopiera in projektets filer
WORKDIR /var/www
COPY . .

# Installera PHP-paket (utan dev-beroenden för snabbare bygge)
RUN composer install --no-dev --optimize-autoloader

# Skapa SQLite-databasfilen och ge rätt skrivrättigheter
RUN touch database/database.sqlite && \
    chmod -R 775 storage bootstrap/cache database

# Exponera porten och starta Laravel med automatisk migrering
EXPOSE 8000
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}