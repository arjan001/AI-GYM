@echo off
echo Starting Gym Coach Services...
echo.

echo [1/3] Starting Laravel Development Server...
start "Laravel Server" cmd /k "php artisan serve"

echo [2/3] Waiting 3 seconds for Laravel to start...
timeout /t 3 /nobreak > nul

echo [3/3] Starting Baileys WhatsApp Service...
start "Baileys Service" cmd /k "npm run baileys:start"

echo.
echo ✅ Both services are starting...
echo.
echo Laravel Admin Panel: http://localhost:8000/admin
echo Baileys Service: http://localhost:3000
echo.
echo Press any key to close this window...
pause > nul