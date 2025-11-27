# Dokumentasi UML - Sistem Manajemen Rumah Sakit Pemerintah (RSPemerintah)

Dokumentasi ini berisi 7 diagram UML yang menggambarkan model analisis sistem RSPemerintah.

## 📋 Daftar Diagram

1. **3.1 Use Case Diagram** - Diagram use case yang menunjukkan aktor dan use case dalam sistem
2. **3.2 Flowchart** - Diagram flowchart yang menggambarkan alur proses registrasi dan triage pasien
3. **3.3 Flow Graph** - Diagram flow graph yang menunjukkan alur kontrol sistem
4. **3.4 Activity Diagram** - Diagram aktivitas yang menggambarkan aktivitas dan keputusan dalam sistem
5. **3.5 Sequence Diagram** - Diagram sequence yang menunjukkan interaksi antar objek dalam sistem
6. **3.6 Class Diagram** - Diagram kelas yang menunjukkan struktur kelas dan relasinya
7. **3.7 Entity Relationship Diagram** - Diagram ERD yang menunjukkan struktur database dan relasi antar entitas

## 🛠️ Cara Menggunakan

### Prasyarat

Untuk melihat dan mengedit diagram UML ini, Anda memerlukan:

1. **PlantUML** - Tool untuk membuat diagram UML dari kode
   - Download: http://plantuml.com/download
   - Atau gunakan extension di VS Code: "PlantUML"
   - Atau gunakan online editor: http://www.plantuml.com/plantuml/uml/

2. **VS Code Extension (Opsional)**
   - Install extension "PlantUML" di VS Code
   - Tekan `Alt+D` untuk preview diagram

### Cara Render Diagram

#### Opsi 1: Menggunakan VS Code Extension
1. Install extension "PlantUML" di VS Code
2. Buka file `.puml`
3. Tekan `Alt+D` atau klik kanan → "Preview PlantUML"

#### Opsi 2: Menggunakan PlantUML Online
1. Buka http://www.plantuml.com/plantuml/uml/
2. Copy isi file `.puml`
3. Paste ke editor online
4. Diagram akan otomatis ter-render

#### Opsi 3: Menggunakan Command Line
```bash
# Install PlantUML (Java required)
# Download plantuml.jar dari http://plantuml.com/download

# Generate PNG
java -jar plantuml.jar dokumentasi/uml/3.1_Use_Case_Diagram.puml

# Generate semua diagram
java -jar plantuml.jar dokumentasi/uml/*.puml
```

#### Opsi 4: Menggunakan Docker
```bash
docker run -d -p 8080:8080 plantuml/plantuml-server:jetty
# Akses http://localhost:8080
```

## 📊 Deskripsi Diagram

### 3.1 Use Case Diagram
Menunjukkan aktor-aktor dalam sistem (Petugas Registrasi, Petugas Triage, Petugas Medis, Admin, Pasien) dan use case yang dapat mereka lakukan. Termasuk relasi include dan extend antar use case.

### 3.2 Flowchart
Menggambarkan alur proses mulai dari login, registrasi pasien dengan berbagai kategori, proses triage, scan QR wristband, hingga logout.

### 3.3 Flow Graph
Menunjukkan alur kontrol sistem dengan node-node yang mewakili berbagai fungsi dan kondisi dalam sistem, termasuk entry point, authentication, dan berbagai flow (registration, triage, QR scanner, patient management).

### 3.4 Activity Diagram
Menggambarkan aktivitas yang dilakukan oleh berbagai aktor (Petugas Registrasi, Petugas Triage, Petugas Medis) dan sistem dalam proses registrasi, triage, dan scan QR wristband.

### 3.5 Sequence Diagram
Menunjukkan interaksi antar objek dalam 3 skenario utama:
- Registrasi Pasien
- Triage Pasien
- Scan QR Wristband

### 3.6 Class Diagram
Menampilkan struktur kelas dalam sistem termasuk:
- Models (User, Patient, TriageRecord)
- Livewire Components (PatientRegistration, TriageForm, QRWristbandScanner, dll)
- Enums (PatientCategory, ServiceType, TriagePriority)
- Relasi antar kelas

### 3.7 Entity Relationship Diagram
Menunjukkan struktur database dengan 3 entitas utama:
- **users** - Tabel pengguna sistem
- **patients** - Tabel data pasien dengan semua atributnya
- **triage_records** - Tabel rekaman triage pasien

Termasuk foreign key relationships dan indexes.

## 📝 Catatan

- Semua diagram menggunakan format PlantUML yang standar
- Diagram dapat di-export ke berbagai format (PNG, SVG, PDF, dll)
- File dapat diedit menggunakan text editor atau PlantUML editor
- Diagram akan otomatis ter-update saat kode berubah (jika menggunakan generator)

## 🔄 Update Diagram

Jika ada perubahan pada sistem, update diagram yang relevan:
- Perubahan fitur baru → Update Use Case Diagram
- Perubahan alur proses → Update Flowchart dan Activity Diagram
- Perubahan struktur kelas → Update Class Diagram
- Perubahan database → Update ERD

---

**Dibuat untuk:** Sistem Manajemen Rumah Sakit Pemerintah (RSPemerintah)  
**Format:** PlantUML (.puml)  
**Versi:** 1.0

