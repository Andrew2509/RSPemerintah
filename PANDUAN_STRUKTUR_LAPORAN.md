# PANDUAN PENGGUNAAN STRUKTUR LAPORAN

## Ringkasan

Dokumen ini menjelaskan struktur laporan proyek Sistem Manajemen Rumah Sakit Pemerintah (RSPemerintah) yang telah dibuat. Struktur ini mengikuti format standar laporan proyek dengan penekanan khusus pada bagian implementasi dan manajemen proyek.

---

## File yang Tersedia

1. **STRUKTUR_LAPORAN.md** - Struktur lengkap laporan dengan semua bab dan sub-bab
2. **TEMPLATE_KURVA_S.md** - Template detail untuk bagian Update Kurva S
3. **PANDUAN_STRUKTUR_LAPORAN.md** - File ini, berisi panduan penggunaan

---

## Cara Menggunakan Struktur Laporan

### 1. Persiapan

- Baca seluruh struktur laporan di `STRUKTUR_LAPORAN.md`
- Identifikasi bagian yang perlu diisi
- Siapkan data dan dokumentasi yang diperlukan

### 2. Pengisian Konten

#### BAB I - Pendahuluan
- **Abstrak:** Ringkas dalam 200-300 kata tentang sistem yang dikembangkan
- **Latar Belakang:** Jelaskan kondisi rumah sakit dan kebutuhan sistem
- **Rumusan Masalah:** Identifikasi masalah yang akan diselesaikan
- **Ruang Lingkup:** Batasi scope proyek dengan jelas
- **Tujuan & Manfaat:** Tuliskan tujuan spesifik dan manfaat yang diharapkan

#### BAB II - Tinjauan Pustaka
- Kumpulkan referensi dari jurnal, buku, atau dokumentasi teknologi
- Bandingkan dengan sistem sejenis
- Jelaskan teknologi yang digunakan

#### BAB III - Analisis dan Perancangan
- Gunakan file UML yang sudah ada di folder `dokumentasi/uml/`
- Dokumentasikan semua diagram (Use Case, Activity, Sequence, Class, ERD)
- Jelaskan alur proses bisnis

#### BAB IV - Implementasi
Bagian ini terbagi menjadi 5 sub-bab utama:

**4.1 Implementasi Manajemen Data**
- Dokumentasikan struktur database
- Jelaskan model dan relasi
- Tunjukkan validasi dan generation data

**4.2 Implementasi Interaksi Sistem**
- Dokumentasikan komponen Livewire
- Jelaskan routing dan navigation
- Tunjukkan form handling dan UI

**4.3 Implementasi Sekuritas Sistem**
- Jelaskan authentication/authorization
- Dokumentasikan data protection
- Tunjukkan security best practices

**4.4 Implementasi Proses Bisnis dan Algoritma**
- Dokumentasikan algoritma triage (GCS, Vital Sign Score, ESI Level)
- Jelaskan algoritma registrasi pasien
- Tunjukkan business logic implementation

**4.5 Implementasi Arsitektur Sistem**
- Dokumentasikan arsitektur aplikasi
- Jelaskan struktur folder dan file
- Tunjukkan configuration management

#### BAB V - Pengujian Sistem
- Buat test cases untuk setiap fitur
- Dokumentasikan hasil pengujian
- Analisis bug dan solusinya

#### BAB VI - Manajemen Proyek
**PENTING:** Bagian ini memerlukan perhatian khusus untuk **Update Kurva S**

- Gunakan template di `TEMPLATE_KURVA_S.md`
- Update progress secara berkala
- Dokumentasikan variance dan action plan
- Buat grafik perbandingan planned vs actual

#### BAB VII - Hasil dan Pembahasan
- Tampilkan screenshot sistem
- Analisis hasil implementasi
- Bandingkan dengan tujuan awal

#### BAB VIII - Kesimpulan dan Saran
- Ringkas pencapaian proyek
- Berikan saran untuk pengembangan selanjutnya

---

## Panduan Khusus: Update Kurva S

### Apa itu Kurva S?

Kurva S (S-Curve) adalah grafik yang menunjukkan progress proyek dari waktu ke waktu. Kurva ini berbentuk "S" karena:
- Awal proyek: Progress lambat (perencanaan, analisis)
- Tengah proyek: Progress cepat (implementasi)
- Akhir proyek: Progress melambat (testing, dokumentasi)

### Komponen Kurva S

1. **Baseline (Kurva Rencana)**
   - Progress yang direncanakan dari awal
   - Berdasarkan timeline dan milestone

2. **Actual (Kurva Aktual)**
   - Progress yang benar-benar terjadi
   - Di-update secara berkala

