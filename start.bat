@echo off
setlocal enabledelayedexpansion
title Imprint Customs
cd /d "%~dp0"

echo.
echo  ==========================================================
echo    IMPRINT CUSTOMS - starting the storefront
echo  ==========================================================
echo.
echo  First run takes a few minutes while it downloads what it
echo  needs. After that, starting takes a couple of seconds.
echo.

call :find_php
if not defined PHP (
    echo  [X] PHP was not found on this computer.
    echo.
    echo      Install PHP 8.2 or newer, then run this again.
    echo      The easiest way on Windows is XAMPP:
    echo        https://www.apachefriends.org/download.html
    goto :fail
)
echo  [1/6] PHP        %PHP%

"%PHP%" -r "exit(version_compare(PHP_VERSION,'8.2.0','>=')?0:1);"
if errorlevel 1 (
    echo  [X] PHP 8.2 or newer is required. This one is:
    "%PHP%" -v
    goto :fail
)

"%PHP%" -r "$m=array_diff(['pdo_sqlite','mbstring','openssl','fileinfo','curl','gd','zip'],array_map('strtolower',get_loaded_extensions())); if($m){echo '      missing: '.implode(', ',$m);echo chr(10);exit(1);}"
if errorlevel 1 (
    echo  [X] Your PHP is missing the extensions listed above.
    echo.
    echo      Open your php.ini and remove the ';' in front of the
    echo      matching 'extension=' lines, then run this again.
    goto :fail
)

where node >nul 2>&1
if errorlevel 1 (
    echo  [X] Node.js was not found on this computer.
    echo.
    echo      Install the LTS version, then run this again:
    echo        https://nodejs.org/en/download
    goto :fail
)
for /f "delims=" %%V in ('node -v 2^>nul') do set "NODEV=%%V"
echo  [2/6] Node.js    !NODEV!

call :find_composer
if not defined COMPOSER_MODE (
    echo  [X] Composer was not found on this computer.
    echo.
    echo      Install it, then run this again:
    echo        https://getcomposer.org/Composer-Setup.exe
    goto :fail
)

if not exist ".env" (
    echo  [3/6] Config     creating .env from .env.example
    copy /y ".env.example" ".env" >nul
) else (
    echo  [3/6] Config     .env already present
)

REM Composer has to run before anything calls artisan — artisan is the first
REM thing that needs vendor/autoload.php, and without it every command dies.
if not exist "vendor\autoload.php" (
    echo  [4/6] PHP deps   installing ^(this is the slow one^)
    call :composer_install
    if errorlevel 1 (
        echo  [X] composer install failed. Scroll up for the reason.
        goto :fail
    )
) else (
    echo  [4/6] PHP deps   already installed
)

findstr /b /c:"APP_KEY=base64:" ".env" >nul 2>&1
if errorlevel 1 (
    echo               generating application key
    "%PHP%" artisan key:generate --force --no-interaction
    if errorlevel 1 (
        echo  [X] Could not generate the application key.
        goto :fail
    )
)

if not exist "node_modules" (
    echo  [5/6] JS deps    installing
    call npm install --no-audit --no-fund
    if errorlevel 1 (
        echo  [X] npm install failed. Scroll up for the reason.
        goto :fail
    )
) else (
    echo  [5/6] JS deps    already installed
)

if not exist "public\build\manifest.json" (
    echo               building front-end assets
    call npm run build
    if errorlevel 1 (
        echo  [X] npm run build failed. Scroll up for the reason.
        goto :fail
    )
)

echo  [6/6] Database   checking
"%PHP%" artisan app:setup --no-interaction
if errorlevel 1 goto :fail

call :pick_port
if not defined PORT (
    echo  [X] Ports 8000-8010 are all busy. Close whatever is using
    echo      them, or start the server yourself with:
    echo        php artisan serve --port=9000
    goto :fail
)

echo.
echo  ==========================================================
echo    Ready - http://127.0.0.1:!PORT!
echo.
echo    Your browser opens in a moment. Leave this window open
echo    while you use the site; close it to stop the server.
echo  ==========================================================
echo.

REM ping, not timeout: a detached window has no console input for timeout to read.
start "" /b cmd /c "ping -n 5 127.0.0.1 >nul & start http://127.0.0.1:!PORT!"
"%PHP%" artisan serve --host=127.0.0.1 --port=!PORT!

echo.
echo  Server stopped.
pause
exit /b 0


:find_php
set "PHP="
for /f "delims=" %%P in ('where php 2^>nul') do if not defined PHP set "PHP=%%P"
for %%D in (
    "C:\xampp\php"
    "C:\xampp1\php"
    "C:\php"
    "C:\tools\php"
    "%ProgramFiles%\php"
) do if not defined PHP if exist "%%~D\php.exe" set "PHP=%%~D\php.exe"
for %%R in ("C:\laragon\bin\php" "C:\wamp64\bin\php" "C:\wamp\bin\php") do (
    if exist "%%~R\." for /d %%V in ("%%~R\*") do (
        if not defined PHP if exist "%%~V\php.exe" set "PHP=%%~V\php.exe"
    )
)
exit /b

:find_composer
set "COMPOSER_MODE="
where composer >nul 2>&1
if not errorlevel 1 (
    set "COMPOSER_MODE=global"
    exit /b
)
if exist "composer.phar" set "COMPOSER_MODE=phar"
exit /b

:composer_install
if "%COMPOSER_MODE%"=="global" (
    call composer install --no-interaction --prefer-dist --no-progress
) else (
    "%PHP%" composer.phar install --no-interaction --prefer-dist --no-progress
)
exit /b %errorlevel%

:pick_port
REM The listening ports go to a file first: a pipe inside a called subroutine
REM makes cmd lose its place in this script and fail to find later labels.
set "PORT="
set "PLIST=%TEMP%\imprint_ports_%RANDOM%.txt"
netstat -ano -p tcp > "%PLIST%" 2>nul
for %%P in (8000 8001 8002 8003 8004 8005 8006 8007 8008 8009 8010) do (
    if not defined PORT (
        findstr /r /c:":%%P .*LISTENING" "%PLIST%" >nul 2>&1
        if errorlevel 1 set "PORT=%%P"
    )
)
del "%PLIST%" >nul 2>&1
exit /b

:fail
echo.
echo  Setup stopped. Nothing was broken - fix the item marked [X]
echo  above and run start.bat again.
echo.
pause
exit /b 1
