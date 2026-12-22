# Sistem Penilaian Partisipasi Anggota UKM Futsal (SAW)

Aplikasi web berbasis **Laravel** untuk membantu pengurus UKM Olahraga cabang Futsal (UIN Prof. K.H. Saifuddin Zuhri Purwokerto) dalam mengelola presensi latihan berbasis **QR Code** serta melakukan penilaian partisipasi anggota menggunakan metode **Simple Additive Weighting (SAW)**.

> Dokumentasi lengkap perancangan sistem tersedia di [`BOOK_INDUK.md`](BOOK_INDUK.md).

## Progres Pengembangan (*Waterfall*)
- [x] **Tahap 1 — Setup & Database:** Inisialisasi Laravel, konfigurasi Docker Compose, migrasi 9 tabel, dan seeder data awal.
- [x] **Tahap 2 — Autentikasi, Dashboard & Master Data:** Login multi-role (Admin & Anggota), CRUD Periode Penilaian, CRUD Anggota (otomatis membuat akun login), CRUD Kriteria & Bobot SAW (validasi total = 100%) beserta rubrik penilaian.
- [x] **Tahap 3 — Sesi Latihan & Scan QR Absensi:** Generator QR dinamis (Admin), scanner kamera QR (Anggota), validasi anti double-scan, fallback manual, dan riwayat kehadiran.
- [ ] **Tahap 4 — Engine SAW & Laporan PDF:** Sinkronisasi kehadiran ke C1, input nilai C2–C5, tampilan matriks keputusan, normalisasi, nilai preferensi ($V_i$), klasemen, transparansi anggota, dan export PDF.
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
| Anggota | `234110601001` | `anggota123` |

## Docker (Opsional)
Project ini juga dilengkapi `Dockerfile`, `docker-compose.yml` (PHP-FPM, Nginx, MySQL 8.0, phpMyAdmin), dan `docker/nginx/default.conf`.
