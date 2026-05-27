# Usamos la imagen oficial de PHP 8 con Apache (servidor web)
FROM php:8.2-apache

# Instalamos las librerías necesarias para que PHP pueda hablar con PostgreSQL
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Habilitamos el módulo de reescritura de Apache por si necesitas URLs limpias después
RUN a2enmod rewrite

# Copiamos todos tus archivos PHP de la carpeta actual al servidor dentro del contenedor
COPY . /var/www/html/

# Le damos permisos al servidor para que pueda leer tus archivos
RUN chown -R www-data:www-data /var/www/html

# Exponemos el puerto 80 para poder ver tu página en el navegador
EXPOSE 80