@echo off
setlocal
cd /d "%~dp0"

set "DEMO_PHP=php.exe"
if exist "%TEMP%\codex-cotizaciones-tools\php\php.exe" set "DEMO_PHP=%TEMP%\codex-cotizaciones-tools\php\php.exe"
if /i "%DEMO_PHP%"=="php.exe" (
    where php.exe >nul 2>&1 || goto :setup
)

if not exist ".env" goto :setup
if not exist "database\database.sqlite" goto :setup
if not exist "vendor\autoload.php" goto :setup

echo Abre http://127.0.0.1:8000/login
"%DEMO_PHP%" artisan serve --host=127.0.0.1 --port=8000 --tries=1
if errorlevel 1 pause
exit /b

:setup
echo Revisa README.md para preparar la maqueta en este equipo.
pause
