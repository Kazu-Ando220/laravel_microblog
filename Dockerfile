FROM php:8.2-fpm

# 必要パッケージ
RUN apt-get update && apt-get install -y \
    nginx \
    default-mysql-client \
    zlib1g-dev \
    libzip-dev \
    libpq-dev \
    unzip \
    curl \
    && docker-php-ext-install pdo_mysql pdo_pgsql zip

# Composer
RUN curl -sS https://getcomposer.org/installer | php \
    && mv composer.phar /usr/local/bin/composer \
    && composer self-update

# Node.js
RUN curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# nginx設定（既存のものを流用・ポートだけ変更）
COPY docker/nginx/default.conf /etc/nginx/sites-available/default

WORKDIR /var/www

COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

RUN chown -R www-data:www-data storage bootstrap/cache

# 起動スクリプト
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh

EXPOSE 8080
CMD ["/start.sh"]