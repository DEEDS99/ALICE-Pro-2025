@echo off
:: Start DEEDS Application

echo Starting DEEDS Application...
echo.

echo 1. Starting PHP development server...
start "" "http://localhost:8000"
php -S localhost:8000 -t public

:: If the above fails, try alternative methods
echo.
echo If the application doesn't open automatically, please visit:
echo http://localhost:8000
echo.
pause
