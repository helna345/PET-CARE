@echo off
title Pet Care - Local Server
echo ========================================
echo   Pet Care System - Starting Server...
echo ========================================
echo.

REM Kill any existing PHP servers on port 8000
echo Stopping any existing PHP processes...
for /f "tokens=5" %%a in ('netstat -aon ^| findstr :8000') do taskkill /F /PID %%a >nul 2>&1

timeout /t 1 >nul

echo Starting server with XAMPP PHP (mysqli enabled)...
echo Server running at: http://localhost:8000
echo.
echo ---- Press Ctrl+C to stop the server ----
echo.

REM Start using XAMPP PHP which has mysqli enabled
C:\xampp\php\php.exe -S localhost:8000
