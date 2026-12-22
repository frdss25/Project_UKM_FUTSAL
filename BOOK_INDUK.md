# BOOK INDUK PERANCANGAN SISTEM (MASTER BLUEPRINT)

**Judul Skripsi:** Metode *Simple Additive Weighting* (SAW) pada Sistem Penilaian Partisipasi Unit Kegiatan Mahasiswa (UKM Olahraga) Berbasis Web  
**Penyusun:** Khaiz Firdaus (234110601074)  
**Institusi:** Program Studi Informatika, Fakultas Sains dan Teknologi, UIN Prof. K.H. Saifuddin Zuhri Purwokerto  
**Studi Kasus:** UKM Olahraga Cabang Futsal  
**Metode Pengembangan:** *Research and Development* (R&D) dengan model *Waterfall*  

---

## 1. Tujuan & Ruang Lingkup Sistem

Dokumen ini menjadi pegangan utama (*single source of truth*) dalam perancangan, pembangunan, hingga pengujian aplikasi web penilaian partisipasi anggota UKM Futsal agar tidak terjadi ambiguitas selama proses pengerjaan maupun penyusunan Bab III & Bab IV skripsi.

### 1.1 Masalah yang Diselesaikan
1. Penilaian partisipasi anggota UKM Futsal sebelumnya dilakukan secara manual dan subjektif sehingga rawan bias dan sulit dipertanggungjawabkan.
2. Rekapitulasi kehadiran latihan dan keaktifan kegiatan memakan waktu lama dan rentan kesalahan pencatatan.
3. Anggota UKM belum memiliki akses yang transparan untuk mengetahui hasil penilaian keaktifan mereka.

### 1.2 Ruang Lingkup (*In-Scope*)
- Manajemen periode penilaian (multi-semester/periode).
- Manajemen data anggota UKM Futsal dan akun login.
- Presensi latihan/kegiatan berbasis **Scan QR Code** oleh anggota (dengan token sesi dinamis) + fallback input manual oleh pengurus.
- Manajemen kriteria & bobot SAW yang **dinamis** (dapat diubah dari antarmuka Admin tanpa mengubah kode program, dengan validasi total bobot = 100%).
- Sinkronisasi otomatis data kehadiran QR ke nilai kriteria **C1 (Kehadiran Latihan)** dan/atau **C2 (Partisipasi Kegiatan)**.
- Perhitungan metode **SAW** secara transparan (menampilkan Matriks Keputusan, Matriks Normalisasi, Nilai Preferensi $V_i$, dan Peringkat).
- Export / cetak laporan hasil perangkingan ke format **PDF**.
- Portal anggota (*read-only*) untuk melihat riwayat absensi, rincian nilai kriteria, dan peringkat.

### 1.3 Batasan (*Out-of-Scope*)
- Tidak membahas keamanan jaringan tingkat infrastruktur server.
- Tidak mengelola keuangan/kas organisasi, peminjaman alat, atau jadwal pertandingan eksternal.
- Studi kasus difokuskan pada UKM Olahraga cabang **Futsal**.

---

## 2. Aktor & Matriks Hak Akses (RBAC)

Sistem memiliki **2 aktor utama**:

| Fitur / Modul | Admin (Pengurus UKM) | Anggota UKM |
| :--- | :---: | :---: |
| Login / Logout & Ubah Password | Ya | Ya |
| Lihat Dashboard Ringkasan | Ya (Statistik Lengkap) | Ya (Ringkasan Pribadi) |
| Kelola Periode Penilaian (CRUD) | Ya | Tidak |
| Kelola Data Anggota (CRUD) | Ya | Tidak |
| Kelola Kriteria & Bobot SAW (CRUD) | Ya | Tidak |
| Kelola Sub-Kriteria / Rubrik Nilai | Ya | Tidak |
| Buat Sesi Latihan & Tampilkan QR Code | Ya | Tidak |
| Input / Koreksi Absensi Manual (Izin/Sakit) | Ya | Tidak |
| Scan QR Code untuk Absensi | Tidak | Ya |
| Lihat Riwayat Absensi Pribadi | Tidak | Ya |
| Input / Edit Nilai Kriteria (C3–C5) | Ya | Tidak |
| Jalankan & Lihat Detail Perhitungan SAW | Ya | Lihat Nilai & Ranking |
| Export Laporan Hasil Penilaian (PDF) | Ya | Tidak |

