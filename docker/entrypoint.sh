#!/bin/sh
set -e

echo "==> Caching config..."
php artisan config:cache

echo "==> Starting supervisord..."
exec /usr/bin/supervisord -c /etc/supervisord.conf
