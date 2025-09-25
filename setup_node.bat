@echo off
echo Setting up Node.js environment...

:: Set the PATH to include Node.js
set PATH=%PATH%;C:\Program Files\nodejs\

:: Verify Node.js installation
node --version
if %ERRORLEVEL% EQU 0 (
    echo Node.js is installed and available in PATH.
    echo Installing npm dependencies...
    call npm install
    echo Building frontend assets...
    call npm run build
    echo Setup complete! You can now run the application.
) else (
    echo Node.js is not installed or not in PATH.
    echo Please download and install Node.js from https://nodejs.org/
    echo Then run this script again.
)

pause
