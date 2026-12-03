@echo off
setlocal

set "ROOT=%~dp0"
set "XAMPP=C:\xampp"
set "PHP=%XAMPP%\php\php.exe"

if not exist "%PHP%" (
    echo ERROR: PHP was not found at "%PHP%".
    echo Update the XAMPP path in this file if XAMPP is installed elsewhere.
    pause
    exit /b 1
)

if not exist "%ROOT%web\config\database.php" (
    echo ERROR: web\config\database.php was not found.
    echo Configure the database connection before starting the application.
    pause
    exit /b 1
)

if not exist "%ROOT%node_modules\@tailwindcss\cli" (
    where npm >nul 2>nul
    if errorlevel 1 (
        echo ERROR: Node.js and npm are required to build the CSS.
        pause
        exit /b 1
    )
    echo Installing project dependencies...
    pushd "%ROOT%"
    call npm install
    if errorlevel 1 (
        popd
        echo ERROR: npm install failed.
        pause
        exit /b 1
    )
    popd
)

netstat -ano -p tcp | findstr /C:":3306" | findstr /C:"LISTENING" >nul
if errorlevel 1 (
    if exist "%XAMPP%\mysql_start.bat" (
        echo Starting XAMPP MySQL...
        start "Smart Parking MySQL" /min "%XAMPP%\mysql_start.bat"
    ) else (
        echo MySQL was not detected. Opening XAMPP Control Panel.
        start "" "%XAMPP%\xampp-control.exe"
        echo Click Start next to MySQL, then return to this window.
        pause
    )
) else (
    echo MySQL is already running.
)

echo Starting Tailwind CSS watcher...
start "Smart Parking CSS" /D "%ROOT%" cmd.exe /k "npm run watch:css"

netstat -ano -p tcp | findstr /C:":8000" | findstr /C:"LISTENING" >nul
if errorlevel 1 (
    echo Starting PHP server at http://localhost:8000 ...
    start "Smart Parking PHP" /D "%ROOT%web" cmd.exe /k ""%PHP%" -S localhost:8000 -t public public\index.php"
) else (
    echo Port 8000 is already in use; using the existing server.
)

timeout /t 3 /nobreak >nul
start "" "http://localhost:8000"
echo.
echo Smart Parking is opening in your browser.
echo Keep the CSS and PHP terminal windows open while using the system.
echo Close those windows or press Ctrl+C in them to stop the services.
