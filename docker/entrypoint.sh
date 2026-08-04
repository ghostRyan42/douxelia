#!/bin/sh
set -e

# Les caches sont construits au démarrage du conteneur, pas au build : ils
# dépendent du .env monté sur le serveur, absent au moment de la construction.
if [ "${DOUXELIA_SKIP_CACHE:-0}" != "1" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

exec "$@"
