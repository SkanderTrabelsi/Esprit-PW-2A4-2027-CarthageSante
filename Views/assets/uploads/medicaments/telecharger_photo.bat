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

set "PY_CMD="
where python >nul 2>nul
if %errorlevel% equ 0 (
    set "PY_CMD=python"
) else (
    where py >nul 2>nul
    if %errorlevel% equ 0 (
        set "PY_CMD=py -3"
    ) else (
        echo Erreur : Python introuvable sur ce PC.
        echo.
        pause
        exit /b 1
    )
)

echo Verification des modules Python (requests, pymysql, ddgs)...
%PY_CMD% -c "import requests, pymysql, ddgs" >nul 2>nul
if %errorlevel% neq 0 (
    echo Modules manquants : installation via pip...
    %PY_CMD% -m pip install --upgrade pip >nul 2>nul
    %PY_CMD% -m pip install requests pymysql ddgs
    if %errorlevel% neq 0 (
        echo Erreur : impossible d'installer les modules requis.
        echo.
        pause
        exit /b 1
    )
)

echo Lancement de script-img.py...
%PY_CMD% "%SCRIPT_PATH%"

echo.
pause