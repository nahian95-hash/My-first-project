@echo off
title Start XAMPP Apache and MySQL Services
echo Starting Apache and MySQL in background...
cd /D C:\xampp
start "" /B apache\bin\httpd.exe
start "" /B mysql\bin\mysqld.exe --defaults-file=mysql\bin\my.ini --standalone
timeout /t 2 /nobreak >nul
echo Services started!
echo Opening phpMyAdmin...
start http://localhost/phpmyadmin
exit

