#!/bin/bash
set -e
cd /home/u967105144/domains/westerncollection.ahbbm.in

mkdir -p bootstrap/cache database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs public_html/assets/uploads

touch database/database.sqlite
chmod -R 777 bootstrap/cache storage database public_html/assets/uploads
chmod 666 database/database.sqlite

php artisan migrate:fresh --seed --force
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "SETUP_COMPLETED_SUCCESSFULLY"
