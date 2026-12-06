#!/bin/bash
# Deploy script for JKT48 Database on shared hosting
# Run from ~/public_html via SSH

set -e

echo "=== Step 1: Fix storage permissions ==="
chmod -R 775 storage bootstrap/cache
echo "Done."

echo ""
echo "=== Step 2: Fix index.php paths ==="
cat > index.php << 'PHPEOF'
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/vendor/autoload.php';

(require_once __DIR__.'/bootstrap/app.php')
    ->handleRequest(Request::capture());
PHPEOF
echo "Done."

echo ""
echo "=== Step 3: Copy .htaccess to root ==="
cp public/.htaccess .htaccess
echo "Done."

echo ""
echo "=== Step 4: Pull latest code from GitHub ==="
git pull origin main
echo "Done."

echo ""
echo "=== Step 5: Clear Laravel caches ==="
php artisan config:clear
php artisan view:clear
php artisan route:clear
php artisan cache:clear || echo "cache:clear failed (non-fatal)"
echo "Done."

echo ""
echo "=== Step 6: Check DB config ==="
grep "^DB_" .env || echo "WARNING: No .env or no DB_ lines found!"

echo ""
echo "=== Step 7: Check pdo_mysql ==="
php -m | grep -i pdo_mysql || echo "WARNING: pdo_mysql extension not found!"

echo ""
echo "=== All steps complete. Test your homepage now. ==="
