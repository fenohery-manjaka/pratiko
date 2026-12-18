#!/usr/bin/env bash
# Mise en ligne de pratiko sur le VPS : lancé par GitHub Actions (deploy.yml)
# ou à la main, depuis le dossier de l'application : bash deploy/deploy.sh
set -euo pipefail

APP_DIR="${APP_DIR:-/var/www/pratiko}"
BRANCH="${BRANCH:-main}"

cd "$APP_DIR"

echo "→ Mode maintenance"
php artisan down --retry=30 || true
trap 'php artisan up' EXIT

echo "→ Code"
git fetch --prune origin "$BRANCH"
git reset --hard "origin/$BRANCH"

echo "→ Dépendances PHP"
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

echo "→ Assets (Vite)"
npm ci --no-audit --no-fund
npm run build

echo "→ Base de données"
php artisan migrate --force

echo "→ Caches Laravel"
php artisan optimize
php artisan storage:link 2>/dev/null || true

echo "→ Cache des pages publiques"
php artisan pratiko:flush-page-cache

echo "→ File d'attente (les e-mails) : redémarrage des workers"
php artisan queue:restart

echo "✓ Mise en ligne terminée"
