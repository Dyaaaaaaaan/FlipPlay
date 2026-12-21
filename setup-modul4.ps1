# Setup otomatis FlipPlay Modul 4 (Laravel 12)
# Jalankan dari folder FlipPlay, di terminal Laragon:  .\setup-modul4.ps1
$ErrorActionPreference = 'Stop'
$root    = $PSScriptRoot
$overlay = Join-Path $root 'modul4-overlay'
$api     = Join-Path $root 'api'
$dbName  = 'flipplay'

function Step($t) { Write-Host "`n==> $t" -ForegroundColor Cyan }

Step 'Cek versi PHP (minimal 8.2)'
$ver = (php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')
Write-Host "PHP terdeteksi: $ver"
if ([version]$ver -lt [version]'8.2') {
    Write-Host 'PHP masih di bawah 8.2. Ganti versi PHP di Laragon dulu, buka terminal baru, lalu jalankan skrip ini lagi.' -ForegroundColor Red
    exit 1
}

if (Test-Path $api) {
    Write-Host "Folder 'api' sudah ada. Hapus dulu (Remove-Item -Recurse -Force api) jika ingin mengulang dari awal." -ForegroundColor Red
    exit 1
}

Step 'Membuat project Laravel 12'
Set-Location $root
composer create-project laravel/laravel:^12.0 api --no-interaction
if ($LASTEXITCODE -ne 0) { Write-Host 'create-project gagal.' -ForegroundColor Red; exit 1 }
Set-Location $api

Step 'Mengaktifkan routing API'
php artisan install:api --no-interaction

Step 'Menyalin file Modul 4'
foreach ($d in 'app','bootstrap','database','routes') {
    Copy-Item -Path (Join-Path $overlay "$d\*") -Destination (Join-Path $api $d) -Recurse -Force
}

Step 'Mengatur .env (MySQL)'
$envPath = Join-Path $api '.env'
$lines = Get-Content $envPath | Where-Object { $_ -notmatch '^\s*#?\s*DB_(CONNECTION|HOST|PORT|DATABASE|USERNAME|PASSWORD)=' }
$lines += @('DB_CONNECTION=mysql','DB_HOST=127.0.0.1','DB_PORT=3306',"DB_DATABASE=$dbName",'DB_USERNAME=root','DB_PASSWORD=')
Set-Content -Path $envPath -Value $lines

Step "Membuat database '$dbName'"
$mysql = Get-Command mysql -ErrorAction SilentlyContinue
if ($mysql) {
    mysql -u root -e "CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
} else {
    Write-Host "Perintah 'mysql' tidak ditemukan. Buat database '$dbName' manual di HeidiSQL/phpMyAdmin, lalu tekan Enter." -ForegroundColor Yellow
    Read-Host
}

Step 'Migrate + seed'
php artisan config:clear
php artisan migrate:fresh --seed --force
if ($LASTEXITCODE -ne 0) { Write-Host 'Migrate gagal. Pastikan MySQL menyala dan database sudah ada.' -ForegroundColor Red; exit 1 }

Step 'Daftar route API'
php artisan route:list --path=api

Write-Host "`nSELESAI. Jalankan server:  cd api ; php artisan serve" -ForegroundColor Green
Write-Host 'Lalu import modul4-overlay\postman\FlipPlay.postman_collection.json ke Postman.' -ForegroundColor Green
