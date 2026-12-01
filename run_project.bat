@echo off
title Nahian Library Management System
echo ===================================================================
echo               Nahian Library Management System
echo ===================================================================
echo.
echo  Default Demo Logins:
echo   - Admin:      admin@nahian.com     / admin123
echo   - Librarian:  librarian@nahian.com / librarian123
echo   - Student:    student@nahian.com   / student123
echo.
echo  Starting server at: http://127.0.0.1:8000
echo  Press Ctrl+C to stop the server anytime.
echo ===================================================================
echo.
"C:\xampp\php\php.exe" artisan serve --host=127.0.0.1 --port=8000
pause

