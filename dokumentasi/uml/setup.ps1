# Script Setup untuk PlantUML - RSPemerintah
# Script ini akan membantu setup environment untuk generate diagram

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "PlantUML Setup Script" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Cek Java
Write-Host "[1/3] Checking Java..." -ForegroundColor Yellow
$javaInstalled = $false
try {
    $javaVersion = java -version 2>&1 | Select-Object -First 1
    if ($LASTEXITCODE -eq 0) {
        Write-Host "Java ditemukan: $javaVersion" -ForegroundColor Green
        $javaInstalled = $true
    }
} catch {
    $javaInstalled = $false
}

if (-not $javaInstalled) {
    Write-Host "Java tidak ditemukan!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Opsi Install Java:" -ForegroundColor Yellow
    Write-Host "  1. Menggunakan winget (Recommended)" -ForegroundColor White
    Write-Host "     winget install Oracle.JDK.17" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "  2. Download manual" -ForegroundColor White
    Write-Host "     https://www.java.com/download/" -ForegroundColor Cyan
    Write-Host ""
    
    $installJava = Read-Host "Install Java sekarang menggunakan winget? (Y/N)"
    if ($installJava -eq "Y" -or $installJava -eq "y") {
        Write-Host "Installing Java..." -ForegroundColor Yellow
        winget install Oracle.JDK.17
        Write-Host ""
        Write-Host "Setelah install, restart PowerShell dan jalankan script lagi." -ForegroundColor Yellow
        exit 0
    }
}

# Cek PlantUML
Write-Host "[2/3] Checking PlantUML..." -ForegroundColor Yellow
$plantUmlJar = "plantuml.jar"
$plantUmlUrl = "https://github.com/plantuml/plantuml/releases/download/v1.2024.0/plantuml-1.2024.0.jar"

if (-not (Test-Path $plantUmlJar)) {
    Write-Host "PlantUML tidak ditemukan!" -ForegroundColor Red
    Write-Host ""
    
    if ($javaInstalled) {
        $downloadPlantUml = Read-Host "Download PlantUML sekarang? (Y/N)"
        if ($downloadPlantUml -eq "Y" -or $downloadPlantUml -eq "y") {
            Write-Host "Downloading PlantUML..." -ForegroundColor Yellow
            try {
                Invoke-WebRequest -Uri $plantUmlUrl -OutFile $plantUmlJar -UseBasicParsing
                Write-Host "PlantUML berhasil didownload!" -ForegroundColor Green
            } catch {
                Write-Host "ERROR: Gagal download PlantUML" -ForegroundColor Red
                Write-Host "Silakan download manual dari: $plantUmlUrl" -ForegroundColor Yellow
            }
        }
    } else {
        Write-Host "Install Java terlebih dahulu untuk menggunakan PlantUML." -ForegroundColor Yellow
    }
} else {
    Write-Host "PlantUML ditemukan!" -ForegroundColor Green
}

# Summary
Write-Host ""
Write-Host "[3/3] Setup Summary:" -ForegroundColor Yellow
Write-Host "  Java:     $(if ($javaInstalled) { 'Installed' } else { 'Not Installed' })" -ForegroundColor $(if ($javaInstalled) { "Green" } else { "Red" })
Write-Host "  PlantUML: $(if (Test-Path $plantUmlJar) { 'Installed' } else { 'Not Installed' })" -ForegroundColor $(if (Test-Path $plantUmlJar) { "Green" } else { "Red" })
Write-Host ""

if ($javaInstalled -and (Test-Path $plantUmlJar)) {
    Write-Host "Setup selesai! Anda bisa generate diagram dengan:" -ForegroundColor Green
    Write-Host "  .\generate-diagrams.ps1" -ForegroundColor Cyan
} else {
    Write-Host "Alternatif tanpa install:" -ForegroundColor Yellow
    Write-Host "  1. Gunakan VS Code Extension 'PlantUML'" -ForegroundColor White
    Write-Host "  2. Gunakan PlantUML Online: http://www.plantuml.com/plantuml/uml/" -ForegroundColor White
    Write-Host "  3. Jalankan: .\view-online.ps1" -ForegroundColor Cyan
}

Write-Host ""

