# Laravel Setup Script for Windows (PowerShell)
# This script will install dependencies and run migrations

Write-Host "`n" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host "   Laravel Project Setup" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host "`n"

# Set PHP path
$phpPath = "C:\xampp\php\php.exe"

# Check for PHP
Write-Host "Checking for PHP..." -ForegroundColor Yellow
if (!(Test-Path $phpPath)) {
    Write-Host "ERROR: PHP not found at $phpPath" -ForegroundColor Red
    Write-Host "Please install XAMPP or update the PHP path in this script" -ForegroundColor Red
    exit 1
}
Write-Host "[OK] PHP found" -ForegroundColor Green

# Download Composer if not present
if (!(Test-Path "composer.phar")) {
    Write-Host "`nDownloading Composer..." -ForegroundColor Yellow
    try {
        Invoke-WebRequest -Uri "https://getcomposer.org/installer" -OutFile "composer-setup.php"
        & $phpPath composer-setup.php --quiet
        Remove-Item "composer-setup.php"
        Write-Host "[OK] Composer installed" -ForegroundColor Green
    }
    catch {
        Write-Host "ERROR: Could not download Composer" -ForegroundColor Red
        Write-Host "Please visit https://getcomposer.org/download/ and download composer.phar manually" -ForegroundColor Yellow
        Write-Host "Then place it in the project root directory" -ForegroundColor Yellow
        exit 1
    }
}

# Install dependencies
Write-Host "`nInstalling dependencies (this may take a few minutes)..." -ForegroundColor Yellow
& $phpPath composer.phar install
if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: Composer install failed" -ForegroundColor Red
    exit 1
}

# Check if .env exists
if (!(Test-Path ".env")) {
    Write-Host "`nCreating .env file..." -ForegroundColor Yellow
    Copy-Item ".env.example" ".env"
    Write-Host "[OK] .env file created" -ForegroundColor Green
    Write-Host "NOTE: You need to set your database credentials in .env" -ForegroundColor Yellow
}

# Generate app key
Write-Host "`nGenerating application key..." -ForegroundColor Yellow
& $phpPath artisan key:generate
if ($LASTEXITCODE -ne 0) {
    Write-Host "WARNING: Could not generate app key. Check your .env file." -ForegroundColor Yellow
}

# Run migrations
Write-Host "`nRunning database migrations..." -ForegroundColor Yellow
& $phpPath artisan migrate
if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: Migration failed. Check your database connection in .env" -ForegroundColor Red
    exit 1
}

Write-Host "`n" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host "   Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host "`nYour Laravel application is ready to use." -ForegroundColor Green
Write-Host "`nNext steps:" -ForegroundColor Cyan
Write-Host "1. Review .env file and set your database credentials if needed" -ForegroundColor Cyan
Write-Host "2. Start XAMPP/Laravel development server" -ForegroundColor Cyan
Write-Host "`n"
