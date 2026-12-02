FROM node:20-alpine AS frontend-builder
 
WORKDIR /app
 
COPY package.json package-lock.json* vite.config.js ./
 
RUN npm install
 
COPY resources/ resources/
COPY app/ app/
COPY public/ public/
 
RUN npm run build
 
FROM php:8.2-apache
 
WORKDIR /var/www/html
 
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    libonig-dev \
    libxml2-dev \
    default-mysql-client \
&& docker-php-ext-configure gd --with-freetype --with-jpeg \
&& docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip
 
RUN a2enmod rewrite
 
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
 
RUN echo "upload_max_filesize = 300M\n\
post_max_size = 512M\n\
memory_limit = 2048M\n\
max_execution_time = 600\n\
max_input_time = 600\n\
max_file_uploads = 20\n\
output_buffering = 4096\n\
display_errors = Off" > /usr/local/etc/php/conf.d/uploads.ini
 
RUN echo "LimitRequestBody 0" > /etc/apache2/conf-available/upload-limit.conf \
&& a2enconf upload-limit
 
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
 
COPY . .
 
RUN if [ -d "app/services" ]; then mv app/services app/Services; fi
 
COPY --from=frontend-builder /app/public/build public/build
 
RUN composer update openspout/openspout --no-interaction --optimize-autoloader --no-dev \
&& php -r "require 'vendor/autoload.php'; if (!class_exists(OpenSpout\Reader\XLSX\Reader::class)) { fwrite(STDERR, 'OpenSpout missing!\n'); exit(1); }"
 
RUN echo '#!/bin/bash\n\
echo "⏳ Attente de MySQL et exécution des migrations..."\n\
while ! php artisan migrate --force; do\n\
    echo "⚠️ Base de données pas encore prête, nouvelle tentative dans 3 secondes..."\n\
    sleep 3\n\
done\n\
echo "✅ Base de données prête et migrations terminées !"\n\
\n\
echo "👤 Création du compte administrateur..."\n\
php artisan db:seed --force\n\
\n\
echo "🧹 Nettoyage du cache..."\n\
php artisan optimize:clear\n\
php artisan view:cache\n\
\n\
echo "🔧 Fixation des permissions..."\n\
mkdir -p /var/www/html/storage/logs /var/www/html/storage/framework/cache /var/www/html/storage/framework/sessions /var/www/html/storage/framework/views /var/www/html/bootstrap/cache\n\
touch /var/www/html/storage/logs/laravel.log\n\
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache\n\
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache\n\
chmod 664 /var/www/html/storage/logs/laravel.log\n\
\n\
echo "🌐 Démarrage de Apache..."\n\
exec apache2-foreground' > /usr/local/bin/start.sh
 
RUN chmod +x /usr/local/bin/start.sh
 
EXPOSE 80
 
CMD ["/usr/local/bin/start.sh"]