---

## 3. Use Case & Alur Kerja Sistem

### 3.1 Daftar Use Case
- **UC-01 Autentikasi:** Admin dan Anggota masuk ke sistem menggunakan NIM/Username dan Password.
- **UC-02 Kelola Periode:** Admin membuat dan mengaktifkan periode penilaian (misal: `2026 Ganjil`).
- **UC-03 Kelola Anggota:** Admin menambah, mengubah, menonaktifkan, atau menghapus data anggota UKM Futsal.
- **UC-04 Kelola Kriteria & Bobot:** Admin mengatur kriteria C1–C5, tipe (`Benefit`/`Cost`), bobot persentase (total wajib 100%), serta rubrik skor 1–5.
- **UC-05 Kelola Sesi & QR Absensi:** Admin membuat sesi latihan/kegiatan; sistem menghasilkan QR token aktif yang dapat di-refresh berkala.
- **UC-06 Scan QR Presensi:** Anggota membuka kamera di web untuk memindai QR Code sesi aktif; sistem mencatat status `Hadir` dan timestamp.
- **UC-07 Input & Sinkronisasi Nilai:** Nilai kehadiran C1 dihitung otomatis dari rekap absensi QR; Admin menginput nilai kriteria C2–C5 berdasarkan rubrik.
- **UC-08 Perhitungan & Perangkingan SAW:** Sistem menghitung matriks normalisasi, nilai preferensi $V_i$, dan mengurutkan peringkat anggota.
- **UC-09 Transparansi & Cetak Laporan:** Anggota melihat skor akhir, predikat, dan rincian nilai pribadinya (tanpa klasemen publik agar menjaga kekompakan tim); Admin melihat peringkat lengkap & mencetak laporan PDF resmi.

### 3.2 Alur Kerja Utama (*End-to-End Flowchart*)

```mermaid
flowchart TD
    A["Admin Login & Aktifkan Periode"] --> B["Atur Kriteria & Bobot SAW (Total = 100%)"]
    B --> C["Buat Sesi Latihan / Kegiatan & Generate QR"]
    C --> D["Anggota Login & Scan QR Code di Lapangan"]
    D --> E{"Validasi Token QR, Waktu & Duplikasi"}
    E -- "Valid" --> F["Catat Kehadiran (Hadir + Timestamp)"]
    E -- "Tidak Valid / Expired / Sudah Absen" --> G["Tolak Scan & Tampilkan Pesan Error"]
    F --> H["Rekap Kehadiran Otomatis Mengisi Nilai C1"]
    H --> I["Admin Input / Lengkapi Nilai C2-C5"]
    I --> J["Proses Hitung SAW: Normalisasi & Preferensi Vi"]
    J --> K["Tampilkan Tabel Peringkat & Export PDF"]
    K --> L["Anggota Lihat Transparansi Nilai & Peringkat"]
```

### 3.3 Mekanisme Keamanan QR Code Absensi
1. **Token Dinamis:** Setiap sesi memiliki `qr_token` unik. Layar Admin dapat me-refresh token secara otomatis (misal tiap 60 detik) atau menutup sesi secara manual begitu latihan selesai, sehingga foto QR yang disebar ke grup chat tidak dapat dipakai.
2. **Satu Akun Satu Scan:** Database menerapkan aturan unik `(session_id, member_id)` sehingga satu anggota tidak dapat melakukan scan dua kali pada sesi yang sama.
3. **Fallback Manual:** Admin memiliki akses mengubah status anggota menjadi `Hadir`, `Izin`, atau `Alfa` jika terjadi kendala teknis di lapangan (HP mati/tidak ada sinyal).

---

## 4. Spesifikasi Metode *Simple Additive Weighting* (SAW)

### 4.1 Kriteria Penilaian (Pasca-Sempro: Pemain & Kiper)
Berdasarkan revisi proposal pasca-sempro (**Tabel 3.1 Pemain** & **Tabel 3.2 Kiper**, semua bertipe **Benefit**, skala 1–5 sesuai **Tabel 3.3**). Bobot tetap dapat diubah lewat menu Admin dengan validasi total = 100% per kategori:

