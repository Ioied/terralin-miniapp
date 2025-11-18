@echo off
echo ====================================
echo Starting Virtual World Backend
echo ====================================
echo.

echo Checking database connection...
php artisan migrate:status
if %errorlevel% neq 0 (
    echo.
    echo ERROR: Cannot connect to database!
    echo Please check your .env file and PostgreSQL settings.
    echo.
    pause
    exit /b 1
)

echo.
echo Database connection OK!
echo.

echo Starting Laravel server on http://localhost:8000
echo Press Ctrl+C to stop
echo.

php artisan serve


