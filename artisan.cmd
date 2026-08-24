@echo off
setlocal
cd /d "%~dp0site"
"%~dp0php\php.exe" artisan %*
