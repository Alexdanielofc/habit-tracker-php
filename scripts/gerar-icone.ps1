[CmdletBinding()]
param(
    [string]$Initials = 'HT',
    [string]$Color = '#2563eb',
    [string]$ProjectDir = ''
)

$ErrorActionPreference = 'Stop'

if (-not $ProjectDir) {
    $ProjectDir = Split-Path -Path $PSScriptRoot -Parent
}

Add-Type -AssemblyName System.Drawing

$publicIconsDir = Join-Path $ProjectDir 'public\icons'
if (-not (Test-Path -LiteralPath $publicIconsDir)) {
    New-Item -ItemType Directory -Path $publicIconsDir -Force | Out-Null
}

$sizes = @(16, 32, 48, 64, 128, 256)
$pngStreams = @()

$bgBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.ColorTranslator]::FromHtml($Color))
$textBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)

foreach ($size in $sizes) {
    $bmp = New-Object System.Drawing.Bitmap ($size, $size, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::AntiAliasGridFit
    $g.Clear([System.Drawing.Color]::Transparent)

    $radius = [math]::Max(2, [int]($size * 0.22))
    $rect = New-Object System.Drawing.Rectangle (0, 0, $size, $size)
    $path = New-Object System.Drawing.Drawing2D.GraphicsPath
    $diameter = $radius * 2

    $path.AddArc($rect.X, $rect.Y, $diameter, $diameter, 180, 90)
    $path.AddArc($rect.Right - $diameter, $rect.Y, $diameter, $diameter, 270, 90)
    $path.AddArc($rect.Right - $diameter, $rect.Bottom - $diameter, $diameter, $diameter, 0, 90)
    $path.AddArc($rect.X, $rect.Bottom - $diameter, $diameter, $diameter, 90, 90)
    $path.CloseFigure()

    $g.FillPath($bgBrush, $path)

    $fontSize = [float]($size * 0.44)
    $fontFamily = New-Object System.Drawing.FontFamily ('Segoe UI')
    $font = New-Object System.Drawing.Font ($fontFamily, $fontSize, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)

    $format = New-Object System.Drawing.StringFormat
    $format.Alignment = [System.Drawing.StringAlignment]::Center
    $format.LineAlignment = [System.Drawing.StringAlignment]::Center

    $textRect = New-Object System.Drawing.RectangleF (0, ($size * 0.04), $size, $size)
    $g.DrawString($Initials, $font, $textBrush, $textRect, $format)

    $ms = New-Object System.IO.MemoryStream
    $bmp.Save($ms, [System.Drawing.Imaging.ImageFormat]::Png)
    $pngStreams += @{ Size = $size; Bytes = $ms.ToArray() }

    $g.Dispose()
    $bmp.Dispose()
    $ms.Dispose()
}

$bgBrush.Dispose()
$textBrush.Dispose()

function Save-IcoFile ([string]$Path, [array]$Images) {
    $fs = New-Object System.IO.FileStream ($Path, [System.IO.FileMode]::Create)
    $bw = New-Object System.IO.BinaryWriter ($fs)

    $bw.Write([uint16]0)
    $bw.Write([uint16]1)
    $bw.Write([uint16]$Images.Count)

    $dataOffset = 6 + (16 * $Images.Count)

    foreach ($img in $Images) {
        $rawSize = if ($img.Size -eq 256) { 0 } else { $img.Size }
        $s = [byte]$rawSize
        $bw.Write($s)
        $bw.Write($s)
        $bw.Write([byte]0)
        $bw.Write([byte]0)
        $bw.Write([uint16]1)
        $bw.Write([uint16]32)
        $bw.Write([uint32]$img.Bytes.Length)
        $bw.Write([uint32]$dataOffset)
        $dataOffset += $img.Bytes.Length
    }

    foreach ($img in $Images) {
        $bw.Write($img.Bytes)
    }

    $bw.Flush()
    $bw.Close()
    $fs.Close()
}

$icoMain = Join-Path $publicIconsDir 'habit-tracker.ico'
Save-IcoFile -Path $icoMain -Images $pngStreams

$stopPngStreams = @()
$redBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.ColorTranslator]::FromHtml('#dc2626'))

foreach ($size in $sizes) {
    $bmp = New-Object System.Drawing.Bitmap ($size, $size, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $g.Clear([System.Drawing.Color]::Transparent)

    $radius = [math]::Max(2, [int]($size * 0.22))
    $rect = New-Object System.Drawing.Rectangle (0, 0, $size, $size)
    $path = New-Object System.Drawing.Drawing2D.GraphicsPath
    $diameter = $radius * 2
    $path.AddArc($rect.X, $rect.Y, $diameter, $diameter, 180, 90)
    $path.AddArc($rect.Right - $diameter, $rect.Y, $diameter, $diameter, 270, 90)
    $path.AddArc($rect.Right - $diameter, $rect.Bottom - $diameter, $diameter, $diameter, 0, 90)
    $path.AddArc($rect.X, $rect.Bottom - $diameter, $diameter, $diameter, 90, 90)
    $path.CloseFigure()
    $g.FillPath($redBrush, $path)

    $penWidth = [math]::Max(1.8, [float]($size * 0.11))
    $pen = New-Object System.Drawing.Pen ([System.Drawing.Color]::White, $penWidth)
    $pen.StartCap = [System.Drawing.Drawing2D.LineCap]::Round
    $pen.EndCap = [System.Drawing.Drawing2D.LineCap]::Round

    $pad = [float]($size * 0.25)
    $arcRect = New-Object System.Drawing.RectangleF ($pad, $pad, ($size - $pad * 2), ($size - $pad * 2))
    $g.DrawArc($pen, $arcRect, -55, 290)

    $cx = [float]($size / 2.0)
    $g.DrawLine($pen, $cx, [float]($size * 0.18), $cx, [float]($size * 0.48))

    $ms = New-Object System.IO.MemoryStream
    $bmp.Save($ms, [System.Drawing.Imaging.ImageFormat]::Png)
    $stopPngStreams += @{ Size = $size; Bytes = $ms.ToArray() }

    $pen.Dispose()
    $g.Dispose()
    $bmp.Dispose()
    $ms.Dispose()
}

$redBrush.Dispose()

$icoStop = Join-Path $publicIconsDir 'desligar-servidor.ico'
Save-IcoFile -Path $icoStop -Images $stopPngStreams
Write-Host "[SUCESSO] Icones gerados em $publicIconsDir" -ForegroundColor Green
