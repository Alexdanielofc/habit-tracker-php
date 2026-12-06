<#
.SYNOPSIS
    Gerenciador de Execucao Portatil do Habit Tracker
.DESCRIPTION
    Executa verificacoes pre-voo, gerencia lock de instancia com recuperacao de stale lock,
    inicia MySQL e servidor PHP portateis com validacao real TCP e HTTP.
#>

[CmdletBinding()]
param(
    [string]$BaseDir = "",
    [switch]$NoBrowser
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

if ([string]::IsNullOrWhiteSpace($BaseDir)) {
    $BaseDir = (Resolve-Path "$PSScriptRoot\..").Path
} else {
    $BaseDir = $BaseDir.Trim('"', "'").TrimEnd('\', '/')
    $BaseDir = [System.IO.Path]::GetFullPath($BaseDir)
}

$LockFile = Join-Path $BaseDir "storage\framework\locks\instance.lock"
$PidDir = Join-Path $BaseDir "storage\framework\pids"
$MysqlPidFile = Join-Path $PidDir "mysql.pid"
$WebPidFile = Join-Path $PidDir "web.pid"
$EnvFile = Join-Path $BaseDir ".env"
$RuntimeMysql = Join-Path $BaseDir "runtime\mysql"
$RuntimePhp = Join-Path $BaseDir "runtime\php"
$MysqldExe = Join-Path $RuntimeMysql "bin\mysqld.exe"
$PhpExe = Join-Path $RuntimePhp "php.exe"
$AdminCnfFile = Join-Path $BaseDir "storage\app\.mysql-maintenance.cnf"

$mysqlProcess = $null
$webProcess = $null

trap {
    $err = $_
    Get-CimInstance Win32_Process -Filter "Name='php.exe'" | Where-Object { $_.ExecutablePath -ieq $PhpExe } | ForEach-Object { Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue }
    if ($mysqlProcess -and -not $mysqlProcess.HasExited) {
        $mysqladminExe = Join-Path $RuntimeMysql "bin\mysqladmin.exe"
        if (Test-Path -LiteralPath $AdminCnfFile) { & $mysqladminExe "--defaults-file=$AdminCnfFile" shutdown 2>$null | Out-Null }
        if (-not $mysqlProcess.WaitForExit(15000)) { Stop-Process -Id $mysqlProcess.Id -Force -ErrorAction SilentlyContinue }
    }
    Remove-Item -Force $MysqlPidFile, $WebPidFile -ErrorAction SilentlyContinue
    Write-Host ("ERRO: " + $err.Exception.Message) -ForegroundColor Red
    exit 1
}

function Test-PreflightChecks() {
    Write-Host "Executando verificacoes de ambiente..." -ForegroundColor Cyan

    if (-not (Test-Path $MysqldExe)) {
        throw "ERRO CRITICO: Executavel do MySQL nao encontrado em: $MysqldExe."
    }
    if (-not (Test-Path $PhpExe)) {
        throw "ERRO CRITICO: Executavel do PHP nao encontrado em: $PhpExe."
    }

    if ($BaseDir.Length -gt 200) {
        Write-Warning "[AVISO] Caminho longo ($($BaseDir.Length) caracteres). Recomenda-se usar pastas curtas como C:\HabitTracker."
    }

    $vcDll = Join-Path $env:SystemRoot "System32\vcruntime140.dll"
    if (-not (Test-Path $vcDll)) {
        $vcInstaller = Join-Path $BaseDir "runtime\vc_redist.x64.exe"
        if (Test-Path $vcInstaller) {
            Write-Host "Instalando Visual C++ Redistributable automaticamente..." -ForegroundColor Yellow
            Start-Process -FilePath $vcInstaller -ArgumentList "/install", "/passive", "/norestart" -Wait | Out-Null
        }
    }
}

function Lock-Instance() {
    if (-not (Test-Path (Split-Path $LockFile))) {
        New-Item -ItemType Directory -Path (Split-Path $LockFile) -Force | Out-Null
    }

    if (Test-Path $LockFile) {
        try {
            $lockData = Get-Content $LockFile -Raw | ConvertFrom-Json
            $mysqlPid = $lockData.pid_mysql
            $webPid = $lockData.pid_web

            $mysqlRunning = $false
            $webRunning = $false

            if ($mysqlPid) {
                $proc = Get-Process -Id $mysqlPid -ErrorAction SilentlyContinue
                if ($proc -and $proc.ProcessName -match "mysqld") { $mysqlRunning = $true }
            }
            if ($webPid) {
                $proc = Get-Process -Id $webPid -ErrorAction SilentlyContinue
                if ($proc -and $proc.ProcessName -match "php") { $webRunning = $true }
            }

            if ($mysqlRunning -and $webRunning) {
                Write-Host "O Habit Tracker ja esta em execucao (MySQL PID: $mysqlPid, Web PID: $webPid)." -ForegroundColor Green
                Write-Host "Abrindo em http://127.0.0.1:$($lockData.bound_web_port)..." -ForegroundColor Cyan
                if (-not $NoBrowser) {
                    Start-Process "http://127.0.0.1:$($lockData.bound_web_port)"
                }
                exit 0
            }

            if ($mysqlRunning -or $webRunning) {
                Write-Host "[RECUPERACAO] Estado parcial detectado. Reiniciando servicos..." -ForegroundColor Yellow
                & "$PSScriptRoot\parar-servicos.ps1" -BaseDir $BaseDir
            } else {
                Remove-Item -Force $LockFile -ErrorAction SilentlyContinue
            }
        } catch {
            Remove-Item -Force $LockFile -ErrorAction SilentlyContinue
        }
    }
}

function Get-EnvPort([string]$Key, [int]$DefaultPort) {
    if (Test-Path $EnvFile) {
        $match = Select-String -Path $EnvFile -Pattern "^$Key=(\d+)"
        if ($match) {
            return [int]$match.Matches[0].Groups[1].Value
        }
    }
    return $DefaultPort
}

function Wait-Port([int]$Port, [int]$TimeoutSeconds = 30) {
    $deadline = (Get-Date).AddSeconds($TimeoutSeconds)
    while ((Get-Date) -lt $deadline) {
        try {
            $tcp = [System.Net.Sockets.TcpClient]::new()
            $async = $tcp.BeginConnect("127.0.0.1", $Port, $null, $null)
            if ($async.AsyncWaitHandle.WaitOne(500) -and $tcp.Connected) {
                $tcp.Close()
                return $true
            }
            $tcp.Close()
        } catch {}
        Start-Sleep -Milliseconds 500
    }
    return $false
}

function Wait-Http([int]$Port, [int]$TimeoutSeconds = 30) {
    $deadline = (Get-Date).AddSeconds($TimeoutSeconds)
    $url = "http://127.0.0.1:$Port"
    while ((Get-Date) -lt $deadline) {
        try {
            $req = [System.Net.WebRequest]::Create($url)
            $req.Timeout = 1500
            $res = $req.GetResponse()
            $res.Close()
            return $true
        } catch [System.Net.WebException] {
            if ($_.Exception.Response) {
                $_.Exception.Response.Close()
                return $true
            }
        } catch {}
        Start-Sleep -Milliseconds 500
    }
    return $false
}

Test-PreflightChecks
Lock-Instance

if (-not (Test-Path $PidDir)) {
    New-Item -ItemType Directory -Path $PidDir -Force | Out-Null
}

$dbPort = Get-EnvPort "DB_PORT" 3307
$webPort = Get-EnvPort "APP_PORT" 8000

Write-Host "Portas configuradas: MySQL=$dbPort | Web=$webPort" -ForegroundColor Cyan

$myIni = Join-Path $RuntimeMysql "my.ini"
if (-not (Test-Path $myIni)) {
    $myIni = Join-Path $RuntimeMysql "my-default.ini"
}
$dataDir = Join-Path $BaseDir "data\mysql"

$mysqlArgs = @(
    "--defaults-file=`"$myIni`"",
    "--port=$dbPort",
    "--bind-address=127.0.0.1",
    "--mysqlx=OFF",
    "--basedir=`"$RuntimeMysql`"",
    "--datadir=`"$dataDir`"",
    "--console"
)

Write-Host "Iniciando MySQL Server em 127.0.0.1:$dbPort..." -ForegroundColor Yellow
$mysqlPsi = New-Object System.Diagnostics.ProcessStartInfo
$mysqlPsi.FileName = $MysqldExe
$mysqlPsi.Arguments = ($mysqlArgs -join " ")
$mysqlPsi.WorkingDirectory = $BaseDir
$mysqlPsi.UseShellExecute = $false
$mysqlPsi.CreateNoWindow = $true
$mysqlProcess = [System.Diagnostics.Process]::Start($mysqlPsi)

Set-Content -Path $MysqlPidFile -Value $mysqlProcess.Id -Encoding UTF8

if (-not (Wait-Port $dbPort 30)) {
    if ($mysqlProcess -and -not $mysqlProcess.HasExited) { Stop-Process -Id $mysqlProcess.Id -Force }
    throw "ERRO CRITICO: O servidor MySQL nao iniciou na porta $dbPort apos 30 segundos."
}

$artisan = Join-Path $BaseDir "artisan"
$webArgs = @(
    "`"$artisan`"",
    "serve",
    "--host=127.0.0.1",
    "--port=$webPort"
)

Write-Host "Iniciando servidor web em http://127.0.0.1:$webPort..." -ForegroundColor Yellow
$webPsi = New-Object System.Diagnostics.ProcessStartInfo
$webPsi.FileName = $PhpExe
$webPsi.Arguments = ($webArgs -join " ")
$webPsi.WorkingDirectory = $BaseDir
$webPsi.UseShellExecute = $false
$webPsi.CreateNoWindow = $true
$webProcess = [System.Diagnostics.Process]::Start($webPsi)

Set-Content -Path $WebPidFile -Value $webProcess.Id -Encoding UTF8

if (-not (Wait-Http $webPort 30)) {
    if ($webProcess -and -not $webProcess.HasExited) { Stop-Process -Id $webProcess.Id -Force }
    throw "ERRO CRITICO: A aplicacao web nao respondeu em http://127.0.0.1:$webPort apos 30 segundos."
}

$lockInfo = @{
    pid_mysql = $mysqlProcess.Id
    pid_web = $webProcess.Id
    bound_db_port = $dbPort
    bound_web_port = $webPort
    started_at = (Get-Date).ToString("o")
} | ConvertTo-Json
Set-Content -Path $LockFile -Value $lockInfo -Encoding UTF8

Write-Host "==========================================================" -ForegroundColor Green
Write-Host "  Habit Tracker iniciado com sucesso!" -ForegroundColor Green
Write-Host "  URL: http://127.0.0.1:$webPort" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Green

if (-not $NoBrowser) {
    Start-Process "http://127.0.0.1:$webPort"
}
