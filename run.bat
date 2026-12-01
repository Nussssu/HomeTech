@echo off
REM Start the HomeTech Laravel site from D:\homeTech
cd /d "%~dp0laravel"
php artisan serve %*
