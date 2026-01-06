@echo off
REM Helper script to run Laravel commands with Laragon PHP
set PHP_PATH=C:\laragon\bin\php\php-8.3.28-Win32-vs16-x64\php.exe

if "%1"=="" (
    echo Usage: run-commands.bat [command]
    echo Example: run-commands.bat "artisan migrate"
    echo Example: run-commands.bat "artisan serve"
    exit /b
)

%PHP_PATH% %*

