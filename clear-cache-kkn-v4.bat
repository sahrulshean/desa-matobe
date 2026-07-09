@echo off
php artisan optimize:clear
php artisan view:clear
php artisan cache:clear
php artisan config:clear
php artisan route:clear
echo.
echo Selesai. Buka /kkn-patch-check lalu tekan CTRL+F5 di browser.
pause
