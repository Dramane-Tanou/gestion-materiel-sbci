# Utiliser PHP avec FPM et Composer
FROM php:8.2-cli

# Installer extensions nécessaires
RUN apt-get update && apt-get install -y \
    unzip git libpq-dev libpng-dev libjpeg-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql gd

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Créer dossier app
WORKDIR /app

# Copier projet
COPY . .

# Installer dépendances Laravel
RUN composer install --no-dev --optimize-autoloader \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache

# Générer la clé si absente
RUN php artisan key:generate --force || true

# Exposer port Render
EXPOSE 10000

# Démarrer Laravel
CMD php artisan migrate --force && php artisan serve --host 0.0.0.0 --port 10000
