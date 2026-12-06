[CmdletBinding()]
param(
    [string]$DestinationDir = '',
    [string]$ShortcutName = 'Habit Tracker.lnk',
    [string]$StopShortcutName = 'Desligar Habit Tracker.lnk',
    [string]$ProjectDir = ''
)

$ErrorActionPreference = 'Stop'

if (-not $ProjectDir) {
    $ProjectDir = (Resolve-Path "$PSScriptRoot\..").Path
} else {
    $ProjectDir = $ProjectDir.Trim('"', "'").TrimEnd('\', '/')
    $ProjectDir = [System.IO.Path]::GetFullPath($ProjectDir)
}

if (-not $DestinationDir) {
    $DestinationDir = [System.Environment]::GetFolderPath('Desktop')
}

if (-not (Test-Path -LiteralPath $DestinationDir)) {
    New-Item -ItemType Directory -Path $DestinationDir -Force | Out-Null
}

$iconPath = Join-Path $ProjectDir 'public\icons\habit-tracker.ico'
$stopIconPath = Join-Path $ProjectDir 'public\icons\desligar-servidor.ico'

if ((-not (Test-Path -LiteralPath $iconPath)) -or (-not (Test-Path -LiteralPath $stopIconPath))) {
    $genScript = Join-Path $PSScriptRoot 'gerar-icone.ps1'
    if (Test-Path -LiteralPath $genScript) {
        & $genScript -ProjectDir $ProjectDir
    }
}

$wscript = New-Object -ComObject WScript.Shell

$shortcutPath = Join-Path $DestinationDir $ShortcutName
$iniciarBat = Join-Path $ProjectDir 'iniciar.bat'

$shortcut = $wscript.CreateShortcut($shortcutPath)
$shortcut.TargetPath = $iniciarBat
$shortcut.Arguments = ''
$shortcut.WorkingDirectory = $ProjectDir
if (Test-Path -LiteralPath $iconPath) {
    $shortcut.IconLocation = "$iconPath, 0"
}
$shortcut.Description = 'Habit Tracker - Iniciar Sistema'
$shortcut.Save()

Write-Host "[SUCESSO] Atalho principal criado: $shortcutPath" -ForegroundColor Green

$stopShortcutPath = Join-Path $DestinationDir $StopShortcutName
$pararBat = Join-Path $ProjectDir 'parar.bat'

$stopShortcut = $wscript.CreateShortcut($stopShortcutPath)
$stopShortcut.TargetPath = $pararBat
$stopShortcut.Arguments = ''
$stopShortcut.WorkingDirectory = $ProjectDir
if (Test-Path -LiteralPath $stopIconPath) {
    $stopShortcut.IconLocation = "$stopIconPath, 0"
}
$stopShortcut.Description = 'Habit Tracker - Desligar Servidor e Banco MySQL'
$stopShortcut.Save()

Write-Host "[SUCESSO] Atalho de desligamento criado: $stopShortcutPath" -ForegroundColor Green
