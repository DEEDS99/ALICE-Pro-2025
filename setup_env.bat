@echo off
echo Setting up environment for ALICE Pro...

:: Set PHP path
set PHP_PATH=C:\xampp\php

:: Add PHP to PATH
set PATH=%PHP_PATH%;%PATH%

:: Set PHP_INI_SCAN_DIR to use our custom PHP configuration
set PHP_INI_SCAN_DIR=%~dp0

echo Environment setup complete.
echo.
echo Running database migrations...

:: Run migrations with our custom PHP configuration
"%PHP_PATH%\php.exe" -c "%~dp0custom-php.ini" artisan migrate:fresh --seed

if %ERRORLEVEL% NEQ 0 (
    echo Failed to run migrations.
    pause
    exit /b 1
)

echo.
echo Setup completed successfully!
pause
