@echo off
echo Stopping Apache...
net stop Apache2.4
if %errorlevel% neq 0 (
    echo Failed to stop Apache. Please run as administrator.
    pause
    exit /b 1
)

echo.
echo Verifying Apache configuration...
"C:\xampp\apache\bin\httpd.exe" -t
if %errorlevel% neq 0 (
    echo.
    echo Error in Apache configuration. Please check the configuration files.
    pause
    exit /b 1
)

echo.
echo Starting Apache...
net start Apache2.4
if %errorlevel% neq 0 (
    echo Failed to start Apache. Please check the error logs.
    pause
    exit /b 1
)

echo.
echo Apache restarted successfully!
echo You can now access DEEDS at: http://deeds.local
pause
