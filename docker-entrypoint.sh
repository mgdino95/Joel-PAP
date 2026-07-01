#!/bin/sh
set -e

echo "[$(date '+%Y-%m-%d %H:%M:%S')] entrypoint: Running database initialisation…"
php /var/www/html/init-db.php

echo "[$(date '+%Y-%m-%d %H:%M:%S')] entrypoint: Starting Apache…"
exec apache2ctl -D FOREGROUND
