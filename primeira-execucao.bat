@echo off
setlocal enabledelayedexpansion
chcp 65001 > nul
title Habit Tracker - Primeira Execucao

set "BASE_DIR=%~dp0"
if "%BASE_DIR:~-1%"=="\" set "BASE_DIR=%BASE_DIR:~0,-1%"
cd /d "%BASE_DIR%"

echo ==========================================================
echo   HABIT TRACKER - CONFIGURACAO INICIAL DO SISTEMA
echo ==========================================================
echo.
echo Inicializando PHP e MySQL portateis...
echo Por favor, aguarde alguns instantes.
echo.

powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%BASE_DIR%\scripts\bootstrap.ps1" -BaseDir "%BASE_DIR%"

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo ==========================================================
    echo [ERRO] Falha durante a primeira execucao do sistema.
    echo Consulte o arquivo de estado em storage\app\.bootstrap-state.json
    echo ==========================================================
    pause
    exit /b %ERRORLEVEL%
)

echo.
echo ==========================================================
echo [SUCESSO] Banco MySQL, Migrations e Conta Demo prontos!
echo Prosseguindo automaticamente para a inicializacao...
echo ==========================================================
echo.
exit /b 0
