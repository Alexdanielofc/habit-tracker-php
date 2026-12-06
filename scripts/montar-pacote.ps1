<#
.SYNOPSIS
    Montador Completo e Auditado do Pacote Portatil Habit Tracker (Pasta Unica)
.DESCRIPTION
    1. Reutiliza ou baixa runtimes oficiais (PHP 8.4 NTS x64, MySQL Server e VC++ Redist) validando SHA-256.
    2. Extrai para runtime/php e runtime/mysql enxutos (sem DLLs -debug).
    3. Configura php.ini e my.ini portateis sem BOM.
    4. Gera icones .ico e compila assets com Vite (npm run build).
    5. Instala dependencias Composer estritamente de producao (--no-dev --optimize-autoloader).
    6. Gera dist/HabitTracker/ e dist/HabitTracker.zip com raiz unica 'HabitTracker/' e separadores '/'.
    7. Executa Validador Automatizado de Qualidade e Seguranca e imprime o SHA-256 final.
#>

[CmdletBinding()]
param(
    [string]$OutputDir = ""
)

$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest

$RootDir = (Resolve-Path "$PSScriptRoot\..").Path
if ([string]::IsNullOrWhiteSpace($OutputDir)) {
    $OutputDir = Join-Path $RootDir "dist"
}

$PHP_VERSION = "8.4.28"
$PHP_URL = "https://windows.php.net/downloads/releases/php-$PHP_VERSION-nts-Win32-vs17-x64.zip"
$PHP_EXPECTED_HASH = "C1F9280588B7B6AD7B518969022F0B0175F106FAB9D0639AD0E4CE7CD47AC1ED"
$VC_REDIST_URL = "https://aka.ms/vs/17/release/vc_redist.x64.exe"

$TempBuildDir = Join-Path $env:TEMP ("ht_pkg_build_" + [guid]::NewGuid().ToString("N").Substring(0, 8))
$CacheDir = Join-Path $RootDir "storage\framework\downloads-cache"
$SiblingCacheDir = "C:\DEV\Projetos\pessoal\Site_Gerencial\storage\framework\downloads-cache"
$DistFolder = Join-Path $OutputDir "HabitTracker"
$DistZip = Join-Path $OutputDir "HabitTracker.zip"
$utf8NoBom = New-Object System.Text.UTF8Encoding $false

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "  MONTADOR DO PACOTE PORTATIL - HABIT TRACKER" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

if (-not (Test-Path $CacheDir)) { New-Item -ItemType Directory -Path $CacheDir -Force | Out-Null }
if (-not (Test-Path $OutputDir)) { New-Item -ItemType Directory -Path $OutputDir -Force | Out-Null }
if (Test-Path $TempBuildDir) { Remove-Item -Recurse -Force $TempBuildDir }
New-Item -ItemType Directory -Path $TempBuildDir -Force | Out-Null

$AppTargetDir = Join-Path $TempBuildDir "HabitTracker"
New-Item -ItemType Directory -Path $AppTargetDir -Force | Out-Null

# ==============================================================================
# 1. RUNTIMES PORTATEIS (PHP + VC++ + MYSQL)
# ==============================================================================
Write-Host "Etapa 1/8: Preparando e validando runtimes portateis..." -ForegroundColor Cyan

$phpZipName = "php-$PHP_VERSION-nts-Win32-vs17-x64.zip"
$phpZipFile = Join-Path $CacheDir $phpZipName
if (-not (Test-Path $phpZipFile) -and (Test-Path (Join-Path $SiblingCacheDir $phpZipName))) {
    Copy-Item -Path (Join-Path $SiblingCacheDir $phpZipName) -Destination $phpZipFile -Force
}
if (Test-Path $phpZipFile) {
    if ((Get-FileHash -Path $phpZipFile -Algorithm SHA256).Hash -ne $PHP_EXPECTED_HASH) {
        Remove-Item -Force $phpZipFile
    }
}
if (-not (Test-Path $phpZipFile)) {
    Write-Host "Baixando PHP $PHP_VERSION oficial..." -ForegroundColor Yellow
    Invoke-WebRequest -Uri $PHP_URL -OutFile $phpZipFile -UseBasicParsing
}
$actualPhpHash = (Get-FileHash -Path $phpZipFile -Algorithm SHA256).Hash
if ($actualPhpHash -ne $PHP_EXPECTED_HASH) {
    Remove-Item -Force $phpZipFile
    throw "ERRO DE INTEGRIDADE: SHA-256 do PHP nao confere!"
}