**Kategori Pemain (`Anchor` / `Flank` / `Pivot`):**
| Kode | Nama Kriteria | Tipe | Bobot ($w_j$) | Sumber Nilai |
| :---: | :--- | :---: | :---: | :--- |
| **P1** | Stamina | Benefit | 0.20 (20%) | Penilaian Pelatih (Skala 1–5) |
| **P2** | Kecepatan | Benefit | 0.20 (20%) | Penilaian Pelatih (Skala 1–5) |
| **P3** | Kekuatan | Benefit | 0.20 (20%) | Penilaian Pelatih (Skala 1–5) |
| **P4** | Kerja Sama Tim | Benefit | 0.15 (15%) | Penilaian Pelatih (Skala 1–5) |
| **P5** | Kedisiplinan | Benefit | 0.25 (25%) | Otomatis dari % kehadiran QR Absensi |

**Kategori Kiper (`Kiper`):**
| Kode | Nama Kriteria | Tipe | Bobot ($w_j$) | Sumber Nilai |
| :---: | :--- | :---: | :---: | :--- |
| **K1** | Kejelian | Benefit | 0.20 (20%) | Penilaian Pelatih (Skala 1–5) |
| **K2** | Refleks | Benefit | 0.20 (20%) | Penilaian Pelatih (Skala 1–5) |
| **K3** | Keterampilan | Benefit | 0.20 (20%) | Penilaian Pelatih (Skala 1–5) |
| **K4** | Kedisiplinan | Benefit | 0.25 (25%) | Otomatis dari % kehadiran QR Absensi |
| **K5** | Konsentrasi | Benefit | 0.15 (15%) | Penilaian Pelatih (Skala 1–5) |

**Skala Penilaian (Tabel 3.3):** `5` = Sangat Baik | `4` = Baik | `3` = Cukup | `2` = Kurang | `1` = Sangat Kurang.
*(Untuk Kedisiplinan P5 & K4: `81–100%` = 5, `61–80%` = 4, `41–60%` = 3, `21–40%` = 2, `0–20%` = 1).*

### 4.2 Contoh Rubrik Skala Penilaian (1–5)
Agar penilaian C2–C5 tetap objektif dan terstandar:

- **C1 (Kehadiran Latihan):** Menggunakan persentase kehadiran langsung ($0 - 100$) atau dikonversi ke skala 1–5:
  - $81\% - 100\% = 5$ | $61\% - 80\% = 4$ | $41\% - 60\% = 3$ | $21\% - 40\% = 2$ | $0\% - 20\% = 1$
- **C2 (Partisipasi Kegiatan UKM):** 1 = Tidak pernah ikut, 2 = Ikut 1 kegiatan, 3 = Ikut 2 kegiatan, 4 = Ikut 3 kegiatan, 5 = Selalu aktif (>3 kegiatan).
- **C3 (Kontribusi Kepanitiaan):** 1 = Tidak pernah terlibat, 2 = Membantu non-struktural, 3 = Anggota panitia (1 kali), 4 = Anggota panitia (>1 kali), 5 = Koordinator / Panitia Inti.
- **C4 (Kedisiplinan Anggota):** 1 = Sangat sering terlambat/melanggar, 2 = Sering terlambat, 3 = Cukup disiplin, 4 = Disiplin, 5 = Sangat disiplin & tepat waktu.
- **C5 (Kontribusi Prestasi Tim):** 1 = Belum berkontribusi di tim/sparring, 2 = Aktif latihan & sparring internal, 3 = Masuk skuad turnamen, 4 = Membawa tim ke semifinal/peringkat, 5 = Membawa tim juara/prestasi terbaik.

### 4.3 Rumus Matematis di Sistem
1. **Normalisasi Matriks ($R$):**
   - Jika kriteria bertipe **Benefit**:
     $$r_{ij} = \frac{x_{ij}}{\max_i (x_{ij})}$$
   - Jika kriteria bertipe **Cost** (didukung sistem untuk fleksibilitas):
     $$r_{ij} = \frac{\min_i (x_{ij})}{x_{ij}}$$
   *(Catatan: Jika nilai $\max_i (x_{ij}) = 0$, maka $r_{ij} = 0$ untuk menghindari pembagian nol).*

