FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    unzip git curl libsqlite3-dev sqlite3 zip nodejs npm \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm install && npm run build

RUN mkdir -p database storage bootstrap/cache \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

RUN chmod +x /var/www/start.sh

EXPOSE 10000

CMD ["/var/www/start.sh"]
