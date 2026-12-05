FROM php:8.2-apache

# Instalar dependencias del sistema para PostgreSQL y limpiar caché
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql \
    && rm -rf /var/lib/apt/lists/*

# Habilitar mod_rewrite y AllowOverride All para que funcione .htaccess
RUN a2enmod rewrite \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Copiar los archivos de la aplicación al DocumentRoot de Apache
WORKDIR /var/www/html
COPY . /var/www/html/

# Asignar permisos adecuados al usuario de Apache
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80

# Configurar dinámicamente el puerto asignado por Render (${PORT:-80}) e iniciar Apache
CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
