#!/usr/bin/env bash
#
# Script de déploiement, à placer sur le serveur dans le répertoire qui
# contient compose.yml, .env et .env.deploy. La CI ne fait que l'appeler :
#
#   ./deploy.sh <tag> [--skip-migrations]
#
# Le lancer à la main fonctionne tout aussi bien — utile pour un premier
# déploiement ou un retour arrière.

set -euo pipefail

TAG="${1:-latest}"
SKIP_MIGRATIONS="${2:-}"

cd "$(dirname "$0")"

if [[ ! -f .env ]]; then
    echo "Erreur : .env absent. Le copier depuis .env.example et le renseigner." >&2
    exit 1
fi

if [[ ! -f .env.deploy ]]; then
    echo "Erreur : .env.deploy absent (REGISTRY_IMAGE, DB_PASSWORD, …)." >&2
    exit 1
fi

export IMAGE_TAG="$TAG"
set -a
# shellcheck disable=SC1091
source .env.deploy
set +a

echo "→ Récupération des images (tag ${TAG})"
docker compose pull app ssr

echo "→ Démarrage de la base"
docker compose up -d db

# `--no-deps` : la base tourne déjà, inutile de démarrer le reste pour une
# commande ponctuelle.
if [[ "$SKIP_MIGRATIONS" != "--skip-migrations" ]]; then
    echo "→ Migrations"
    docker compose run --rm --no-deps app php artisan migrate --force
else
    echo "→ Migrations ignorées (demandé explicitement)"
fi

echo "→ Bascule des conteneurs"
docker compose up -d --remove-orphans

echo "→ Nettoyage des images sans tag"
docker image prune -f >/dev/null

echo "→ État"
docker compose ps

echo
echo "Déployé en ${TAG}."
