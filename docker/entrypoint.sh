#!/bin/sh
set -e

# Cache configuration, routes, and views
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations and seed
if [ "$APP_ENV" != "local" ]; then
    echo "Running migrations..."
    php artisan migrate --force
    
    # Jalankan seed hanya jika diperlukan
    echo "Running seeds..."
    php artisan db:seed --force || echo "Seeding failed, but continuing..."
fi

# Ensure storage link is correct
rm -rf /var/www/html/public/storage
php artisan storage:link --force

# Create QR directory if not exists (inside the mounted volume)
mkdir -p /var/www/html/storage/app/public/qr

# Ensure permissions for the entire storage folder
# This is important when using volumes
chown -R www-data:www-data /var/www/html/storage
chmod -R 775 /var/www/html/storage

# Start Supervisor
exec supervisord -c /etc/supervisord.conf