2. **Nilai Preferensi ($V_i$):**
   $$V_i = \sum_{j=1}^{5} (w_j \times r_{ij})$$

3. **Perangkingan:**
   Alternatif (anggota) diurutkan berdasarkan nilai $V_i$ tertinggi ke terendah. Jika terdapat nilai $V_i$ yang sama persis, diurutkan berdasarkan nilai C1 (Kehadiran) tertinggi.

### 4.4 Simulasi Perhitungan Manual (Acuan Validasi Sistem)
Misalkan terdapat 3 anggota pada suatu periode:
- **Andi:** C1 = 5, C2 = 4, C3 = 5, C4 = 4, C5 = 4
- **Budi:** C1 = 4, C2 = 5, C3 = 3, C4 = 5, C5 = 3
- **Citra:** C1 = 3, C2 = 3, C3 = 4, C4 = 4, C5 = 5

**Nilai Maksimum tiap kolom (Benefit):**
$\max(C1)=5$, $\max(C2)=5$, $\max(C3)=5$, $\max(C4)=5$, $\max(C5)=5$.

**Matriks Normalisasi ($r_{ij}$):**
- **Andi:** $[5/5,\; 4/5,\; 5/5,\; 4/5,\; 4/5] = [1.0,\; 0.8,\; 1.0,\; 0.8,\; 0.8]$
- **Budi:** $[4/5,\; 5/5,\; 3/5,\; 5/5,\; 3/5] = [0.8,\; 1.0,\; 0.6,\; 1.0,\; 0.6]$
- **Citra:** $[3/5,\; 3/5,\; 4/5,\; 4/5,\; 5/5] = [0.6,\; 0.6,\; 0.8,\; 0.8,\; 1.0]$

**Nilai Preferensi ($V_i$) dengan bobot $[0.30, 0.20, 0.20, 0.15, 0.15]$:**
- $V_{\text{Andi}} = (0.30 \times 1.0) + (0.20 \times 0.8) + (0.20 \times 1.0) + (0.15 \times 0.8) + (0.15 \times 0.8) = 0.30 + 0.16 + 0.20 + 0.12 + 0.12 = \mathbf{0.90}$ (**Peringkat 1**)
- $V_{\text{Budi}} = (0.30 \times 0.8) + (0.20 \times 1.0) + (0.20 \times 0.6) + (0.15 \times 1.0) + (0.15 \times 0.6) = 0.24 + 0.20 + 0.12 + 0.15 + 0.09 = \mathbf{0.80}$ (**Peringkat 2**)
- $V_{\text{Citra}} = (0.30 \times 0.6) + (0.20 \times 0.6) + (0.20 \times 0.8) + (0.15 \times 0.8) + (0.15 \times 1.0) = 0.18 + 0.12 + 0.16 + 0.12 + 0.15 = \mathbf{0.73}$ (**Peringkat 3**)

---

## 5. Desain Database (ERD & Kamus Data)

