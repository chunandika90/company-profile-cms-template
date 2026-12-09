#!/bin/bash
# Jalankan website (8080) dan CMS (8081) di lokal.
set -e
cd "$(dirname "$0")/.."
php tools/migrate.php
php -S 127.0.0.1:8081 -t cms cms/router.php &
CMS_PID=$!
trap 'kill $CMS_PID' EXIT
php -S 127.0.0.1:8080 -t website website/router.php
