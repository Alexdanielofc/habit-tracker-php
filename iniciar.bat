@echo off
setlocal EnableExtensions EnableDelayedExpansion
chcp 65001 > nul
set "BASE_DIR=%~dp0"
if "%BASE_DIR:~-1%"=="\" set "BASE_DIR=%BASE_DIR:~0,-1%"
cd /d "%BASE_DIR%"

echo ===================================================
echo           Habit Tracker - Sistema Portatil
echo ===================================================
echo.

REM 1. Verifica se o sistema ja foi provisionado e esta com status READY
set "NEED_BOOTSTRAP=1"
if exist "data\mysql" (
    if exist "storage\app\.bootstrap-state.json" (
        findstr /i /c:"\"state\": \"READY\"" "storage\app\.bootstrap-state.json" >nul 2>&1
        if !ERRORLEVEL! EQU 0 (
            if exist ".env" (
                set "NEED_BOOTSTRAP=0"
            )
        )
    )
)

if "%NEED_BOOTSTRAP%"=="1" (
    echo [CONFIGURACAO INICIAL NECESSARIA]
    echo O banco de dados MySQL local ainda nao foi inicializado.
    echo Iniciando configuracao automatica com Conta Demo inclusa...
    echo.
    call "%BASE_DIR%\primeira-execucao.bat"
    if !ERRORLEVEL! NEQ 0 (
        echo [ERRO] Falha na primeira execucao. Abortando inicializacao.
        pause
        exit /b !ERRORLEVEL!
    )
)

REM 2. Executa servicos via PowerShell estruturado
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%BASE_DIR%\scripts\iniciar-servicos.ps1" -BaseDir "%BASE_DIR%"

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERRO] Ocorreu uma falha ao iniciar os servicos do Habit Tracker.
    echo.
    pause
    exit /b %ERRORLEVEL%
)

echo.
echo ===================================================
echo   O Habit Tracker esta ativo no seu navegador!
echo   Para desligar depois, execute "parar.bat" ou use
echo   o atalho "Desligar Habit Tracker".
echo ===================================================
timeout /t 2 /nobreak > nul
exit /b 0
