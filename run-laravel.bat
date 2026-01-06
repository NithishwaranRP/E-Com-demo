@echo off
REM Quick start script for Laravel using Laragon PHP
set PHP_PATH=C:\laragon\bin\php\php-8.3.28-Win32-vs16-x64\php.exe

echo Starting Laravel development server...
%PHP_PATH% artisan serve

