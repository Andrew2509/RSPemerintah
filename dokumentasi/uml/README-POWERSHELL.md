# Panduan Menggunakan Diagram UML dengan PowerShell

## 🚀 Quick Start

### Opsi 1: Generate Diagram ke PNG (Menggunakan PlantUML)

1. **Pastikan Java sudah terinstall**
   ```powershell
   java -version
   ```
   Jika belum, install dengan:
   ```powershell
   winget install Oracle.JDK.17
   ```

2. **Jalankan script generator**
   ```powershell
   cd dokumentasi\uml
   .\generate-diagrams.ps1
   ```
   
   Script akan otomatis:
   - Cek instalasi Java
   - Download PlantUML jika belum ada
   - Generate semua diagram ke folder `output/`

3. **Hasil diagram akan tersimpan di folder `output/`**

### Opsi 2: View Online (Tanpa Install)

1. **Jalankan script viewer**
   ```powershell
   cd dokumentasi\uml
   .\view-online.ps1
   ```

2. **Pilih file diagram yang ingin dilihat**

3. **Browser akan terbuka ke PlantUML Online Editor**

4. **Copy isi file dan paste ke editor**

### Opsi 3: Menggunakan VS Code Extension

1. **Install extension "PlantUML" di VS Code**

2. **Buka file `.puml`**

3. **Tekan `Alt+D` untuk preview**

## 📋 Script yang Tersedia

### 1. `generate-diagrams.ps1`
Script untuk generate semua diagram ke format gambar (PNG, SVG, PDF).

**Usage:**
```powershell
# Generate ke PNG (default)
.\generate-diagrams.ps1

# Generate ke SVG
.\generate-diagrams.ps1 -OutputFormat svg

# Generate ke PDF
.\generate-diagrams.ps1 -OutputFormat pdf

# Custom output directory
.\generate-diagrams.ps1 -OutputDir "diagrams"
```

**Fitur:**
- ✅ Auto-download PlantUML jika belum ada
- ✅ Cek instalasi Java
- ✅ Generate semua file .puml sekaligus
- ✅ Summary report

### 2. `view-online.ps1`
Script untuk membuka PlantUML Online Editor.

**Usage:**
```powershell
# Interactive selection
.\view-online.ps1

# Direct file
.\view-online.ps1 -FileName "3.1_Use_Case_Diagram.puml"
```

## 🔧 Troubleshooting

### Error: "Java tidak ditemukan"
**Solusi:**
```powershell
# Install Java menggunakan winget
winget install Oracle.JDK.17

# Atau download manual dari:
# https://www.java.com/download/
```

### Error: "Unable to access jarfile plantuml.jar"
**Solusi:**
Script `generate-diagrams.ps1` akan otomatis download PlantUML. Jika masih error:
1. Pastikan Anda menjalankan script dari folder `dokumentasi\uml`
2. Atau download manual: https://github.com/plantuml/plantuml/releases
3. Simpan sebagai `plantuml.jar` di folder yang sama

### Error: "Execution Policy"
Jika muncul error tentang execution policy:
```powershell
# Set execution policy untuk current user
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser

# Atau bypass untuk script ini saja
powershell -ExecutionPolicy Bypass -File .\generate-diagrams.ps1
```

## 📁 Struktur File

```
dokumentasi/uml/
├── 3.1_Use_Case_Diagram.puml
├── 3.2_Flowchart.puml
├── 3.3_Flow_Graph.puml
├── 3.4_Activity_Diagram.puml
├── 3.5_Sequence_Diagram.puml
├── 3.6_Class_Diagram.puml
├── 3.7_Entity_Relationship_Diagram.puml
├── generate-diagrams.ps1      # Script generator
├── view-online.ps1             # Script viewer
├── README.md                   # Dokumentasi umum
└── README-POWERSHELL.md        # Dokumentasi PowerShell (ini)
```

## 🎯 Contoh Penggunaan

### Generate Semua Diagram
```powershell
cd C:\laragon\www\RSPemerintah\dokumentasi\uml
.\generate-diagrams.ps1
```

### Generate Diagram Spesifik
```powershell
# Generate hanya Use Case Diagram
java -jar plantuml.jar -tpng 3.1_Use_Case_Diagram.puml

# Generate ke SVG
java -jar plantuml.jar -tsvg 3.1_Use_Case_Diagram.puml
```

### View Diagram Online
```powershell
.\view-online.ps1
# Pilih nomor diagram yang ingin dilihat
```

## 💡 Tips

1. **Untuk dokumentasi cepat**: Gunakan `view-online.ps1` untuk preview tanpa install
2. **Untuk presentasi**: Generate ke PNG/PDF menggunakan `generate-diagrams.ps1`
3. **Untuk editing**: Gunakan VS Code dengan extension PlantUML
4. **Untuk version control**: File `.puml` adalah text-based, mudah di-track dengan Git

## 📚 Referensi

- **PlantUML Official**: http://plantuml.com/
- **PlantUML Online**: http://www.plantuml.com/plantuml/uml/
- **PlantUML Syntax**: http://plantuml.com/guide
- **VS Code Extension**: Search "PlantUML" di VS Code Marketplace

---

**Happy Diagramming! 🎨**

