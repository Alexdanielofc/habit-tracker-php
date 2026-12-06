<#
.SYNOPSIS
    Script de Bootstrap e Inicializacao FSM (Maquina de Estados Finitos) - Habit Tracker
.DESCRIPTION
    Executa a inicializacao limpa do MySQL portatil, criacao do banco habit_tracker,
    usuarios de privilegio minimo, geracao segura de credenciais aleatorias,
    criacao do .env, execucao das migrations e populacao da Conta Demo (DemoSeeder).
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

$StateFile = Join-Path $BaseDir "storage\app\.bootstrap-state.json"
$DataDir = Join-Path $BaseDir "data\mysql"
$RuntimeMysql = Join-Path $BaseDir "runtime\mysql"
$RuntimePhp = Join-Path $BaseDir "runtime\php"
$MysqldExe = Join-Path $RuntimeMysql "bin\mysqld.exe"
$MysqlAdminExe = Join-Path $RuntimeMysql "bin\mysqladmin.exe"
$MysqlExe = Join-Path $RuntimeMysql "bin\mysql.exe"
$PhpExe = Join-Path $RuntimePhp "php.exe"
$EnvFile = Join-Path $BaseDir ".env"
$EnvExample = Join-Path $BaseDir ".env.example"
$utf8NoBom = New-Object System.Text.UTF8Encoding $false

function Test-VcRuntime() {
    $required = @("vcruntime140.dll", "vcruntime140_1.dll", "msvcp140.dll", "msvcp140_atomic_wait.dll")
    foreach ($dll in $required) {
        $local = Join-Path $RuntimeMysql "bin\$dll"
        $system = Join-Path $env:SystemRoot "System32\$dll"
        if (-not (Test-Path -LiteralPath $local) -and -not (Test-Path -LiteralPath $system)) {
            return $false
        }
    }
    return $true
}

if (-not (Test-VcRuntime)) {
    Write-Warning "Visual C++ Runtime nao encontrado. Tentando instalar o redistribuivel oficial incluido no pacote..."
    $vcInstaller = Join-Path $BaseDir "runtime\vc_redist.x64.exe"
    if (-not (Test-Path -LiteralPath $vcInstaller)) {
        throw "Visual C++ Runtime ausente e instalador nao encontrado em: $vcInstaller."
    }
    $vcProc = Start-Process -FilePath $vcInstaller -ArgumentList @("/install", "/quiet", "/norestart") -Wait -PassThru
    if ($vcProc.ExitCode -ne 0 -and $vcProc.ExitCode -ne 3010 -and $vcProc.ExitCode -ne 1638) {
        throw "Falha ao instalar o Visual C++ Runtime (ExitCode: $($vcProc.ExitCode))."
    }
}

if (-not (Test-Path -LiteralPath $MysqldExe)) {
    throw "Executavel MySQL nao encontrado em: $MysqldExe."
}
if (-not (Test-Path -LiteralPath $PhpExe)) {
    throw "Executavel PHP nao encontrado em: $PhpExe."
}

function Set-BootstrapState([string]$State, [hashtable]$Details = @{}) {
    $parent = Split-Path $StateFile -Parent
    if (-not (Test-Path $parent)) {
        New-Item -ItemType Directory -Path $parent -Force | Out-Null
    }
    $data = @{
        state = $State
        updated_at = (Get-Date).ToString("o")
        details = $Details
    }
    $json = $data | ConvertTo-Json -Depth 5
    $tmp = "$StateFile.tmp"
    [System.IO.File]::WriteAllText($tmp, $json, $utf8NoBom)
    Move-Item -Path $tmp -Destination $StateFile -Force
    Write-Host "[BOOTSTRAP STATE] -> $State" -ForegroundColor Cyan
}

function Get-BootstrapState() {
    if (-not (Test-Path $StateFile)) {
        return "UNINITIALIZED"
    }
    try {
        $content = Get-Content $StateFile -Raw | ConvertFrom-Json
        return $content.state
    } catch {
        return "CORRUPTED"
    }
}

