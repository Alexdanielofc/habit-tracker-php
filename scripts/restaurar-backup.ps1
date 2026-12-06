<#
.SYNOPSIS
    Restauracao Verificada (SHA-256) de Backup SQL no MySQL Portatil - Habit Tracker
#>

[CmdletBinding()]
param(
    [string]$BaseDir = "",
    [string]$SqlFile = ""
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

if ([string]::IsNullOrWhiteSpace($BaseDir)) {
    $BaseDir = (Resolve-Path "$PSScriptRoot\..").Path
} else {
    $BaseDir = [System.IO.Path]::GetFullPath($BaseDir.Trim('"', "'").TrimEnd('\', '/'))
}

$AdminCnf = Join-Path $BaseDir "storage\app\.mysql-maintenance.cnf"
$MysqlExe = Join-Path $BaseDir "runtime\mysql\bin\mysql.exe"
$BackupsDir = Join-Path $BaseDir "backups"

if (-not (Test-Path $MysqlExe) -or -not (Test-Path $AdminCnf)) {
    throw "Ambiente portatil nao inicializado. Inicie o sistema via iniciar.bat antes de restaurar."
}

if ([string]::IsNullOrWhiteSpace($SqlFile)) {
    $latest = Get-ChildItem -Path $BackupsDir -Filter "*.sql" -File -ErrorAction SilentlyContinue | Sort-Object LastWriteTime -Descending | Select-Object -First 1
    if (-not $latest) {
        throw "Nenhum arquivo .sql encontrado em $BackupsDir."
    }
    $SqlFile = $latest.FullName
} elseif (-not [System.IO.Path]::IsPathRooted($SqlFile)) {
    $SqlFile = Join-Path $BaseDir $SqlFile
}

if (-not (Test-Path $SqlFile)) {
    throw "Arquivo de backup nao encontrado: $SqlFile"
}

$hashFile = "$SqlFile.sha256"
if (Test-Path $hashFile) {
    $expectedHash = ((Get-Content $hashFile -Raw).Trim() -split '\s+')[0]
    $actualHash = (Get-FileHash -Path $SqlFile -Algorithm SHA256).Hash
    if ($expectedHash -ne $actualHash) {
        throw "FALHA DE INTEGRIDADE! SHA-256 nao confere. Esperado: $expectedHash | Obtido: $actualHash"
    }
    Write-Host "[OK] Integridade SHA-256 do backup verificada." -ForegroundColor Green
}

Write-Host "Restaurando backup: $SqlFile..." -ForegroundColor Yellow
$proc = Start-Process -FilePath $MysqlExe -ArgumentList @("--defaults-file=`"$AdminCnf`"", "habit_tracker") -RedirectStandardInput $SqlFile -NoNewWindow -Wait -PassThru
if ($proc.ExitCode -ne 0) {
    throw "Erro ao restaurar backup no MySQL (ExitCode: $($proc.ExitCode)). Certifique-se de que o sistema esta rodando."
}

Write-Host "==========================================================" -ForegroundColor Green
Write-Host "  BACKUP RESTAURADO COM SUCESSO!" -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Green
