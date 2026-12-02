@echo off
title Portal e-KP UTM (Laravel 10)
cd /d "%~dp0"
set PATH=C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64;%PATH%
echo ===================================================
echo   Menjalankan Portal e-KP Terpadu UTM (Laravel)
echo   Buka browser: http://127.0.0.1:8000
echo   Tekan Ctrl+C untuk berhenti.
echo ===================================================
start "" http://127.0.0.1:8000
php artisan serve --host=127.0.0.1 --port=8000
