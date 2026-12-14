#!/bin/sh
set -e

# Solo cuando arranca Apache (no al ejecutar otros comandos con "docker compose run")
if [ "$1" = "apache2-foreground" ]; then
  echo "Aplicando migraciones..."
  php artisan migrate --force
  php artisan storage:link --force > /dev/null 2>&1 || true
  chown -R www-data:www-data storage bootstrap/cache
fi

exec "$@"