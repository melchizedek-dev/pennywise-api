#!/usr/bin/env bash
# exit on error
set -o errexit

echo "Running composer install..."
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

echo "Caching configuration and routes..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Running database migrations..."
# The --force flag is required to run migrations in production
php artisan migrate --force