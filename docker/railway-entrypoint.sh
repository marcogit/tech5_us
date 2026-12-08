#!/usr/bin/env bash
set -euo pipefail

# Configure Apache to listen on Railway's dynamic $PORT (defaults to 80)
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure mounted uploads volume is writable by Apache
mkdir -p /var/www/html/wp-content/uploads
chown -R www-data:www-data /var/www/html/wp-content/uploads || true

exec apache2-foreground
