@echo off
title HBD Mas Marco
cd /d "%~dp0"
set "PHP=php"
if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
"%PHP%" -v >nul 2>nul
if errorlevel 1 (
  echo PHP tidak ditemukan. Install XAMPP dengan PHP 8.2 atau lebih baru.
  pause
  exit /b 1
)
echo Web jalan di http://localhost:8080  ^(tutup jendela ini untuk berhenti^)
start "" http://localhost:8080/login
"%PHP%" -d extension=intl -d extension=mbstring -d extension=sqlite3 -S localhost:8080 -t public system\rewrite.php
pause
