@echo off
echo Setting up React frontend...

:: Set the PATH to include Node.js
set PATH=%PATH%;C:\Program Files\nodejs\

:: Verify Node.js installation
"C:\Program Files\nodejs\node.exe" -v
if %ERRORLEVEL% NEQ 0 (
    echo Node.js is not installed or not accessible.
    pause
    exit /b 1
)

echo Node.js is installed. Installing npm dependencies...
call npm install

if %ERRORLEVEL% NEQ 0 (
    echo Failed to install npm dependencies.
    pause
    exit /b 1
)

echo Building frontend assets...
call npm run build

if %ERRORLEVEL% NEQ 0 (
    echo Failed to build frontend assets.
    pause
    exit /b 1
)

echo Frontend setup completed successfully!
pause
