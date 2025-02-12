#!/bin/sh

# Tunggu koneksi database (opsional, jika sering error karena belum ready)
echo "Menunggu database..."
sleep 10

# Jalankan perintah Artisan
php artisan config:clear
php artisan cache:clear
php artisan storage:link
php artisan key:generate

# Jalankan Supervisor
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf

