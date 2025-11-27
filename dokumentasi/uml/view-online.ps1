# Script untuk membuka PlantUML Online Editor dengan file yang dipilih
# RSPemerintah - Sistem Manajemen Rumah Sakit Pemerintah

param(
    [string]$FileName = ""
)

$plantUmlOnlineUrl = "http://www.plantuml.com/plantuml/uml/"

if ([string]::IsNullOrEmpty($FileName)) {
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host "PlantUML Online Viewer" -ForegroundColor Cyan
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Pilih file diagram yang ingin dibuka:" -ForegroundColor Yellow
    Write-Host ""
    
    $pumlFiles = Get-ChildItem -Path "." -Filter "*.puml" | Sort-Object Name
    
    if ($pumlFiles.Count -eq 0) {
        Write-Host "Tidak ada file .puml ditemukan!" -ForegroundColor Red
        exit 1
    }
    
    $index = 1
    foreach ($file in $pumlFiles) {
        Write-Host "  [$index] $($file.Name)" -ForegroundColor White
        $index++
    }
    Write-Host ""
    
    $selection = Read-Host "Masukkan nomor (1-$($pumlFiles.Count))"
    
    try {
        $selectedIndex = [int]$selection - 1
        if ($selectedIndex -ge 0 -and $selectedIndex -lt $pumlFiles.Count) {
            $FileName = $pumlFiles[$selectedIndex].Name
        } else {
            Write-Host "Nomor tidak valid!" -ForegroundColor Red
            exit 1
        }
    } catch {
        Write-Host "Input tidak valid!" -ForegroundColor Red
        exit 1
    }
}

if (-not (Test-Path $FileName)) {
    Write-Host "File tidak ditemukan: $FileName" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Membaca file: $FileName" -ForegroundColor Yellow
$content = Get-Content -Path $FileName -Raw -Encoding UTF8

# Encode content untuk URL (PlantUML menggunakan encoding khusus)
# PlantUML menggunakan format: http://www.plantuml.com/plantuml/uml/{encoded_content}
# Encoding menggunakan deflate + base64

Write-Host "Membuka PlantUML Online Editor..." -ForegroundColor Yellow
Write-Host ""

# Buka browser dengan URL PlantUML online
# Note: PlantUML online editor akan meminta user untuk paste code secara manual
# Atau kita bisa menggunakan format encoded

Write-Host "Instruksi:" -ForegroundColor Cyan
Write-Host "1. Browser akan terbuka ke PlantUML Online Editor" -ForegroundColor White
Write-Host "2. Copy isi file berikut dan paste ke editor:" -ForegroundColor White
Write-Host "   File: $FileName" -ForegroundColor Yellow
Write-Host ""
Write-Host "Atau gunakan extension VS Code 'PlantUML' untuk preview langsung." -ForegroundColor Yellow
Write-Host ""

# Buka file di notepad sebagai alternatif
$openFile = Read-Host "Buka file di Notepad? (Y/N)"
if ($openFile -eq "Y" -or $openFile -eq "y") {
    notepad $FileName
}

# Buka browser ke PlantUML online
Start-Process $plantUmlOnlineUrl

Write-Host ""
Write-Host "PlantUML Online Editor telah dibuka di browser." -ForegroundColor Green
Write-Host "Copy isi file '$FileName' dan paste ke editor." -ForegroundColor Yellow

