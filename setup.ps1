$ErrorActionPreference = "Stop"

Write-Host "=== PWS Laravel 13 | One-command setup ===" -ForegroundColor Cyan

if (-not (Test-Path "composer.json")) {
    throw "Jalankan script ini dari folder root repository pws-24010110098."
}

$php = Get-Command php -ErrorAction SilentlyContinue
$composer = Get-Command composer -ErrorAction SilentlyContinue
if (-not $php) { throw "PHP tidak ditemukan di PATH. Aktifkan PHP melalui Herd/XAMPP terlebih dahulu." }
if (-not $composer) { throw "Composer tidak ditemukan di PATH." }

php -r "if (PHP_VERSION_ID -lt 80300) { fwrite(STDERR, 'Laravel 13 membutuhkan PHP >= 8.3'.PHP_EOL); exit(1); } if (!extension_loaded('pdo_sqlite')) { fwrite(STDERR, 'Ekstensi pdo_sqlite belum aktif pada PHP yang digunakan.'.PHP_EOL); exit(1); }"

if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
}

function Set-EnvValue([string]$key, [string]$value) {
    $content = Get-Content ".env" -Raw
    $line = "$key=$value"
    if ($content -match "(?m)^$([regex]::Escape($key))=.*$") {
        $content = [regex]::Replace($content, "(?m)^$([regex]::Escape($key))=.*$", [System.Text.RegularExpressions.MatchEvaluator]{ param($m) $line })
    } else {
        $content = $content.TrimEnd() + [Environment]::NewLine + $line + [Environment]::NewLine
    }
    Set-Content ".env" $content -Encoding utf8
}

Set-EnvValue "DB_CONNECTION" "sqlite"
Set-EnvValue "DB_DATABASE" "database/database.sqlite"
New-Item -ItemType Directory -Force "database" | Out-Null
if (-not (Test-Path "database/database.sqlite")) {
    New-Item -ItemType File "database/database.sqlite" | Out-Null
}

Write-Host "[1/6] Validasi Composer..." -ForegroundColor Yellow
composer validate
if ($LASTEXITCODE -ne 0) { throw "composer validate gagal." }

Write-Host "[2/6] Instal dependensi..." -ForegroundColor Yellow
composer install --no-interaction --prefer-dist
if ($LASTEXITCODE -ne 0) { throw "composer install gagal." }

Write-Host "[3/6] Generate application key..." -ForegroundColor Yellow
php artisan key:generate --force
if ($LASTEXITCODE -ne 0) { throw "key:generate gagal." }

Write-Host "[4/6] Jalankan migration dan seeder..." -ForegroundColor Yellow
php artisan migrate:fresh --seed --force
if ($LASTEXITCODE -ne 0) { throw "Migration/seeder gagal." }

Write-Host "[5/6] Periksa route dan jalankan feature tests..." -ForegroundColor Yellow
php artisan route:list --path=api
if ($LASTEXITCODE -ne 0) { throw "route:list gagal." }
php artisan test
if ($LASTEXITCODE -ne 0) { throw "Feature test gagal. Server tidak dijalankan." }

Write-Host "[6/6] Semua pemeriksaan lokal selesai. Menjalankan server..." -ForegroundColor Green
Start-Process -FilePath "php" -ArgumentList @("artisan", "serve", "--host=127.0.0.1", "--port=8000") -WorkingDirectory (Get-Location).Path
Write-Host ""
Write-Host "API: http://127.0.0.1:8000/api" -ForegroundColor Green
Write-Host "Health check: http://127.0.0.1:8000/up" -ForegroundColor Green
Write-Host "Database: SQLite (database/database.sqlite)" -ForegroundColor Green
