#!/usr/bin/env bash

# Volume をマウントすると storage/app/public が空になるため、必要なフォルダを起動のたびに用意する
mkdir -p /var/www/html/storage/app/public/spots
mkdir -p /var/www/html/storage/framework/cache/data
mkdir -p /var/www/html/storage/framework/sessions
mkdir -p /var/www/html/storage/framework/views
mkdir -p /var/www/html/storage/logs

# public/storage → storage/app/public のリンクが無ければ作る
if [ ! -L /var/www/html/public/storage ]; then
    /usr/bin/php /var/www/html/artisan storage:link --no-ansi -q
fi

# PHP（www-data）が書き込めるように持ち主を合わせる
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache