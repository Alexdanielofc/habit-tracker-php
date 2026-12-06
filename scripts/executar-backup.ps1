<#
.SYNOPSIS
    Backup Consistente com Hash SHA-256 do Banco MySQL Portatil - Habit Tracker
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
    $BaseDir = [System.IO.Path]::GetFullPath($BaseDir.Trim('"', "'").TrimEnd('\', '/'))
}

$AdminCnf = Join-Path $BaseDir "storage\app\.mysql-maintenance.cnf"
$MysqldumpExe = Join-Path $BaseDir "runtime\mysql\bin\mysqldump.exe"
$BackupsDir = Join-Path $BaseDir "backups"
$utf8NoBom = New-Object System.Text.UTF8Encoding $false

if (-not (Test-Path $MysqldumpExe)) {
    throw "Utilitario mysqldump.exe nao encontrado em: $MysqldumpExe."
}
if (-not (Test-Path $AdminCnf)) {
    throw "Sistema ainda nao inicializado ou arquivo de manutencao ausente. Inicie o sistema pelo menos uma vez."
}

if (-not (Test-Path $BackupsDir)) {
    New-Item -ItemType Directory -Path $BackupsDir -Force | Out-Null
}

$timestamp = (Get-Date).ToString("yyyy-MM-dd_HH-mm-ss")
$sqlPath = Join-Path $BackupsDir "habit_tracker_$timestamp.sql"
$tmpPath = "$sqlPath.tmp"
$hashPath = "$sqlPath.sha256"

Write-Host "Gerando backup consistente do banco habit_tracker..." -ForegroundColor Cyan

$dumpArgs = @(
    "--defaults-file=`"$AdminCnf`"",
    "--single-transaction",
    "--routines",
    "--triggers",
    "--default-character-set=utf8mb4",
    "--result-file=`"$tmpPath`"",
    "habit_tracker"
)

$proc = Start-Process -FilePath $MysqldumpExe -ArgumentList ($dumpArgs -join " ") -NoNewWindow -Wait -PassThru
if ($proc.ExitCode -ne 0 -or -not (Test-Path $tmpPath) -or (Get-Item $tmpPath).Length -eq 0) {
    Remove-Item -Force $tmpPath -ErrorAction SilentlyContinue
    throw "Falha ao executar mysqldump (certifique-se de que o sistema esta em execucao via iniciar.bat)."
}

Move-Item -Path $tmpPath -Destination $sqlPath -Force
$sha256 = (Get-FileHash -Path $sqlPath -Algorithm SHA256).Hash
[System.IO.File]::WriteAllText($hashPath, "$sha256  $(Split-Path $sqlPath -Leaf)`n", $utf8NoBom)

Write-Host "==========================================================" -ForegroundColor Green
Write-Host "  BACKUP CONCLUIDO E VERIFICADO COM SUCESSO!" -ForegroundColor Green
Write-Host "  Arquivo: $sqlPath" -ForegroundColor Cyan
Write-Host "  SHA-256: $sha256" -ForegroundColor Yellow
Write-Host "==========================================================" -ForegroundColor Green
