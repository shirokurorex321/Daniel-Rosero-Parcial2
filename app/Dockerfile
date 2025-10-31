FROM php:8.2-apache

# Instalar extensiones PHP necesarias
RUN docker-php-ext-install pdo pdo_mysql

# Ajustar DirectoryIndex para que ui.php se sirva por defecto
RUN sed -ri "s/DirectoryIndex\s+.*/DirectoryIndex ui.php index.php index.html/" /etc/apache2/mods-enabled/dir.conf || true

# Copiar archivos de la aplicación
COPY . /var/www/html/

# Configurar permisos
RUN chown -R www-data:www-data /var/www/html

# Exponer puerto 80
EXPOSE 80