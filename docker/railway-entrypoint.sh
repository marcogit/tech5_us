#!/usr/bin/env bash
set -euo pipefail

# Ensure strictly one Apache MPM (mpm_prefork) is enabled at runtime (Railway overlayfs safety)
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
ln -sf /etc/apache2/mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load
ln -sf /etc/apache2/mods-available/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf

# Configure Apache to listen on Railway's dynamic $PORT (defaults to 80)
PORT="${PORT:-80}"
sed -i "s/^Listen .*/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure mounted uploads volume exists, sync repo-bundled assets without overwriting runtime uploads, and fix permissions
mkdir -p /var/www/html/wp-content/uploads
if [ -d /usr/src/tech5-uploads ]; then
  cp -an /usr/src/tech5-uploads/. /var/www/html/wp-content/uploads/ || true
fi
chown -R www-data:www-data /var/www/html/wp-content/uploads || true

exec apache2-foreground
