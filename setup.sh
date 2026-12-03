#!/usr/bin/env bash
#
# One-time setup: downloads the Laravel 12 skeleton, merges it with the
# project files in this repository (existing files are never overwritten),
# installs dependencies, builds assets and prepares the database.
#
# Requirements: PHP >= 8.2 (with sqlite, mbstring, xml, curl, zip), Composer, Node.js + npm.

set -euo pipefail
cd "$(dirname "$0")"

if [ -f artisan ]; then
    echo "Laravel skeleton already present - skipping download."
else
    composer create-project laravel/laravel:^12.0 .skeleton-tmp --no-install --no-scripts --prefer-dist --no-interaction
    cp -rn .skeleton-tmp/. ./
    rm -rf .skeleton-tmp
fi

# Files from the default skeleton that this project replaces (Vite -> laravel-mix, own views)
rm -f vite.config.js resources/js/bootstrap.js resources/views/welcome.blade.php
rm -rf resources/css

composer install --no-interaction

[ -f .env ] || cp .env.example .env
php artisan key:generate --ansi

mkdir -p database
touch database/database.sqlite
php artisan migrate:fresh --seed --force

npm install
npm run build

echo
echo "Done. Start the server with:  php artisan serve"
echo "Admin login:  admin@example.com / password"
