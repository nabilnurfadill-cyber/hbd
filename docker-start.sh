#!/bin/sh
set -e
# Wishes and photos live on the volume at /data so they survive redeploys.
mkdir -p /data/uploads
cp -n /var/www/html/public/uploads/.htaccess /data/uploads/
rm -rf /var/www/html/public/uploads
ln -s /data/uploads /var/www/html/public/uploads
ln -sf /data/wishes.db /var/www/html/writable/wishes.db
chown -R www-data:www-data /data /var/www/html/writable
sed -i "s/^Listen .*/Listen ${PORT:-8080}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT:-8080}>/" /etc/apache2/sites-available/000-default.conf
a2dismod -f mpm_event mpm_worker >/dev/null 2>&1 || true
a2enmod mpm_prefork >/dev/null
exec apache2-foreground
