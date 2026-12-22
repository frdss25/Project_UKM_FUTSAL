# Sistem Penilaian Partisipasi Anggota UKM Futsal (SAW)

Aplikasi web berbasis **Laravel** untuk membantu pengurus UKM Olahraga cabang Futsal (UIN Prof. K.H. Saifuddin Zuhri Purwokerto) dalam mengelola presensi latihan berbasis **QR Code** serta melakukan penilaian partisipasi anggota menggunakan metode **Simple Additive Weighting (SAW)**.

> Dokumentasi lengkap perancangan sistem tersedia di [`BOOK_INDUK.md`](BOOK_INDUK.md).

## Progres Pengembangan (*Waterfall*)
- [x] **Tahap 1 — Setup & Database:** Inisialisasi Laravel, konfigurasi Docker Compose, migrasi 9 tabel, dan seeder data awal.
- [x] **Tahap 2 — Autentikasi, Dashboard & Master Data:** Login multi-role (Admin & Anggota), **Import Excel (`.xlsx`) / CSV + unduh template Excel**, password awal otomatis = NIM dengan **notifikasi & halaman ganti password**, CRUD Periode Penilaian, CRUD Anggota (dengan **`tanggal_gabung`** agar absensi anggota baru adil), CRUD Kriteria & Bobot SAW (validasi total = 100%) beserta rubrik penilaian.
- [x] **Tahap 3 — Sesi Latihan & Scan QR Absensi:** Generator QR dinamis (Admin), scanner kamera QR (Anggota), validasi anti double-scan, fallback manual, hitung peserta sesuai `tanggal_gabung`, dan riwayat kehadiran (`Belum Gabung` untuk sesi sebelum bergabung).
- [x] **Tahap 4 — Engine SAW (Pemain & Kiper) & Laporan PDF:** Sinkronisasi kehadiran QR ke **Kedisiplinan (P5 & K4 — 25%)** (tanpa me-reset nilai aspek lain yang belum disimpan), input nilai ramah pelatih terpisah per posisi sesuai **Tabel 3.1 (Pemain)** dan **Tabel 3.2 (Kiper)** skala 1–5 (Tabel 3.3), skor `0–100` + predikat, detail perhitungan SAW $X$, $R$, $V_i$ (tab lipat audit), privasi peringkat hanya di Admin, dan export PDF 2 kategori.
- [ ] **Tahap 5 — Pengujian:** *Black Box Testing* (BB-01 s/d BB-08), validasi Excel manual vs sistem, dan uji *Usability* (SUS).

## Cara Menjalankan (Lokal)
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

## Akun Uji Coba (Seeder)
| Role | Username / NIM | Password |
| :--- | :--- | :--- |
| Admin (Pengurus) | `admin` | `admin123` |
| Anggota (Pemain) | `234110601001` | `anggota123` |
| Anggota (Kiper) | `234110601004` | `anggota123` |

## Docker (Opsional)
Project ini juga dilengkapi `Dockerfile`, `docker-compose.yml` (PHP-FPM, Nginx, MySQL 8.0, phpMyAdmin), dan `docker/nginx/default.conf`.
