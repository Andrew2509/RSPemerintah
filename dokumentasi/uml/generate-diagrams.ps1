# Script PowerShell untuk Generate Diagram UML dari PlantUML
# RSPemerintah - Sistem Manajemen Rumah Sakit Pemerintah

param(
    [string]$OutputFormat = "png",
    [string]$OutputDir = "output"
)

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "PlantUML Diagram Generator" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Cek apakah Java terinstall
Write-Host "[1/4] Checking Java installation..." -ForegroundColor Yellow
$javaVersion = java -version 2>&1 | Select-Object -First 1
if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: Java tidak ditemukan!" -ForegroundColor Red
    Write-Host "Silakan install Java terlebih dahulu:" -ForegroundColor Yellow
    Write-Host "  - Download: https://www.java.com/download/" -ForegroundColor White
    Write-Host "  - Atau: winget install Oracle.JDK.17" -ForegroundColor White
    exit 1
}
Write-Host "Java ditemukan: $javaVersion" -ForegroundColor Green
Write-Host ""

# Cek atau download PlantUML
$plantUmlJar = "plantuml.jar"
$plantUmlUrl = "https://github.com/plantuml/plantuml/releases/download/v1.2024.0/plantuml-1.2024.0.jar"

Write-Host "[2/4] Checking PlantUML..." -ForegroundColor Yellow
if (-not (Test-Path $plantUmlJar)) {
    Write-Host "PlantUML tidak ditemukan. Downloading..." -ForegroundColor Yellow
    try {
        Invoke-WebRequest -Uri $plantUmlUrl -OutFile $plantUmlJar -UseBasicParsing
        Write-Host "PlantUML berhasil didownload!" -ForegroundColor Green
    } catch {
        Write-Host "ERROR: Gagal download PlantUML" -ForegroundColor Red
        Write-Host "Silakan download manual dari: $plantUmlUrl" -ForegroundColor Yellow
        Write-Host "Simpan sebagai: plantuml.jar" -ForegroundColor Yellow
        exit 1
    }
} else {
    Write-Host "PlantUML ditemukan!" -ForegroundColor Green
}
Write-Host ""

# Buat output directory
Write-Host "[3/4] Preparing output directory..." -ForegroundColor Yellow
if (-not (Test-Path $OutputDir)) {
    New-Item -ItemType Directory -Path $OutputDir | Out-Null
    Write-Host "Output directory dibuat: $OutputDir" -ForegroundColor Green
} else {
    Write-Host "Output directory sudah ada: $OutputDir" -ForegroundColor Green
}
Write-Host ""

# Generate diagram
Write-Host "[4/4] Generating diagrams..." -ForegroundColor Yellow
$pumlFiles = Get-ChildItem -Path "." -Filter "*.puml" -Recurse

if ($pumlFiles.Count -eq 0) {
    Write-Host "ERROR: Tidak ada file .puml ditemukan!" -ForegroundColor Red
    exit 1
}

$successCount = 0
$failCount = 0

foreach ($file in $pumlFiles) {
    $fileName = $file.BaseName
    Write-Host "  Processing: $($file.Name)..." -ForegroundColor White -NoNewline
    
    $outputFile = Join-Path $OutputDir "$fileName.$OutputFormat"
    
    try {
        java -jar $plantUmlJar -t$OutputFormat -o $OutputDir $file.FullName 2>&1 | Out-Null
        
        if (Test-Path $outputFile) {
            Write-Host " [OK]" -ForegroundColor Green
            $successCount++
        } else {
            Write-Host " [FAILED]" -ForegroundColor Red
            $failCount++
        }
    } catch {
        Write-Host " [ERROR]" -ForegroundColor Red
        Write-Host "    $($_.Exception.Message)" -ForegroundColor Red
        $failCount++
    }
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Summary:" -ForegroundColor Cyan
Write-Host "  Success: $successCount" -ForegroundColor Green
Write-Host "  Failed:  $failCount" -ForegroundColor $(if ($failCount -gt 0) { "Red" } else { "Green" })
Write-Host "  Output:  $OutputDir\" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

if ($successCount -gt 0) {
    Write-Host ""
    Write-Host "Diagram berhasil di-generate!" -ForegroundColor Green
    Write-Host "Buka folder '$OutputDir' untuk melihat hasilnya." -ForegroundColor Yellow
}