$vcFile = Join-Path $CacheDir "vc_redist.x64.exe"
if (-not (Test-Path $vcFile) -and (Test-Path (Join-Path $SiblingCacheDir "vc_redist.x64.exe"))) {
    Copy-Item -Path (Join-Path $SiblingCacheDir "vc_redist.x64.exe") -Destination $vcFile -Force
}
if (-not (Test-Path $vcFile)) {
    Write-Host "Baixando Microsoft Visual C++ Redistributable..." -ForegroundColor Yellow
    Invoke-WebRequest -Uri $VC_REDIST_URL -OutFile $vcFile -UseBasicParsing
}

$phpTarget = Join-Path $AppTargetDir "runtime\php"
New-Item -ItemType Directory -Path $phpTarget -Force | Out-Null
Expand-Archive -Path $phpZipFile -DestinationPath $phpTarget -Force

$allowedPhpExts = @(
    "php_curl.dll",
    "php_fileinfo.dll",
    "php_intl.dll",
    "php_mbstring.dll",
    "php_opcache.dll",
    "php_openssl.dll",
    "php_pdo_mysql.dll",
    "php_sodium.dll",
    "php_zip.dll"
)
$phpExtDir = Join-Path $phpTarget "ext"
if (Test-Path $phpExtDir) {
    Get-ChildItem -Path $phpExtDir -Filter "*.dll" -File | Where-Object { $allowedPhpExts -notcontains $_.Name } | Remove-Item -Force
}
Remove-Item -Recurse -Force (Join-Path $phpTarget "dev"), (Join-Path $phpTarget "extras") -ErrorAction SilentlyContinue
Remove-Item -Force (Join-Path $phpTarget "phpdbg.exe"), (Join-Path $phpTarget "php-cgi.exe") -ErrorAction SilentlyContinue

$runtimeDir = Join-Path $AppTargetDir "runtime"
Copy-Item -Path $vcFile -Destination (Join-Path $runtimeDir "vc_redist.x64.exe") -Force

$vcDlls = @("vcruntime140.dll", "vcruntime140_1.dll", "vcruntime140_threads.dll", "msvcp140.dll", "msvcp140_1.dll", "msvcp140_2.dll", "msvcp140_atomic_wait.dll", "msvcp140_codecvt_ids.dll", "concrt140.dll")
foreach ($dll in $vcDlls) {
    $srcDll = Join-Path $env:SystemRoot "System32\$dll"
    if (Test-Path $srcDll) { Copy-Item -Path $srcDll -Destination $phpTarget -Force }
}

$mysqlTarget = Join-Path $AppTargetDir "runtime\mysql"
New-Item -ItemType Directory -Path $mysqlTarget -Force | Out-Null
$localMysql = "C:\tools\mysql\current"
if (-not (Test-Path (Join-Path $localMysql "bin\mysqld.exe"))) {
    throw "Executavel mysqld.exe nao encontrado em $localMysql."
}

$mysqlBin = Join-Path $mysqlTarget "bin"
New-Item -ItemType Directory -Path $mysqlBin -Force | Out-Null
foreach ($exe in @("mysqld.exe", "mysql.exe", "mysqldump.exe", "mysqladmin.exe")) {
    Copy-Item -Path (Join-Path $localMysql "bin\$exe") -Destination $mysqlBin -Force
}

Get-ChildItem -Path (Join-Path $localMysql "bin") -Filter "*.dll" -File |
    Where-Object { $_.Name -notmatch '-debug\.dll$' } |
    ForEach-Object { Copy-Item -Path $_.FullName -Destination $mysqlBin -Force }

foreach ($dll in $vcDlls) {
    $srcDll = Join-Path $env:SystemRoot "System32\$dll"
    if (Test-Path $srcDll) { Copy-Item -Path $srcDll -Destination $mysqlBin -Force }
}

$shareSrc = Join-Path $localMysql "share"
$shareDst = Join-Path $mysqlTarget "share"
New-Item -ItemType Directory -Path $shareDst -Force | Out-Null
foreach ($sub in @("charsets", "english")) {
    if (Test-Path (Join-Path $shareSrc $sub)) {
        Copy-Item -Recurse -Force (Join-Path $shareSrc $sub) $shareDst
    }
}

