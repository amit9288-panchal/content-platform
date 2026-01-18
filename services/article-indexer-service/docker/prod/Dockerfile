FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    curl \
    libonig-dev \
    && docker-php-ext-install pdo pdo_mysql zip bcmath sockets \
    && curl -sS https://getcomposer.org/installer | php -- \
       --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www


COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

CMD ["php", "artisan", "articles:consume-events"]
