@echo off
echo ========================================
echo   Demarrage du serveur Laravel
echo ========================================
echo.

REM Vérifier si le serveur est déjà en cours d'exécution
netstat -ano | findstr :8000 >nul
if %errorlevel% == 0 (
    echo [ERREUR] Le port 8000 est deja utilise!
    echo Veuillez arreter le serveur existant ou utiliser un autre port.
    pause
    exit /b 1
)

echo Nettoyage du cache...
call php artisan optimize:clear

echo.
echo Demarrage du serveur sur http://127.0.0.1:8000
echo Appuyez sur Ctrl+C pour arreter le serveur
echo.

php artisan serve --host=127.0.0.1 --port=8000

pause