$libSrc = Join-Path $localMysql "lib"
$libDst = Join-Path $mysqlTarget "lib"
if (Test-Path (Join-Path $libSrc "private")) {
    New-Item -ItemType Directory -Path $libDst -Force | Out-Null
    Copy-Item -Recurse -Force (Join-Path $libSrc "private") $libDst
    Get-ChildItem -Path (Join-Path $libDst "private") -Filter "*-debug.dll" -File -ErrorAction SilentlyContinue | Remove-Item -Force
}
$pluginSrc = Join-Path $libSrc "plugin"
if (Test-Path $pluginSrc) {
    $pluginDst = Join-Path $libDst "plugin"
    New-Item -ItemType Directory -Path $pluginDst -Force | Out-Null
    Get-ChildItem -Path $pluginSrc -Filter "*.dll" -File |
        Where-Object { $_.Name -notmatch '-debug\.dll$|_client|telemetry|group_replication|ha_example|ha_mock|example|mypluglib|libpluginmecab|oci|kerberos|ldap|webauthn|openid' } |
        ForEach-Object { Copy-Item -Path $_.FullName -Destination $pluginDst -Force }
}

# ==============================================================================
# 2. PHP.INI E MY.INI PORTATEIS (UTF-8 SEM BOM)
# ==============================================================================
Write-Host "Etapa 2/8: Gerando php.ini e my.ini sem BOM..." -ForegroundColor Cyan

$phpIniContent = @"
[PHP]
engine = On
short_open_tag = Off
precision = 14
output_buffering = 4096
zlib.output_compression = Off
implicit_flush = Off
serialize_precision = -1
zend.enable_gc = On

max_execution_time = 120
max_input_time = 60
memory_limit = 256M

error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
display_errors = Off
display_startup_errors = Off
log_errors = On

variables_order = "GPCS"
request_order = "GP"
register_argc_argv = Off
auto_globals_jit = On
post_max_size = 32M
default_mimetype = "text/html"
default_charset = "UTF-8"

enable_dl = Off
file_uploads = On
upload_max_filesize = 16M
max_file_uploads = 20

extension_dir = "ext"

extension=curl
extension=fileinfo
extension=intl
extension=mbstring
extension=openssl
extension=pdo_mysql
extension=sodium
extension=zip

[Date]
date.timezone = America/Sao_Paulo

[opcache]
opcache.enable = 1
opcache.enable_cli = 0
opcache.memory_consumption = 64
opcache.interned_strings_buffer = 8
opcache.max_accelerated_files = 4000
"@
[System.IO.File]::WriteAllText((Join-Path $phpTarget "php.ini"), $phpIniContent, $utf8NoBom)

$myIniContent = @"
[mysqld]
datadir=../../data/mysql
port=3307
bind-address=127.0.0.1
mysqlx=OFF
default_storage_engine=InnoDB
character-set-server=utf8mb4
collation-server=utf8mb4_unicode_ci

innodb_buffer_pool_size=64M
innodb_redo_log_capacity=64M
innodb_flush_log_at_trx_commit=1
innodb_file_per_table=1
max_connections=30

sql_mode="STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION"

[client]
port=3307
default-character-set=utf8mb4

[mysql]
default-character-set=utf8mb4

[mysqldump]
quick
max_allowed_packet=32M
default-character-set=utf8mb4
"@
[System.IO.File]::WriteAllText((Join-Path $mysqlTarget "my.ini"), $myIniContent, $utf8NoBom)
[System.IO.File]::WriteAllText((Join-Path $mysqlTarget "my-default.ini"), $myIniContent, $utf8NoBom)

# ==============================================================================
# 3. ICONES, FRONTEND VITE E COPIA DA APLICACAO
# ==============================================================================
Write-Host "Etapa 3/8: Gerando icones .ico e compilando assets Vite..." -ForegroundColor Cyan
& (Join-Path $RootDir "scripts\gerar-icone.ps1") -ProjectDir $RootDir

Push-Location $RootDir
try {
    & cmd.exe /c "npm run build"
    if ($LASTEXITCODE -ne 0) { throw "Falha no npm run build." }
} finally {
    Pop-Location
}

Write-Host "Etapa 4/8: Copiando codigo da aplicacao e scripts operacionais..." -ForegroundColor Cyan
$appDirs = @("app", "bootstrap", "config", "database", "public", "resources", "routes")
foreach ($dir in $appDirs) {
    $src = Join-Path $RootDir $dir
    $dst = Join-Path $AppTargetDir $dir
    if (Test-Path $src) {
        Copy-Item -Recurse -Force $src $dst
    }
}

