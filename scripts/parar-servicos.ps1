<#
.SYNOPSIS
    Desligamento Seguro e Gracioso do Habit Tracker em 4 Fases
.DESCRIPTION
    Verifica titularidade estrita via WMI (ExecutablePath + CommandLine com datadir da pasta)
    para jamais afetar outras instancias de PHP ou MySQL da maquina.
#>

[CmdletBinding()]
param(
    [string]$BaseDir = ""
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

if ([string]::IsNullOrWhiteSpace($BaseDir)) {
    $BaseDir = (Resolve-Path "$PSScriptRoot\..").Path
} else {
    $BaseDir = $BaseDir.Trim('"', "'").TrimEnd('\', '/')
    $BaseDir = [System.IO.Path]::GetFullPath($BaseDir)
}

$PidDir = Join-Path $BaseDir "storage\framework\pids"
$MysqlPidFile = Join-Path $PidDir "mysql.pid"
$WebPidFile = Join-Path $PidDir "web.pid"
$LockFile = Join-Path $BaseDir "storage\framework\locks\instance.lock"
$AdminCnf = Join-Path $BaseDir "storage\app\.mysql-maintenance.cnf"
$MysqlAdminExe = Join-Path $BaseDir "runtime\mysql\bin\mysqladmin.exe"
$ExpectedDataDir = Join-Path $BaseDir "data\mysql"
$ExpectedMysqldExe = Join-Path $BaseDir "runtime\mysql\bin\mysqld.exe"
$ExpectedPhpExe = Join-Path $BaseDir "runtime\php\php.exe"

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "  Encerrando servicos do Habit Tracker..." -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

# 1. Parar Servidor Web desta pasta
if (Test-Path $WebPidFile) {
    $webPid = [int](Get-Content $WebPidFile -Raw).Trim()
    $webProc = Get-Process -Id $webPid -ErrorAction SilentlyContinue
    if ($webProc -and $webProc.Path -ieq $ExpectedPhpExe) {
        Write-Host "Encerrando servidor web (PID: $webPid)..." -ForegroundColor Yellow
        Stop-Process -Id $webPid -Force -ErrorAction SilentlyContinue
    }
    Remove-Item -Force $WebPidFile -ErrorAction SilentlyContinue
}

Get-CimInstance Win32_Process -Filter "Name='php.exe'" | Where-Object { $_.ExecutablePath -ieq $ExpectedPhpExe } | ForEach-Object {
    Write-Host "Encerrando processo PHP da instalacao (PID: $($_.ProcessId))..." -ForegroundColor Yellow
    Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue
}

# 2. Desligar MySQL Server desta pasta
if (Test-Path $MysqlPidFile) {
    $mysqlPid = [int](Get-Content $MysqlPidFile -Raw).Trim()
    $wmiProc = Get-CimInstance Win32_Process -Filter "ProcessId=$mysqlPid" -ErrorAction SilentlyContinue

    if ($wmiProc) {
        $exeMatches = $wmiProc.ExecutablePath -ieq $ExpectedMysqldExe
        $dataDirMatches = $wmiProc.CommandLine -ilike "*$ExpectedDataDir*"

        if (-not ($exeMatches -and $dataDirMatches)) {
            Write-Warning "[SEGURANCA] O processo PID $mysqlPid nao pertence a esta pasta. Ignorando processo externo."
            Remove-Item -Force $MysqlPidFile -ErrorAction SilentlyContinue
            exit 0
        }

        Write-Host "Enviando comando de desligamento gracioso ao MySQL..." -ForegroundColor Yellow
        if (Test-Path $AdminCnf) {
            & $MysqlAdminExe --defaults-file=$AdminCnf shutdown 2>$null
        } else {
            & $MysqlAdminExe -u root shutdown 2>$null
        }

        $stopped = $false
        for ($i = 0; $i -lt 30; $i++) {
            $check = Get-Process -Id $mysqlPid -ErrorAction SilentlyContinue
            if (-not $check) {
                $stopped = $true
                break
            }
            Start-Sleep -Seconds 1
        }

        if (-not $stopped) {
            Write-Warning "MySQL nao encerrou em 30s. Finalizando processo da instalacao..."
            Stop-Process -Id $mysqlPid -Force -ErrorAction SilentlyContinue
        } else {
            Write-Host "MySQL encerrado com sucesso de forma limpa." -ForegroundColor Green
        }
    }
    Remove-Item -Force $MysqlPidFile -ErrorAction SilentlyContinue
}

if (Test-Path $LockFile) {
    Remove-Item -Force $LockFile -ErrorAction SilentlyContinue
}

Write-Host "==========================================================" -ForegroundColor Green
Write-Host "  Todos os servicos foram encerrados com seguranca." -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Green
