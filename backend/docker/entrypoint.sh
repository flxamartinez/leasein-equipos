#!/bin/sh
set -e

## Clave temporal
if [ -z "$APP_KEY" ]; then
    APP_KEY="$(php artisan key:generate --show --no-ansi)"
    export APP_KEY
fi

##
intentos=0
until php artisan migrate --force --no-interaction; do
    intentos=$((intentos + 1))
    if [ "$intentos" -ge 10 ]; then
        echo "No se pudo conectar a la base de datos." >&2
        exit 1
    fi
    echo "Base de datos no disponible, reintento en 3 segundos..."
    sleep 3
done

## Datos prueba
php artisan db:seed --force --no-interaction

# 4. En producción se cachean la configuración y las rutas para responder más rápido.
if [ "$APP_ENV" = "production" ]; then
    php artisan optimize
fi

# 5. Apache corre como www-data y necesita escribir en storage/ y bootstrap/cache/.
chown -R www-data:www-data storage bootstrap/cache

exec "$@"