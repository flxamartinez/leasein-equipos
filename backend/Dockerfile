# Imagen del backend: PHP 8.4 con Apache, lista para Laravel y PostgreSQL
FROM php:8.4-apache

# Extensión para PostgreSQL (pdo_pgsql) y unzip para que Composer descomprima paquetes
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Composer, copiado de su imagen oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Apache escucha en $PORT (Render lo define; en local vale 80) y sirve la carpeta public/
ENV PORT=80
RUN sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf \
    && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername \
    && a2enmod rewrite
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# Dependencias primero: si solo cambia el código, Docker reutiliza esta capa y el build es rápido.
# INSTALL_DEV=true agrega las herramientas de pruebas (en local); en producción se omiten.
ARG INSTALL_DEV=false
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader \
    $( [ "$INSTALL_DEV" = "true" ] || echo --no-dev )

# Código de la aplicación
COPY . .
# Laravel busca un .env al arrancar; la configuración real llega por variables de entorno,
# así que dejamos uno vacío para que no aparezcan avisos de "archivo no encontrado".
RUN composer dump-autoload --optimize $( [ "$INSTALL_DEV" = "true" ] || echo --no-dev ) \
    && touch .env \
    && chown -R www-data:www-data storage bootstrap/cache

# Script de arranque (se le quitan los saltos de línea de Windows por si acaso)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint && chmod +x /usr/local/bin/entrypoint

ENTRYPOINT ["entrypoint"]
CMD ["apache2-foreground"]