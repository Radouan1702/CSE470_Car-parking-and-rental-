@echo off
REM Laravel Setup Script for Windows
REM This script will install dependencies and run migrations

echo.
echo ========================================
echo   Laravel Project Setup
echo ========================================
echo.

REM Check for PHP
echo Checking for PHP...
if not exist "C:\xampp\php\php.exe" (
    echo ERROR: PHP not found at C:\xampp\php\php.exe
    echo Please install XAMPP or update the path in this script
    pause
    exit /b 1
)
echo [OK] PHP found

REM Download Composer if not present
if not exist "composer.phar" (
    echo.
    echo Downloading Composer...
    C:\xampp\php\php.exe -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
    C:\xampp\php\php.exe composer-setup.php --quiet
    del composer-setup.php
    echo [OK] Composer installed
)

REM Install dependencies
echo.
echo Installing dependencies (this may take a few minutes)...
C:\xampp\php\php.exe composer.phar install

REM Check if .env exists
if not exist ".env" (
    echo.
    echo Creating .env file...
    copy .env.example .env
    echo [OK] .env file created
    echo NOTE: You need to set your database credentials in .env
)

REM Generate app key
echo.
echo Generating application key...
C:\xampp\php\php.exe artisan key:generate

REM Run migrations
echo.
echo Running database migrations...
C:\xampp\php\php.exe artisan migrate

echo.
echo ========================================
echo   Setup Complete!
echo ========================================
echo.
echo Your Laravel application is ready to use.
echo.
pause
