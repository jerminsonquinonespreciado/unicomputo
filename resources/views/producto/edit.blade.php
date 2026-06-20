FROM php:8.2-cli

# Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    curl \
    libsqlite3-dev \
    sqlite3 \
    zip \
    && docker-php-ext-install pdo pdo_sqlite

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Crear carpeta de trabajo
WORKDIR /var/www

# Copiar archivos del proyecto
COPY . .

# Instalar dependencias de Laravel
RUN composer install --no-dev --optimize-autoloader

# Crear base de datos SQLite si no existe
RUN mkdir -p database && touch database/database.sqlite

# Dar permisos
RUN chmod -R 775 storage bootstrap/cache database

# Exponer puerto
EXPOSE 10000

# Comando de inicio
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=10000