function Find-And-Reserve-FreePort([int]$StartPort, [int]$EndPort) {
    for ($port = $StartPort; $port -le $EndPort; $port++) {
        try {
            $listener = [System.Net.Sockets.TcpListener]::new([System.Net.IPAddress]::Parse("127.0.0.1"), $port)
            $listener.ExclusiveAddressUse = $true
            $listener.Start()
            return @{ Port = $port; Listener = $listener }
        } catch {
            continue
        }
    }
    throw "Nenhuma porta livre encontrada no intervalo $StartPort..$EndPort."
}

function New-SecurePassword([int]$Length = 32) {
    $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!#%*+,-./:;=?@_"
    $bytes = [byte[]]::new($Length)
    $rng = [System.Security.Cryptography.RandomNumberGenerator]::Create()
    $rng.GetBytes($bytes)
    $pass = ""
    for ($i = 0; $i -lt $Length; $i++) {
        $pass += $chars[$bytes[$i] % $chars.Length]
    }
    return $pass
}

function Wait-For-Mysql([int]$Port, [int]$TimeoutSeconds = 30) {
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

Write-Host "Iniciando configuracao portatil do Habit Tracker..." -ForegroundColor Green
$currentState = Get-BootstrapState

if ($currentState -eq "READY" -and (Test-Path $EnvFile) -and (Test-Path $DataDir)) {
    Write-Host "Ambiente ja inicializado e pronto para uso." -ForegroundColor Green
    exit 0
}

if ($currentState -ne "UNINITIALIZED" -and $currentState -ne "READY") {
    Write-Warning "Estado anterior incompleto ($currentState). Limpando para recuperacao previsivel..."
    if (Test-Path $DataDir) {
        Remove-Item -Recurse -Force $DataDir -ErrorAction SilentlyContinue
    }
}

$dbReservation = Find-And-Reserve-FreePort 3307 3330
$webReservation = Find-And-Reserve-FreePort 8000 8050
$dbPort = $dbReservation.Port
$webPort = $webReservation.Port

Write-Host "Portas reservadas: MySQL=$dbPort, Web=$webPort" -ForegroundColor Yellow

$dbReservation.Listener.Stop()
$webReservation.Listener.Stop()

if (-not (Test-Path $DataDir)) {
    Set-BootstrapState "INITIALIZING_DATA_DIR" @{ port = $dbPort }
    New-Item -ItemType Directory -Path $DataDir -Force | Out-Null

    Write-Host "Inicializando data directory do MySQL portatil..." -ForegroundColor Yellow
    $initArgs = @("--no-defaults", "--initialize-insecure", "--basedir=$RuntimeMysql", "--datadir=$DataDir", "--console")
    $p = Start-Process -FilePath $MysqldExe -ArgumentList $initArgs -NoNewWindow -Wait -PassThru
    if ($p.ExitCode -ne 0) {
        Set-BootstrapState "RECOVERY_REQUIRED" @{ error = "Falha ao inicializar datadir do MySQL (Exit: $($p.ExitCode))" }
        throw "Falha ao inicializar o diretorio de dados do MySQL (ExitCode: $($p.ExitCode))."
    }
}

Set-BootstrapState "PROVISIONING_DATABASE" @{ port = $dbPort }

$myIni = Join-Path $RuntimeMysql "my.ini"
if (-not (Test-Path $myIni)) {
    $myIni = Join-Path $RuntimeMysql "my-default.ini"
}

$serverArgs = @("--defaults-file=$myIni", "--basedir=$RuntimeMysql", "--port=$dbPort", "--bind-address=127.0.0.1", "--mysqlx=OFF", "--datadir=$DataDir", "--console")
$mysqlProcess = Start-Process -FilePath $MysqldExe -ArgumentList $serverArgs -NoNewWindow -PassThru

$mysqlReady = Wait-For-Mysql $dbPort 30
if (-not $mysqlReady) {
    if ($mysqlProcess -and -not $mysqlProcess.HasExited) { Stop-Process -Id $mysqlProcess.Id -Force }
    Set-BootstrapState "RECOVERY_REQUIRED" @{ error = "MySQL temporario nao respondeu na porta $dbPort." }
    throw "O servidor MySQL nao respondeu na porta $dbPort apos 30 segundos."
}

$adminCnf = Join-Path $BaseDir "storage\app\.mysql-maintenance.cnf"

try {
    $appPassword = New-SecurePassword 32
    $adminPassword = New-SecurePassword 32

    $sqlCommands = @"
CREATE DATABASE IF NOT EXISTS habit_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'habit_tracker_app'@'127.0.0.1' IDENTIFIED BY '$appPassword';
ALTER USER 'habit_tracker_app'@'127.0.0.1' IDENTIFIED BY '$appPassword';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES, CREATE TEMPORARY TABLES, LOCK TABLES, EXECUTE, CREATE VIEW, SHOW VIEW, TRIGGER ON habit_tracker.* TO 'habit_tracker_app'@'127.0.0.1';

CREATE USER IF NOT EXISTS 'habit_tracker_app'@'localhost' IDENTIFIED BY '$appPassword';
ALTER USER 'habit_tracker_app'@'localhost' IDENTIFIED BY '$appPassword';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, REFERENCES, CREATE TEMPORARY TABLES, LOCK TABLES, EXECUTE, CREATE VIEW, SHOW VIEW, TRIGGER ON habit_tracker.* TO 'habit_tracker_app'@'localhost';

CREATE USER IF NOT EXISTS 'habit_tracker_admin'@'127.0.0.1' IDENTIFIED BY '$adminPassword';
ALTER USER 'habit_tracker_admin'@'127.0.0.1' IDENTIFIED BY '$adminPassword';
GRANT SHUTDOWN, PROCESS, RELOAD, LOCK TABLES, SHOW VIEW ON *.* TO 'habit_tracker_admin'@'127.0.0.1';
GRANT ALL PRIVILEGES ON habit_tracker.* TO 'habit_tracker_admin'@'127.0.0.1';

CREATE USER IF NOT EXISTS 'habit_tracker_admin'@'localhost' IDENTIFIED BY '$adminPassword';
ALTER USER 'habit_tracker_admin'@'localhost' IDENTIFIED BY '$adminPassword';
GRANT SHUTDOWN, PROCESS, RELOAD, LOCK TABLES, SHOW VIEW ON *.* TO 'habit_tracker_admin'@'localhost';
GRANT ALL PRIVILEGES ON habit_tracker.* TO 'habit_tracker_admin'@'localhost';

FLUSH PRIVILEGES;
"@
    $sqlTmp = Join-Path $BaseDir "storage\app\.init_provision.sql"
    [System.IO.File]::WriteAllText($sqlTmp, $sqlCommands, $utf8NoBom)

    $sqlProc = Start-Process -FilePath $MysqlExe -ArgumentList @("--host=127.0.0.1", "--port=$dbPort", "--user=root") -RedirectStandardInput $sqlTmp -NoNewWindow -Wait -PassThru
    Remove-Item -Force $sqlTmp -ErrorAction SilentlyContinue

    if ($sqlProc.ExitCode -ne 0) {
        throw "Erro ao aplicar SQL de provisionamento de usuarios (ExitCode: $($sqlProc.ExitCode))."
    }

    Set-BootstrapState "GENERATING_ENVIRONMENT"
    Copy-Item -Path $EnvExample -Destination $EnvFile -Force

    $envContent = Get-Content $EnvFile -Raw
    function Set-EnvValue([string]$Content, [string]$Key, [string]$Value) {
        $pattern = "(?m)^[ \t]*#?[ \t]*$([regex]::Escape($Key))=.*\r?$"
        $line = "$Key=$Value"
        if ($Content -match $pattern) {
            return ([regex]::new($pattern)).Replace($Content, $line.Replace('$', '$$'), 1)
        }
        return ($Content.TrimEnd() + "`r`n" + $line + "`r`n")
    }

    $envContent = Set-EnvValue $envContent "APP_NAME" '"Habit Tracker"'
    $envContent = Set-EnvValue $envContent "APP_ENV" "production"
    $envContent = Set-EnvValue $envContent "APP_DEBUG" "false"
    $envContent = Set-EnvValue $envContent "LOG_LEVEL" "warning"
    $envContent = Set-EnvValue $envContent "APP_URL" "http://127.0.0.1:$webPort"
    $envContent = Set-EnvValue $envContent "APP_PORT" "$webPort"
    $envContent = Set-EnvValue $envContent "DB_CONNECTION" "mysql"
    $envContent = Set-EnvValue $envContent "DB_HOST" "127.0.0.1"
    $envContent = Set-EnvValue $envContent "DB_PORT" "$dbPort"
    $envContent = Set-EnvValue $envContent "DB_DATABASE" "habit_tracker"
    $envContent = Set-EnvValue $envContent "DB_USERNAME" "habit_tracker_app"
    $envContent = Set-EnvValue $envContent "DB_PASSWORD" ('"' + $appPassword + '"')
    $envContent = Set-EnvValue $envContent "SESSION_SAME_SITE" "lax"
    [System.IO.File]::WriteAllText($EnvFile, $envContent, $utf8NoBom)

    try { icacls $EnvFile /inheritance:r /grant:r "$($env:USERNAME):(R,W)" | Out-Null } catch {}

    $adminCnfContent = @"
[client]
host=127.0.0.1
port=$dbPort
user=habit_tracker_admin
password="$adminPassword"
"@
    [System.IO.File]::WriteAllText($adminCnf, $adminCnfContent, $utf8NoBom)
    try { icacls $adminCnf /inheritance:r /grant:r "$($env:USERNAME):(R,W)" | Out-Null } catch {}

    Set-BootstrapState "RUNNING_MIGRATIONS"

    $keyProc = Start-Process -FilePath $PhpExe -ArgumentList @((Join-Path $BaseDir "artisan"), "key:generate", "--force", "--no-interaction") -NoNewWindow -Wait -PassThru
    if ($keyProc.ExitCode -ne 0) {
        throw "Falha ao gerar APP_KEY via artisan key:generate (ExitCode: $($keyProc.ExitCode))."
    }

    $migProc = Start-Process -FilePath $PhpExe -ArgumentList @((Join-Path $BaseDir "artisan"), "migrate", "--force", "--no-interaction") -NoNewWindow -Wait -PassThru
    if ($migProc.ExitCode -ne 0) {
        throw "Falha ao executar migrations via artisan migrate (ExitCode: $($migProc.ExitCode))."
    }

    Set-BootstrapState "SEEDING_DEMO_DATA"
    Write-Host "Populando Conta Demo inicial (DemoSeeder)..." -ForegroundColor Cyan
    $seedProc = Start-Process -FilePath $PhpExe -ArgumentList @((Join-Path $BaseDir "artisan"), "db:seed", "--class=DemoSeeder", "--force", "--no-interaction") -NoNewWindow -Wait -PassThru
    if ($seedProc.ExitCode -ne 0) {
        throw "Falha ao popular DemoSeeder (ExitCode: $($seedProc.ExitCode))."
    }

    Set-BootstrapState "FINALIZING_CACHE"
    & $PhpExe (Join-Path $BaseDir "artisan") config:clear | Out-Null
    & $PhpExe (Join-Path $BaseDir "artisan") route:clear | Out-Null
    & $PhpExe (Join-Path $BaseDir "artisan") view:clear | Out-Null

    Set-BootstrapState "READY" @{
        db_port = $dbPort
        web_port = $webPort
        initialized_at = (Get-Date).ToString("o")
    }

    Write-Host "==========================================================" -ForegroundColor Green
    Write-Host "  Inicializacao concluida com sucesso! Sistema pronto." -ForegroundColor Green
    Write-Host "  URL configurada: http://127.0.0.1:$webPort" -ForegroundColor Cyan
    Write-Host "==========================================================" -ForegroundColor Green
} finally {
    if ($mysqlProcess -and -not $mysqlProcess.HasExited) {
        if (Test-Path $adminCnf) {
            & $MysqlAdminExe --defaults-file=$adminCnf shutdown 2>$null
        } else {
            & $MysqlAdminExe -u root -h 127.0.0.1 -P $dbPort shutdown 2>$null
        }
        $mysqlProcess.WaitForExit(10000)
        if (-not $mysqlProcess.HasExited) {
            Stop-Process -Id $mysqlProcess.Id -Force
        }
    }
}
