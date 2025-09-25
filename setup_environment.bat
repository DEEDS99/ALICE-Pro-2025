@echo off
echo Setting up environment for ALICE Pro...

:: Set XAMPP PHP in the path
setx PATH "C:\xampp\php;%PATH%" /M
echo Updated system PATH to include XAMPP PHP

:: Create a custom php.ini in the project directory
echo Creating custom php.ini...
echo ; Custom PHP configuration for ALICE Pro > php.ini
echo extension_dir = "C:\xampp\php\ext" >> php.ini
echo extension=php_sqlite3.dll >> php.ini
echo extension=php_pdo_sqlite.dll >> php.ini
echo enable_dl = On >> php.ini

echo Environment setup complete. Please restart your terminal for changes to take effect.
