FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
        git unzip \
    && docker-php-ext-install pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-interaction --prefer-dist --no-progress --no-dev

EXPOSE 80

CMD ["sh", "-c", "set -e; composer install --no-interaction --prefer-dist --no-progress; if [ ! -f .env ]; then cp .env.docker .env; fi; if ! grep -q '^APP_KEY=base64' .env; then php artisan key:generate --force; fi; until php artisan migrate --force; do echo 'migrate failed, retrying in 3s...'; sleep 3; done; exec php -S 0.0.0.0:80 -t public public/index.php"]