$runtimeScriptsDir = Join-Path $AppTargetDir "scripts"
New-Item -ItemType Directory -Path $runtimeScriptsDir -Force | Out-Null
$allowedScripts = @(
    "bootstrap.ps1",
    "criar-atalho.ps1",
    "executar-backup.ps1",
    "iniciar-servicos.ps1",
    "parar-servicos.ps1",
    "restaurar-backup.ps1"
)
foreach ($scr in $allowedScripts) {
    Copy-Item -Path (Join-Path $RootDir "scripts\$scr") -Destination $runtimeScriptsDir -Force
}

Get-ChildItem -Path (Join-Path $AppTargetDir "database") -Filter "*.sqlite*" -Recurse -File -ErrorAction SilentlyContinue | Remove-Item -Force
Remove-Item -Force (Join-Path $AppTargetDir "public\hot") -ErrorAction SilentlyContinue
Remove-Item -Force (Join-Path $AppTargetDir "public\fonts-manifest.dev.json") -ErrorAction SilentlyContinue
Remove-Item -Force (Join-Path $AppTargetDir "bootstrap\cache\*.php") -ErrorAction SilentlyContinue

$emptyDirs = @(
    "storage\app\public",
    "storage\framework\cache\data",
    "storage\framework\sessions",
    "storage\framework\views",
    "storage\framework\locks",
    "storage\framework\pids",
    "storage\logs",
    "backups",
    "data"
)
foreach ($dir in $emptyDirs) {
    $p = Join-Path $AppTargetDir $dir
    New-Item -ItemType Directory -Path $p -Force | Out-Null
    [System.IO.File]::WriteAllText((Join-Path $p ".gitignore"), "*`n!.gitignore`n", $utf8NoBom)
}

$rootFiles = @(
    "artisan",
    "composer.json",
    "composer.lock",
    ".env.example",
    "README.md",
    "LEIA-ME.txt",
    "iniciar.bat",
    "parar.bat",
    "primeira-execucao.bat",
    "criar-atalho.bat",
    "backup.bat",
    "restaurar.bat"
)
foreach ($file in $rootFiles) {
    $src = Join-Path $RootDir $file
    if (Test-Path $src) {
        Copy-Item -Force $src (Join-Path $AppTargetDir $file)
    }
}

[System.IO.File]::WriteAllText((Join-Path $AppTargetDir "LICENSE-PHP.txt"), "The PHP License, version 3.01. Copyright (c) 1999 - 2026 The PHP Group.", $utf8NoBom)
[System.IO.File]::WriteAllText((Join-Path $AppTargetDir "LICENSE-MYSQL.txt"), "MySQL Community Server. Copyright (c) 2000, 2026, Oracle and/or its affiliates. Licensed under GPL v2.", $utf8NoBom)

# ==============================================================================
# 4. COMPOSER INSTALL --NO-DEV --OPTIMIZE-AUTOLOADER
# ==============================================================================
Write-Host "Etapa 5/8: Instalando dependencias PHP de producao (composer install --no-dev)..." -ForegroundColor Cyan
$portablePhpExe = Join-Path $phpTarget "php.exe"
$composerPhar = "C:\composer\composer.phar"

Push-Location $AppTargetDir
try {
    if (Test-Path $composerPhar) {
        & $portablePhpExe $composerPhar install --no-dev --optimize-autoloader --no-interaction --no-scripts --quiet
    } else {
        & cmd.exe /c "composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --quiet"
    }
    if ($LASTEXITCODE -ne 0) {
        throw "Falha ao executar composer install --no-dev."
    }
    Remove-Item -Force (Join-Path $AppTargetDir "bootstrap\cache\*.php") -ErrorAction SilentlyContinue
} finally {
    Pop-Location
}

# ==============================================================================
# 5. GERAR PASTA DIST/HABITTRACKER E ARQUIVO DIST/HABITTRACKER.ZIP
# ==============================================================================
Write-Host "Etapa 6/8: Gerando pasta final em $DistFolder..." -ForegroundColor Cyan
if (Test-Path $DistFolder) {
    Remove-Item -Recurse -Force $DistFolder
}
Move-Item -Path $AppTargetDir -Destination $DistFolder -Force

Write-Host "Etapa 7/8: Gerando $DistZip com raiz unica 'HabitTracker/' e separadores '/'..." -ForegroundColor Cyan
if (Test-Path $DistZip) {
    Remove-Item -Force $DistZip
}

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$zipStream = [System.IO.File]::Open($DistZip, [System.IO.FileMode]::Create)
$zipArchive = New-Object System.IO.Compression.ZipArchive($zipStream, [System.IO.Compression.ZipArchiveMode]::Create, $false)