3. **Variance Analysis**
   - Perbedaan antara planned dan actual
   - Dihitung dengan SPI (Schedule Performance Index)

### Cara Membuat Update Kurva S

1. **Tentukan Update Period**
   - Mingguan (disarankan)
   - Atau sesuai milestone

2. **Kumpulkan Data**
   - Progress actual untuk setiap fase
   - Milestone yang tercapai
   - Issue atau delay yang terjadi

3. **Hitung Metrics**
   - Cumulative progress (%)
   - Variance (actual - planned)
   - SPI = Actual Progress / Planned Progress

4. **Buat Grafik**
   - Gunakan Excel, Google Sheets, atau tools grafik lainnya
   - Plot planned vs actual
   - Tandai milestone

5. **Analisis**
   - Identifikasi variance
   - Cari penyebab delay atau ahead
   - Buat action plan

6. **Dokumentasikan**
   - Update tabel progress
   - Update grafik
   - Tulis analisis dan action plan

### Template Update Kurva S

Gunakan template di `TEMPLATE_KURVA_S.md` yang sudah menyediakan:

- Tabel baseline progress
- Tabel update progress dengan variance
- Grafik perbandingan
- Analisis SPI
- Milestone tracking
- Risk assessment
- Forecast dan rekomendasi

### Contoh Update

```
Update #1 - Minggu 4

Planned: 30%
Actual: 27%
Variance: -3%
SPI: 0.90 (Behind Schedule)

Analisis:
- Delay pada fase analisis kebutuhan
- Perlu waktu lebih untuk memahami requirement

Action Plan:
- Akselerasi pada fase implementasi
- Alokasikan lebih banyak resource
```

---

## Tips Menulis Laporan

### 1. Konsistensi
- Gunakan format yang konsisten di seluruh laporan
- Gunakan terminologi yang sama
- Ikuti style guide (jika ada)

### 2. Visualisasi
- Gunakan diagram dan grafik
- Tambahkan screenshot untuk UI
- Buat tabel untuk data yang kompleks

### 3. Referensi
- Sitasi yang benar untuk semua referensi
- Gunakan format sitasi yang konsisten
- Daftar pustaka lengkap

### 4. Bahasa
- Gunakan bahasa Indonesia yang baik dan benar
- Hindari bahasa gaul atau tidak formal
- Periksa ejaan dan tata bahasa

### 5. Detail Teknis
- Jelaskan implementasi dengan detail
- Sertakan code snippets jika relevan
- Dokumentasikan decision yang diambil

---

## Checklist Sebelum Submit

- [ ] Semua bab sudah terisi
- [ ] Diagram UML lengkap dan jelas
- [ ] Screenshot sistem tersedia
- [ ] Update Kurva S lengkap dengan analisis
- [ ] Test cases dan hasil pengujian terdokumentasi
- [ ] Daftar pustaka lengkap
- [ ] Lampiran lengkap
- [ ] Ejaan dan tata bahasa sudah diperiksa
- [ ] Format konsisten di seluruh dokumen
- [ ] Nomor halaman dan daftar isi sudah benar

---

## Sumber Data untuk Laporan

### Dari Proyek Ini:

1. **Kode Sumber:**
   - `app/Models/` - Model dan business logic
   - `app/Livewire/` - Komponen interaksi
   - `database/migrations/` - Struktur database
   - `routes/web.php` - Routing

2. **Dokumentasi UML:**
   - `dokumentasi/uml/` - Semua diagram UML

3. **Dokumentasi:**
   - `README.md` - Overview proyek
   - File-file ini untuk struktur laporan

4. **Database:**
   - `database/database.sqlite` - Struktur database
   - Migration files untuk schema

### Data yang Perlu Dikumpulkan:

1. **Progress Tracking:**
   - Timeline actual
   - Milestone dates
   - Task completion

2. **Testing:**
   - Test cases
   - Test results
   - Bug reports

3. **Screenshots:**
   - Setiap halaman/fitur
   - Error messages (jika relevan)
   - Dashboard dan statistik

---

## Format File Output

Disarankan untuk membuat laporan dalam format:

- **Word (.docx)** - Untuk editing dan formatting
- **PDF** - Untuk final submission
- **Markdown (.md)** - Untuk version control (opsional)

---

## Bantuan Tambahan

Jika memerlukan bantuan lebih lanjut:

1. Review struktur laporan di `STRUKTUR_LAPORAN.md`
2. Gunakan template kurva S di `TEMPLATE_KURVA_S.md`
3. Lihat dokumentasi UML di `dokumentasi/uml/`
4. Baca README.md untuk overview proyek

---

**Selamat menulis laporan!**

