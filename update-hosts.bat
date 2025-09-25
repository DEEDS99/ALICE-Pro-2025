@echo off
:: Batch script to update Windows hosts file for ALICE Pro
:: Requires administrator privileges

echo Updating hosts file...

:: Check if running as administrator
net session >nul 2>&1
if %errorLevel% == 0 (
    echo Running with administrator privileges...
) else (
    echo Please run this script as administrator!
    pause
    exit /b 1
)

:: Backup current hosts file
set "hostsPath=%SystemRoot%\System32\drivers\etc\hosts"
set "backupPath=%SystemRoot%\System32\drivers\etc\hosts.bak"

if not exist "%backupPath%" (
    echo Creating backup of hosts file...
    copy "%hostsPath%" "%backupPath%"
)

:: Check if entry already exists
findstr /i "deeds.local" "%hostsPath%" >nul
if %errorLevel% == 0 (
    echo DEEDS entry already exists in hosts file.
) else (
    echo Adding DEEDS to hosts file...
    echo. >> "%hostsPath%"
    echo # DEEDS Local Development >> "%hostsPath%"
    echo 127.0.0.1    deeds.local www.deeds.local >> "%hostsPath%"
    echo ::1          deeds.local www.deeds.local >> "%hostsPath%"
    echo. >> "%hostsPath%"
    echo Hosts file updated successfully!
)

echo.
echo Please restart Apache for the changes to take effect.
pause
