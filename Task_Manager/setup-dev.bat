@echo off
REM Task Manager Setup Script for Windows
REM Initializes the application environment

echo.
echo ==========================================
echo    Task Manager - Setup Script
echo ==========================================
echo.

REM Check if we're in the right directory
if not exist "includes\config.php" (
    echo ERROR: This script must be run from the Task Manager root directory
    exit /b 1
)

REM Create necessary directories
echo Creating directories...
if not exist "storage" mkdir storage
if not exist "tmp" mkdir tmp
if not exist "public\assets\css" mkdir public\assets\css
if not exist "public\assets\js" mkdir public\assets\js
if not exist "public\assets\images" mkdir public\assets\images
echo. Created: storage\, tmp\, public\assets\
echo.

REM Check composer
if exist "composer.json" (
    echo Composer configuration found
    echo Run: composer install
) else (
    echo WARNING: composer.json not found
)
echo.

REM Database instructions
echo Database Setup Required:
echo   1. Start MySQL in XAMPP Control Panel
echo   2. Create database: task_manager
echo   3. Update includes\config.php with your credentials
echo.

REM Server start instructions
echo Start Development Server:
echo   Option 1: composer run-script dev
echo   Option 2: php -S localhost:8000 -t public
echo   Option 3: Run setup.php from your browser
echo.

echo ==========================================
echo    Setup Complete!
echo ==========================================
echo.
echo Visit: http://localhost:8000
echo.

pause
