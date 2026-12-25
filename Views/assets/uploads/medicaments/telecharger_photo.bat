@echo off
chcp 65001 >nul
setlocal

set "SCRIPT_DIR=%~dp0"
set "SCRIPT_PATH=%SCRIPT_DIR%script-img.py"

if not exist "%SCRIPT_PATH%" (
    echo Erreur : script-img.py introuvable dans "%SCRIPT_DIR%"
    echo.
    pause
    exit /b 1
)

where python >nul 2>nul
if %errorlevel% equ 0 (
    python "%SCRIPT_PATH%"
) else (
    where py >nul 2>nul
    if %errorlevel% equ 0 (
        py -3 "%SCRIPT_PATH%"
    ) else (
        echo Erreur : Python introuvable sur ce PC.
        echo.
        pause
        exit /b 1
    )
)

echo.
pause