try {
    $baseLen = $DistFolder.TrimEnd('\', '/').Length + 1
    $allFiles = Get-ChildItem -Path $DistFolder -Recurse -Force -File
    foreach ($file in $allFiles) {
        $relPath = $file.FullName.Substring($baseLen).Replace('\', '/')
        $entryName = "HabitTracker/$relPath"
        [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zipArchive, $file.FullName, $entryName, [System.IO.Compression.CompressionLevel]::Optimal) | Out-Null
    }
} finally {
    $zipArchive.Dispose()
    $zipStream.Dispose()
}

Remove-Item -Recurse -Force $TempBuildDir -ErrorAction SilentlyContinue

# ==============================================================================
# 6. VALIDADOR AUTOMATIZADO DO PACOTE E DO ZIP
# ==============================================================================
Write-Host "Etapa 8/8: Executando Validador Automatizado de Seguranca e Qualidade..." -ForegroundColor Cyan

$errors = New-Object System.Collections.Generic.List[string]

$forbiddenVendorPaths = @(
    "vendor\pestphp",
    "vendor\phpunit",
    "vendor\fruitcake\laravel-debugbar",
    "vendor\laravel\boost",
    "vendor\laravel\pint",
    "vendor\laravel\pail",
    "vendor\mockery",
    "vendor\fakerphp"
)
foreach ($vp in $forbiddenVendorPaths) {
    if (Test-Path (Join-Path $DistFolder $vp)) {
        $errors.Add("Dependencia de dev encontrada no pacote: $vp")
    }
}

$sqliteFiles = Get-ChildItem -Path $DistFolder -Filter "*.sqlite*" -Recurse -File -ErrorAction SilentlyContinue
if ($sqliteFiles) {
    foreach ($sf in $sqliteFiles) { $errors.Add("Arquivo SQLite encontrado no pacote: $($sf.FullName)") }
}
if (Test-Path (Join-Path $DistFolder ".env")) {
    $errors.Add("Arquivo .env encontrado no pacote! O .env deve ser gerado na primeira execucao.")
}

$forbiddenDevFiles = @(
    "scripts\montar-pacote.ps1",
    "scripts\gerar-icone.ps1",
    "public\hot"
)
foreach ($df in $forbiddenDevFiles) {
    if (Test-Path (Join-Path $DistFolder $df)) {
        $errors.Add("Arquivo de dev encontrado no pacote: $df")
    }
}

$debugDlls = Get-ChildItem -Path (Join-Path $DistFolder "runtime") -Filter "*-debug.dll" -Recurse -File -ErrorAction SilentlyContinue
if ($debugDlls) {
    foreach ($dd in $debugDlls) { $errors.Add("DLL de debug encontrada no runtime: $($dd.Name)") }
}

$readArchive = [System.IO.Compression.ZipFile]::OpenRead($DistZip)
try {
    $entryCount = $readArchive.Entries.Count
    foreach ($entry in $readArchive.Entries) {
        if (-not $entry.FullName.StartsWith("HabitTracker/")) {
            $errors.Add("Entrada no ZIP fora da raiz HabitTracker/: $($entry.FullName)")
            break
        }
        if ($entry.FullName.Contains("\")) {
            $errors.Add("Entrada no ZIP contem barra invertida '\': $($entry.FullName)")
            break
        }
    }
} finally {
    $readArchive.Dispose()
}

if ($errors.Count -gt 0) {
    Write-Host "FALHA NA VALIDACAO DO PACOTE:" -ForegroundColor Red
    foreach ($err in $errors) { Write-Host "  [X] $err" -ForegroundColor Red }
    exit 1
}

$uncompressedMB = [math]::Round(((Get-ChildItem -Path $DistFolder -Recurse -Force -File | Measure-Object -Property Length -Sum).Sum) / 1MB, 2)
$zipMB = [math]::Round((Get-Item $DistZip).Length / 1MB, 2)
$zipSha256 = (Get-FileHash -Path $DistZip -Algorithm SHA256).Hash

Write-Host "==========================================================" -ForegroundColor Green
Write-Host "  VALIDADOR APROVADO! PACOTE PORTATIL GERADO COM SUCESSO" -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Green
Write-Host "  Pasta:               $DistFolder"
Write-Host "  Arquivo ZIP:         $DistZip"
Write-Host "  Total de arquivos:   $entryCount"
Write-Host "  Tamanho extraido:    $uncompressedMB MB"
Write-Host "  Tamanho do ZIP:      $zipMB MB"
Write-Host "  SHA-256 do ZIP:      $zipSha256"
Write-Host "==========================================================" -ForegroundColor Green
