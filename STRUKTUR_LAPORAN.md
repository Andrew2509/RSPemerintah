# STRUKTUR LAPORAN PROYEK

## Sistem Manajemen Rumah Sakit Pemerintah (RSPemerintah)

---

## HALAMAN JUDUL

---

## HALAMAN PENGESAHAN

---

## KATA PENGANTAR

---

## DAFTAR ISI

---

## DAFTAR GAMBAR

---

## DAFTAR TABEL

---

## DAFTAR LAMPIRAN

---

## BAB I PENDAHULUAN

### 1.1 Abstrak

-   Ringkasan singkat tentang sistem yang dikembangkan
-   Teknologi yang digunakan (Laravel 12, Livewire 3, Tailwind CSS 4)
-   Fitur utama sistem
-   Hasil yang dicapai

### 1.2 Latar Belakang

-   Kondisi rumah sakit pemerintah saat ini
-   Permasalahan yang dihadapi dalam manajemen pasien
-   Kebutuhan akan sistem informasi terintegrasi
-   Dampak dari sistem manual yang masih digunakan
-   Regulasi dan standar yang harus dipenuhi (SISRUTE, BPJS, dll)

### 1.3 Rumusan Masalah

-   Identifikasi masalah utama yang dihadapi
-   Keterbatasan sistem manual
-   Kebutuhan akan digitalisasi proses
-   Masalah dalam manajemen data pasien
-   Tantangan dalam sistem triage dan prioritas pasien

### 1.4 Ruang Lingkup Permasalahan

-   Batasan masalah yang akan diselesaikan
-   Fitur yang akan diimplementasikan
-   Fitur yang tidak termasuk dalam scope
-   Keterbatasan teknis dan non-teknis
-   Asumsi yang digunakan dalam pengembangan

### 1.5 Tujuan

-   Tujuan umum pengembangan sistem
-   Tujuan khusus yang ingin dicapai
-   Sasaran fungsional sistem
-   Sasaran non-fungsional (performance, security, usability)

### 1.6 Manfaat

-   Manfaat bagi rumah sakit
-   Manfaat bagi petugas medis
-   Manfaat bagi pasien
-   Manfaat bagi manajemen rumah sakit
-   Manfaat jangka panjang

### 1.7 Ruang Lingkup Sistem

-   **Fitur Utama:**
    -   Registrasi Pasien
    -   Manajemen Data Pasien
    -   Sistem Triage (ESI Level)
    -   QR Wristband Scanner
    -   Dashboard dan Statistik
-   **Pengguna Sistem:**
    -   Admin
    -   Petugas Registrasi
    -   Petugas Triage
    -   Dokter
-   **Teknologi yang Digunakan:**
    -   Backend: Laravel 12 (PHP 8.2+)
    -   Frontend: Livewire 3, Tailwind CSS 4
    -   Database: SQLite (dapat diganti MySQL/PostgreSQL)
    -   Version Control: Git

---

## BAB II TINJAUAN PUSTAKA

### 2.1 Landasan Teori

-   Konsep Sistem Informasi Rumah Sakit
-   Manajemen Data Pasien
-   Sistem Triage dan ESI (Emergency Severity Index)
-   QR Code Technology
-   Web Application Architecture

### 2.2 Penelitian Terkait

-   Studi literatur tentang sistem manajemen rumah sakit
-   Perbandingan dengan sistem sejenis
-   Best practices dalam pengembangan sistem kesehatan

### 2.3 Teknologi Terkait

-   Laravel Framework
-   Livewire Framework
-   Tailwind CSS
-   Database Management System

---

## BAB III ANALISIS DAN PERANCANGAN SISTEM

### 3.1 Analisis Sistem Berjalan

-   Analisis proses bisnis saat ini
-   Identifikasi masalah dalam sistem manual
-   Analisis kebutuhan pengguna
-   Analisis kebutuhan sistem

### 3.2 Perancangan Sistem

-   **3.2.1 Use Case Diagram**
    -   Aktor dan use case
    -   Deskripsi use case
-   **3.2.2 Activity Diagram**
    -   Alur proses registrasi pasien
    -   Alur proses triage
    -   Alur proses scan QR wristband
-   **3.2.3 Sequence Diagram**
    -   Interaksi antar komponen sistem
    -   Alur komunikasi user-system-database
-   **3.2.4 Class Diagram**
    -   Struktur kelas dan relasi
    -   Model data (Patient, TriageRecord, User)
-   **3.2.5 Entity Relationship Diagram (ERD)**
    -   Struktur database
    -   Relasi antar tabel
-   **3.2.6 Flowchart**
    -   Alur logika sistem
    -   Alur proses bisnis

### 3.3 Perancangan Database

-   Normalisasi database
-   Struktur tabel
-   Relasi antar tabel
-   Index dan constraint

### 3.4 Perancangan Antarmuka