### 5.1 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o| MEMBERS : "memiliki akun"
    PERIODS ||--o{ TRAINING_SESSIONS : "memiliki sesi"
    PERIODS ||--o{ ASSESSMENTS : "memiliki nilai"
    PERIODS ||--o{ SAW_RESULTS : "memiliki hasil"
    MEMBERS ||--o{ ATTENDANCES : "melakukan absen"
    MEMBERS ||--o{ ASSESSMENTS : "dinilai pada"
    MEMBERS ||--o{ SAW_RESULTS : "mendapat peringkat"
    TRAINING_SESSIONS ||--o{ ATTENDANCES : "mencatat"
    CRITERIA ||--o{ SUB_CRITERIA : "memiliki rubrik"
    CRITERIA ||--o{ ASSESSMENTS : "menjadi acuan"
```

### 5.2 Struktur Tabel (9 Tabel Inti)

1. **`users`**
   - `id` (PK), `name` (varchar), `username` (varchar, unique), `password` (varchar, hashed), `role` (enum: `'admin' | 'anggota'`), `created_at`
2. **`members`**
   - `id` (PK), `user_id` (FK -> `users.id`, nullable), `nim` (varchar, unique), `nama` (varchar), `angkatan` (varchar), `posisi` (enum: `'Kiper' | 'Anchor' | 'Flank' | 'Pivot'`), `no_hp` (varchar), `status` (enum: `'aktif' | 'nonaktif'`)
3. **`periods`**
   - `id` (PK), `nama_periode` (varchar, misal: `"Semester Ganjil 2026/2027"`), `tanggal_mulai` (date), `tanggal_selesai` (date), `is_active` (boolean)
4. **`criteria`**
   - `id` (PK), `kode` (varchar, unique: `'C1'..'C5'`), `nama_kriteria` (varchar), `bobot` (decimal 5,4 — misal `0.3000`), `jenis` (enum: `'benefit' | 'cost'`), `is_auto_attendance` (boolean, true untuk C1)
5. **`sub_criteria`**
   - `id` (PK), `criteria_id` (FK -> `criteria.id`), `label` (varchar, deskripsi rubrik), `nilai` (integer: `1..5`)
6. **`training_sessions`**
   - `id` (PK), `period_id` (FK -> `periods.id`), `judul_sesi` (varchar), `jenis` (enum: `'latihan' | 'kegiatan'`), `tanggal` (date), `waktu_mulai` (time), `waktu_selesai` (time), `qr_token` (varchar, unique), `status` (enum: `'buka' | 'tutup'`)
7. **`attendances`**
   - `id` (PK), `session_id` (FK -> `training_sessions.id`), `member_id` (FK -> `members.id`), `waktu_scan` (datetime), `status` (enum: `'hadir' | 'izin' | 'alfa'`), `metode` (enum: `'qr' | 'manual'`)
   - *Constraint:* `UNIQUE(session_id, member_id)`
8. **`assessments`**
   - `id` (PK), `period_id` (FK -> `periods.id`), `member_id` (FK -> `members.id`), `criteria_id` (FK -> `criteria.id`), `nilai` (decimal 8,2)
   - *Constraint:* `UNIQUE(period_id, member_id, criteria_id)`
9. **`saw_results`** *(Snapshot hasil perhitungan per periode)*
   - `id` (PK), `period_id` (FK -> `periods.id`), `member_id` (FK -> `members.id`), `total_nilai` (decimal 8,4), `peringkat` (integer), `calculated_at` (datetime)

---

## 6. Rancangan Antarmuka (Daftar Halaman)

### 6.1 Area Admin (Pengurus UKM)
1. **Halaman Login (`/login`):** Form username/NIM + password.
2. **Dashboard Admin (`/admin/dashboard`):** Kartu ringkasan (Total Anggota Aktif, Periode Aktif, Jumlah Sesi Latihan, Top 5 Anggota Terbaik + grafik batang skor).
3. **Manajemen Periode (`/admin/periods`):** Tambah/edit periode, tombol set sebagai "Periode Aktif".
4. **Manajemen Anggota (`/admin/members`):** Tabel daftar anggota, tambah/edit/hapus, pencarian berdasarkan NIM/nama/posisi, status aktif/nonaktif.
5. **Manajemen Kriteria & Bobot (`/admin/criteria`):** Tabel C1–C5, edit bobot & tipe (`Benefit`/`Cost`), indikator total bobot (harus `100%` sebelum bisa disimpan), modal kelola rubrik `sub_criteria`.
6. **Sesi Latihan & QR Code (`/admin/sessions`):** Buat sesi latihan, tombol **"Tampilkan QR"** (layar besar berisi QR Code dinamis + timer auto-refresh + daftar anggota yang sudah scan secara live), tombol tutup sesi, serta menu koreksi absensi manual.
7. **Penilaian Anggota (`/admin/assessments`):** Pilih periode $\rightarrow$ tombol **"Sinkronkan Kehadiran QR ke C1"** $\rightarrow$ tabel input nilai C2–C5 per anggota dengan dropdown rubrik 1–5.
8. **Proses & Hasil SAW (`/admin/saw`):** Menampilkan 3 tab/bagian transparan:
   - Tab 1: **Matriks Keputusan ($X$)**
   - Tab 2: **Matriks Normalisasi ($R$)**
   - Tab 3: **Nilai Preferensi ($V_i$) & Peringkat Akhir** + Tombol **Cetak Laporan PDF**.

### 6.2 Area Anggota (Mahasiswa)
1. **Dashboard Anggota (`/member/dashboard`):** Profil singkat, persentase kehadiran di periode aktif, dan peringkat saat ini.
2. **Scan QR Absensi (`/member/scan`):** Akses kamera browser (`html5-qrcode`) untuk memindai QR Code pengurus + notifikasi hasil scan (berhasil/gagal).
3. **Riwayat Kehadiran (`/member/attendances`):** Daftar sesi latihan yang diikuti beserta status (`Hadir`/`Izin`/`Alfa`) dan jam scan.
4. **Transparansi Nilai & Peringkat (`/member/ranking`):** Rincian nilai C1–C5 pribadi dan papan peringkat periode aktif.

---

## 7. Rencana Pengujian Sistem (Bab III & IV)

### 7.1 Skenario *Black Box Testing*
| Kode Uji | Fitur | Skenario Pengujian | Hasil yang Diharapkan |
| :--- | :--- | :--- | :--- |
| **BB-01** | Autentikasi | Login dengan kredensial salah vs benar | Ditolak jika salah; masuk dashboard sesuai role jika benar |
| **BB-02** | Validasi Bobot SAW | Admin mengubah total bobot kriteria menjadi 90% atau 110% | Sistem menolak penyimpanan & menampilkan peringatan total harus 100% |
| **BB-03** | Scan QR Valid | Anggota scan QR pada sesi berstatus `buka` | Tercatat `Hadir` dengan timestamp dan muncul di rekap Admin |
| **BB-04** | Scan QR Ganda | Anggota yang sama scan QR dua kali di sesi yang sama | Sistem menolak dengan pesan *"Anda sudah melakukan absensi pada sesi ini"* |
| **BB-05** | Scan QR Expired | Anggota scan QR setelah sesi ditutup / token berubah | Sistem menolak dengan pesan *"Sesi absensi sudah berakhir / QR tidak valid"* |
| **BB-06** | Sinkronisasi C1 | Admin klik sinkronisasi kehadiran ke penilaian | Nilai C1 otomatis terisi sesuai persentase/konversi hadir anggota |
| **BB-07** | Perhitungan SAW | Jalankan perhitungan SAW untuk data sampel | Nilai $r_{ij}$, $V_i$, dan peringkat identik dengan perhitungan manual Excel |
| **BB-08** | Export Laporan | Admin klik tombol Cetak PDF | File PDF terunduh berisi tabel peringkat resmi periode aktif |

### 7.2 Uji *Usability*
Menggunakan kuesioner **System Usability Scale (SUS)** (10 pernyataan standar skala 1–5) yang dibagikan kepada pengurus dan perwakilan anggota UKM Futsal setelah mencoba sistem secara langsung.

---

## 8. Roadmap Pengembangan (*Waterfall*)

1. **Tahap 1 — Setup & Database:** Inisialisasi project, konfigurasi database, migrasi 9 tabel, dan data awal (*seeder* kriteria C1–C5 + akun admin/anggota dummy).
2. **Tahap 2 — Autentikasi & Master Data:** Implementasi Login/Logout, middleware role, CRUD Periode, CRUD Anggota, dan CRUD Kriteria & Bobot (validasi 100%).
3. **Tahap 3 — Modul Absensi QR Code:** CRUD Sesi Latihan, generator QR Code dinamis (Admin), halaman kamera Scanner QR (Anggota), validasi anti-duplikasi & rekap manual.
4. **Tahap 4 — Engine SAW & Laporan:** Sinkronisasi kehadiran ke C1, form input nilai C2–C5, algoritma SAW (Matriks $X$, $R$, $V_i$, Ranking), portal transparansi anggota, dan Export PDF.
5. **Tahap 5 — Pengujian:** Eksekusi *Black Box Testing* seluruh skenario BB-01 s/d BB-08, verifikasi kecocokan hitung manual Excel vs sistem, dan persiapan uji *Usability* (SUS).
