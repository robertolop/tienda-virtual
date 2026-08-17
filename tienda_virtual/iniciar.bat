@echo off
REM Arranca la Tienda Virtual con el servidor embebido de PHP.
REM Uso: .\iniciar.bat   (Ctrl+C para detener)

cd /d "%~dp0"

where php >nul 2>&1
if errorlevel 1 (
    set "PHPBIN=C:\xampp\php\php.exe"
) else (
    set "PHPBIN=php"
)

echo.
echo   Tienda Virtual en http://localhost:8000
echo   Ctrl+C para detener el servidor.
echo.

"%PHPBIN%" -S localhost:8000 -t . router.php