-   Wireframe halaman utama
-   Mockup antarmuka pengguna
-   User Experience (UX) Design

---

## BAB IV IMPLEMENTASI SISTEM

### 4.1 Implementasi Manajemen Data

-   **4.1.1 Struktur Database**
    -   Tabel patients
    -   Tabel triage_records
    -   Tabel users
    -   Migrations dan schema
-   **4.1.2 Model dan Eloquent ORM**
    -   Model Patient dengan relasi dan method
    -   Model TriageRecord dengan algoritma perhitungan
    -   Model User
-   **4.1.3 Data Validation**
    -   Validasi input data pasien
    -   Validasi data triage
    -   Error handling
-   **4.1.4 Data Generation**
    -   Auto-generate Medical Record Number (MRN)
    -   Auto-generate National MRN
    -   Auto-generate QR Code
    -   Auto-generate Wristband Number
-   **4.1.5 Data Query dan Filtering**
    -   Scope methods untuk filtering
    -   Search functionality
    -   Pagination

### 4.2 Implementasi Interaksi Sistem

-   **4.2.1 Komponen Livewire**
    -   PatientRegistration component
    -   PatientList component
    -   PatientDetail component
    -   PatientEdit component
    -   TriageForm component
    -   QRWristbandScanner component
    -   Dashboard component
-   **4.2.2 Routing dan Navigation**
    -   Web routes configuration
    -   Route naming
    -   Route parameters
-   **4.2.3 Form Handling**
    -   Form validation
    -   Form submission
    -   Real-time validation dengan Livewire
-   **4.2.4 User Interface**
    -   Blade templates
    -   Tailwind CSS styling
    -   Responsive design
    -   Component reusability

### 4.3 Implementasi Sekuritas Sistem

-   **4.3.1 Authentication dan Authorization**
    -   User authentication
    -   Role-based access control (jika ada)
    -   Session management
-   **4.3.2 Data Protection**
    -   Input sanitization
    -   SQL injection prevention (Eloquent ORM)
    -   XSS protection
    -   CSRF protection
-   **4.3.3 Data Privacy**
    -   Enkripsi data sensitif (jika diperlukan)
    -   Access logging
    -   Audit trail untuk perubahan data
-   **4.3.4 Security Best Practices**
    -   Environment variables untuk konfigurasi sensitif
    -   Secure password hashing
    -   HTTPS implementation

### 4.4 Implementasi Proses Bisnis dan Algoritma

-   **4.4.1 Algoritma Registrasi Pasien**
    -   Validasi NIK
    -   Generate nomor rekam medis
    -   Generate QR code
    -   Klasifikasi kategori pasien (Umum, BPJS, SISRUTE, Telemedis)
-   **4.4.2 Algoritma Sistem Triage**
    -   Perhitungan GCS (Glasgow Coma Scale)
    -   Perhitungan Vital Sign Score
    -   Penentuan ESI Level (1-5)
    -   Penentuan Priority berdasarkan ESI
    -   Auto-activation Consent Emergency Protocol
-   **4.4.3 Algoritma QR Wristband Scanner**
    -   QR code generation
    -   QR code validation
    -   Patient lookup berdasarkan QR code
-   **4.4.4 Algoritma Telemedicine**
    -   Perhitungan expected arrival time
    -   Tracking kedatangan pasien
    -   Status monitoring
-   **4.4.5 Business Logic Implementation**
    -   Patient category determination
    -   Service type assignment
    -   Status management

### 4.5 Implementasi Arsitektur Sistem

-   **4.5.1 Arsitektur Aplikasi**
    -   MVC (Model-View-Controller) pattern
    -   Livewire component architecture
    -   Service layer (jika ada)
-   **4.5.2 Struktur Folder dan File**
    -   Organisasi kode (app/, resources/, database/)
    -   Naming conventions
    -   Code organization best practices
-   **4.5.3 Dependency Management**
    -   Composer untuk PHP dependencies
    -   NPM untuk JavaScript dependencies
    -   Version control
-   **4.5.4 Configuration Management**
    -   Environment configuration (.env)
    -   Application configuration files
    -   Service providers
-   **4.5.5 Database Architecture**
    -   Migration system
    -   Seeder untuk data awal
    -   Database relationships

---

## BAB V PENGUJIAN SISTEM

### 5.1 Metodologi Pengujian

-   Strategi pengujian
-   Jenis pengujian yang dilakukan
-   Tools pengujian

### 5.2 Pengujian Fungsional

-   Test case untuk setiap fitur
-   Hasil pengujian
-   Bug yang ditemukan dan solusinya

### 5.3 Pengujian Non-Fungsional

-   Performance testing
-   Security testing
-   Usability testing
-   Compatibility testing

### 5.4 Hasil Pengujian

-   Summary hasil pengujian
-   Analisis hasil
-   Rekomendasi perbaikan

---

