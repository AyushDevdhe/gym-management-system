@echo off
echo Starting XAMPP services...
net start "Apache2.4"
net start "MySQL"

echo.
echo Starting PHP server on localhost:8000...
echo.
echo Access your application at: http://localhost:8000
echo Access phpMyAdmin at: http://localhost/phpmyadmin
echo.

"C:\xampp\php\php.exe" -S localhost:8000

echo.
echo Server stopped. Press any key to exit...
pause 