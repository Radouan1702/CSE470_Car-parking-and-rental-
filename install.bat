@echo off
REM Advanced setup script with ZIP extension check/enablement
REM Saves PHP configuration change for automatic ZIP support

setlocal enabledelayedexpansion

echo.
echo ========================================
echo   Laravel Feature #16 Setup Script
echo ========================================
echo.

REM PHP and Composer paths
set PHP_PATH=C:\xampp\php\php.exe
set PHP_INI=C:\xampp\php\php.ini

REM Check PHP exists
if not exist "%PHP_PATH%" (
    echo ERROR: PHP not found at %PHP_PATH%
    echo Please install XAMPP first
    pause
    exit /b 1
)
echo [OK] PHP found at %PHP_PATH%

REM Check and enable ZIP extension
echo.
echo Checking ZIP extension...
"%PHP_PATH%" -m 2>nul | find /I "zip" >nul
if errorlevel 1 (
    echo WARNING: ZIP extension not enabled
    echo Attempting to enable ZIP extension in php.ini...
    
    REM Create a backup
    if not exist "%PHP_INI%.bak" (
        copy "%PHP_INI%" "%PHP_INI%.bak"
        echo Created backup: %PHP_INI%.bak
    )
    
    REM Try to enable ZIP using PowerShell (more reliable)
    powershell -NoProfile -ExecutionPolicy Bypass -Command ^
        "$content = Get-Content '%PHP_INI%'; " ^
        "$content = $content -replace '^;extension=zip$', 'extension=zip'; " ^
        "Set-Content '%PHP_INI%' $content" 2>nul
    
    echo Please restart XAMPP for changes to take effect.
    echo Then run this script again.
    pause
    exit /b 1
) else (
    echo [OK] ZIP extension is enabled
)

REM Check Composer
if not exist "composer.phar" (
    echo.
    echo Downloading Composer...
    "%PHP_PATH%" -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" 2>nul
    if errorlevel 1 (
        echo ERROR: Could not download Composer
        echo Please download it manually from https://getcomposer.org/download/
        pause
        exit /b 1
    )
    "%PHP_PATH%" composer-setup.php --quiet 2>nul
    del /Q composer-setup.php 2>nul
    echo [OK] Composer installed
)

REM Install dependencies
echo.
echo Installing Laravel dependencies...
echo (This may take 2-5 minutes, please wait...)
"%PHP_PATH%" composer.phar install

if errorlevel 1 (
    echo ERROR: Composer install failed
    echo Try running: %PHP_PATH% composer.phar install --prefer-source
    pause
    exit /b 1
)

REM Create .env if missing
if not exist ".env" (
    echo.
    echo Creating .env file...
    copy ".env.example" ".env"
    echo [OK] .env created
    echo.
    echo IMPORTANT: Please edit .env and set:
    echo   - DB_HOST=localhost
    echo   - DB_DATABASE=your_database
    echo   - DB_USERNAME=root
    echo   - DB_PASSWORD=(your password or leave blank)
)

REM Generate app key
echo.
echo Generating application key...
"%PHP_PATH%" artisan key:generate

REM Run migrations
echo.
echo Running database migrations for Feature #16...
"%PHP_PATH%" artisan migrate

if errorlevel 1 (
    echo.
    echo WARNING: Migration may have failed
    echo Please check your database connection in .env
    echo Then run: %PHP_PATH% artisan migrate
)

echo.
echo ========================================
echo   Setup Complete!
echo ========================================
echo.
echo Your Feature #16 Dual Rating System is installed.
echo.
echo Next steps:
echo   1. Review .env file (database credentials)
echo   2. Start your Laravel development server
echo   3. Navigate to: /ratings/users/profile
echo.
pause