## BAB VI MANAJEMEN PROYEK

### 6.1 Perencanaan Proyek

-   **6.1.1 Timeline Proyek**
    -   Fase perencanaan
    -   Fase analisis dan desain
    -   Fase implementasi
    -   Fase pengujian
    -   Fase deployment
-   **6.1.2 Resource Allocation**
    -   Tim pengembang
    -   Tools dan teknologi
    -   Budget (jika ada)

### 6.2 Eksekusi Proyek

-   **6.2.1 Metodologi Pengembangan**
    -   Agile/Scrum (jika digunakan)
    -   Sprint planning
    -   Daily standup (jika ada)
-   **6.2.2 Version Control**
    -   Git workflow
    -   Branching strategy
    -   Commit history

### 6.3 Monitoring dan Kontrol

-   **6.3.1 Progress Tracking**
    -   Task management
    -   Milestone tracking
    -   Issue tracking
-   **6.3.2 Update Kurva S (S-Curve)**
    -   **Kurva S Awal (Baseline)**
        -   Planned progress over time
        -   Resource allocation baseline
    -   **Kurva S Update (Actual Progress)**
        -   Actual progress tracking
        -   Variance analysis (planned vs actual)
        -   Performance indicators:
            -   Schedule Performance Index (SPI)
            -   Cost Performance Index (CPI) (jika ada)
        -   Trend analysis
        -   Forecast completion date
    -   **Analisis Kurva S**
        -   Identifikasi delay atau ahead of schedule
        -   Identifikasi bottleneck
        -   Rekomendasi corrective action
        -   Risk assessment berdasarkan kurva
    -   **Visualisasi Kurva S**
        -   Grafik planned vs actual progress
        -   Cumulative progress chart
        -   Milestone achievement chart

### 6.4 Manajemen Risiko

-   Identifikasi risiko
-   Analisis risiko
-   Mitigasi risiko
-   Risk monitoring

### 6.5 Dokumentasi Proyek

-   Technical documentation
-   User manual
-   API documentation (jika ada)
-   Code documentation

---

## BAB VII HASIL DAN PEMBAHASAN

### 7.1 Hasil Implementasi

-   Fitur yang berhasil diimplementasikan
-   Screenshot antarmuka sistem
-   Demo sistem

### 7.2 Pembahasan

-   Analisis hasil implementasi
-   Perbandingan dengan tujuan awal
-   Kelebihan sistem
-   Keterbatasan sistem

### 7.3 Evaluasi Sistem

-   Evaluasi dari sisi fungsional
-   Evaluasi dari sisi non-fungsional
-   Feedback dari pengguna (jika ada)

---

## BAB VIII KESIMPULAN DAN SARAN

### 8.1 Kesimpulan

-   Ringkasan pencapaian proyek
-   Tujuan yang tercapai
-   Kontribusi sistem

### 8.2 Saran

-   Saran untuk pengembangan selanjutnya
-   Saran untuk perbaikan sistem
-   Saran untuk implementasi di lingkungan produksi

---

## DAFTAR PUSTAKA

---

## LAMPIRAN

### Lampiran A: Kode Sumber (Source Code)

-   Struktur folder proyek
-   File-file penting

### Lampiran B: Screenshot Sistem

-   Halaman-halaman utama
-   Fitur-fitur sistem

### Lampiran C: Dokumentasi UML

-   Use Case Diagram
-   Activity Diagram
-   Sequence Diagram
-   Class Diagram
-   ERD
-   Flowchart

### Lampiran D: Database Schema

-   DDL (Data Definition Language)
-   DML (Data Manipulation Language) untuk sample data

### Lampiran E: User Manual

-   Panduan penggunaan sistem
-   Troubleshooting guide

### Lampiran F: Test Cases

-   Test case documentation
-   Test results

### Lampiran G: Dokumentasi Proyek

-   Meeting minutes (jika ada)
-   Change log
-   Release notes

---

## CATATAN PENTING UNTUK KURVA S (S-CURVE)

### Format Update Kurva S yang Disarankan:

1. **Tabel Progress Tracking:**

    - Tanggal update
    - Fase proyek
    - Planned progress (%)
    - Actual progress (%)
    - Variance
    - Status

2. **Grafik Kurva S:**

    - Sumbu X: Waktu (minggu/bulan)
    - Sumbu Y: Progress (%)
    - Kurva Planned (baseline)
    - Kurva Actual (update)
    - Milestone markers

3. **Analisis:**

    - SPI (Schedule Performance Index) = Actual Progress / Planned Progress
    - Identifikasi penyebab variance
    - Action plan untuk recovery

4. **Update Periodik:**
    - Update mingguan atau sesuai milestone
    - Dokumentasi perubahan
    - Forecast update

---

**Catatan:** Struktur ini dapat disesuaikan dengan kebutuhan dan format laporan yang diminta oleh institusi atau pembimbing.
