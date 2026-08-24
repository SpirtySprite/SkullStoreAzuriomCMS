@echo off
setlocal
cd /d "%~dp0site"
echo Starting SkullClub store on http://127.0.0.1:8000
echo Press Ctrl+C to stop.
echo.
"%~dp0php\php.exe" artisan serve --host=127.0.0.1 --port=8000
