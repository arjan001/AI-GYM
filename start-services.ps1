# Gym Coach Services Startup Script
Write-Host "Starting Gym Coach Services..." -ForegroundColor Green
Write-Host ""

Write-Host "[1/3] Starting Laravel Development Server..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "php artisan serve" -WindowStyle Normal

Write-Host "[2/3] Waiting 3 seconds for Laravel to start..." -ForegroundColor Yellow
Start-Sleep -Seconds 3

Write-Host "[3/3] Starting Baileys WhatsApp Service..." -ForegroundColor Yellow
Start-Process powershell -ArgumentList "-NoExit", "-Command", "npm run baileys:start" -WindowStyle Normal

Write-Host ""
Write-Host "✅ Both services are starting..." -ForegroundColor Green
Write-Host ""
Write-Host "Laravel Admin Panel: http://localhost:8000/admin" -ForegroundColor Cyan
Write-Host "Baileys Service: http://localhost:3000" -ForegroundColor Cyan
Write-Host ""
Write-Host "Press any key to close this window..." -ForegroundColor Gray
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")