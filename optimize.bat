@echo off
:: DEEDS Optimization Script
:: This script optimizes the application for production

echo ===== DEEDS Optimization =====
echo.

echo [1/6] Clearing configuration cache...
call php artisan config:clear

echo [2/6] Caching configuration...
call php artisan config:cache

echo [3/6] Caching routes...
call php artisan route:cache

echo [4/6] Caching views...
call php artisan view:cache

echo [5/6] Optimizing Composer autoloader...
call composer dump-autoload --optimize --no-dev

echo [6/6] Clearing all caches...
call php artisan cache:clear
call php artisan view:clear
call php artisan route:clear

echo.
echo ===== Optimization Complete! =====
echo The application has been optimized for production.
pause
