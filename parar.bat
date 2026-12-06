@echo off
setlocal EnableExtensions EnableDelayedExpansion
chcp 65001 > nul
set "BASE_DIR=%~dp0"
if "%BASE_DIR:~-1%"=="\" set "BASE_DIR=%BASE_DIR:~0,-1%"
cd /d "%BASE_DIR%"

powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%BASE_DIR%\scripts\parar-servicos.ps1" -BaseDir "%BASE_DIR%"
