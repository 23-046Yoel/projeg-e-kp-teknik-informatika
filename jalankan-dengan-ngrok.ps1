# ============================================================
#  Portal e-KP UTM - Jalankan Laravel + Ngrok (Port 8000)
#  Jalankan: powershell -ExecutionPolicy Bypass -File "jalankan-dengan-ngrok.ps1"
# ============================================================

$ErrorActionPreference = 'Stop'
$projectDir = $PSScriptRoot
$phpExe = 'C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe'
$ngrokExe = 'C:\laragon\bin\ngrok\ngrok.exe'
$port = 8000

if (-not (Test-Path $phpExe)) {
    $cmdPhp = Get-Command php -ErrorAction SilentlyContinue
    if ($cmdPhp) { $phpExe = $cmdPhp.Source } else { throw 'PHP 8.1 tidak ditemukan di Laragon atau PATH.' }
}
if (-not (Test-Path $ngrokExe)) {
    $cmdNgrok = Get-Command ngrok -ErrorAction SilentlyContinue
    if ($cmdNgrok) { $ngrokExe = $cmdNgrok.Source } else { throw 'ngrok.exe tidak ditemukan di C:\laragon\bin\ngrok\ atau PATH.' }
}

Write-Host '=== Portal e-KP UTM + Ngrok ===' -ForegroundColor Yellow

# Jalankan Laravel dev server jika port 8000 belum aktif
$portInUse = Get-NetTCPConnection -LocalPort $port -State Listen -ErrorAction SilentlyContinue
if (-not $portInUse) {
    Write-Host "[1/2] Menyalakan server Laravel di http://127.0.0.1:$port ..." -ForegroundColor Cyan
    Start-Process -FilePath $phpExe `
        -ArgumentList 'artisan', 'serve', '--host=127.0.0.1', "--port=$port" `
        -WorkingDirectory $projectDir `
        -WindowStyle Normal
    Start-Sleep -Seconds 2
} else {
    Write-Host "[1/2] Port $port sudah aktif, memakai server yang berjalan." -ForegroundColor Green
}

Write-Host "[2/2] Membuka tunnel ngrok ke port $port ..." -ForegroundColor Cyan
Start-Process -FilePath $ngrokExe `
    -ArgumentList 'http', "$port" `
    -WorkingDirectory $projectDir `
    -WindowStyle Normal

Start-Sleep -Seconds 4
try {
    $tunnels = Invoke-RestMethod -Uri 'http://127.0.0.1:4040/api/tunnels' -ErrorAction Stop
    $publicUrl = ($tunnels.tunnels | Where-Object { $_.proto -eq 'https' } | Select-Object -First 1).public_url
    if (-not $publicUrl) {
        $publicUrl = ($tunnels.tunnels | Select-Object -First 1).public_url
    }
    if ($publicUrl) {
        Write-Host "`n[SIAP] Link Ngrok Anda:" -ForegroundColor Green
        Write-Host "  $publicUrl" -ForegroundColor White
        Write-Host "`nBagikan link di atas untuk membuka Portal e-KP dari HP / perangkat lain." -ForegroundColor Gray
    }
} catch {
    Write-Host "`nNgrok berjalan. Lihat URL publik pada jendela ngrok yang terbuka atau http://127.0.0.1:4040" -ForegroundColor Yellow
}
