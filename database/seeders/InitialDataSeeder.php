<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Admin Pengurus UKM
        DB::table('users')->updateOrInsert(
            ['username' => 'admin'],
            [
                'name' => 'Pengurus UKM Futsal',
                'email' => 'admin@ukmfutsal.ac.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // 2. Periode Aktif
        if (DB::table('periods')->count() === 0) {
            DB::table('periods')->insert([
                'nama_periode' => 'Semester Ganjil 2026/2027',
                'tanggal_mulai' => '2026-09-01',
                'tanggal_selesai' => '2027-01-31',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Bersihkan kode kriteria lama (C1..C5) jika ada agar sesuai Tabel 3.1 & 3.2 pasca-sempro
        DB::table('criteria')->whereIn('kode', ['C1', 'C2', 'C3', 'C4', 'C5'])->delete();

        // 3. Kriteria SAW Pasca-Sempro (Tabel 3.1 Pemain & Tabel 3.2 Kiper, Tabel 3.3 Skala 1-5)
        $criteriaList = [
            // PEMAIN (Total = 100%)
            [
                'kode' => 'P1',
                'kategori' => 'pemain',
                'nama_kriteria' => 'Stamina',
                'bobot' => 0.2000,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Cepat kelelahan di awal sesi latihan'],
                    ['nilai' => 2, 'label' => 'Kurang — Performa turun drastis di pertengahan sesi'],
                    ['nilai' => 3, 'label' => 'Cukup — Mampu menjaga stamina setengah durasi game'],
                    ['nilai' => 4, 'label' => 'Baik — Stabil bermain hampir penuh satu game'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Prima dan konsisten sepanjang latihan/game'],
                ],
            ],
            [
                'kode' => 'P2',
                'kategori' => 'pemain',
                'nama_kriteria' => 'Kecepatan',
                'bobot' => 0.2000,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Pergerakan dan transisi sangat lambat'],
                    ['nilai' => 2, 'label' => 'Kurang — Sering kalah langkah saat sprint pendek'],
                    ['nilai' => 3, 'label' => 'Cukup — Kecepatan lari dan transisi rata-rata tim'],
                    ['nilai' => 4, 'label' => 'Baik — Cepat dalam pressing maupun serangan balik'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Eksplosif dan unggul pada sprint 20 m'],
                ],
            ],
            [
                'kode' => 'P3',
                'kategori' => 'pemain',
                'nama_kriteria' => 'Kekuatan',
                'bobot' => 0.2000,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Mudah jatuh saat duel dan power lemah'],
                    ['nilai' => 2, 'label' => 'Kurang — Keseimbangan fisik dan tendangan masih lemah'],
                    ['nilai' => 3, 'label' => 'Cukup — Mampu mengimbangi duel fisik standar'],
                    ['nilai' => 4, 'label' => 'Baik — Kuat menahan bola dan tendangan terarah bertenaga'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Dominan duel fisik dan power tendangan tinggi'],
                ],
            ],
            [
                'kode' => 'P4',
                'kategori' => 'pemain',
                'nama_kriteria' => 'Kerja Sama Tim',
                'bobot' => 0.1500,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Bermain egois dan minim komunikasi'],
                    ['nilai' => 2, 'label' => 'Kurang — Jarang membantu rotasi atau umpan terputus'],
                    ['nilai' => 3, 'label' => 'Cukup — Berkomunikasi dan mengikuti skema dasar tim'],
                    ['nilai' => 4, 'label' => 'Baik — Aktif rotasi, komunikasi jelas, umpan efektif'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Penggerak tim, kolektif, dan disiplin taktik'],
                ],
            ],
            [
                'kode' => 'P5',
                'kategori' => 'pemain',
                'nama_kriteria' => 'Kedisiplinan',
                'bobot' => 0.2500,
                'jenis' => 'benefit',
                'is_auto_attendance' => true,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Kehadiran 0% - 20%'],
                    ['nilai' => 2, 'label' => 'Kurang — Kehadiran 21% - 40%'],
                    ['nilai' => 3, 'label' => 'Cukup — Kehadiran 41% - 60%'],
                    ['nilai' => 4, 'label' => 'Baik — Kehadiran 61% - 80%'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Kehadiran 81% - 100%'],
                ],
            ],

            // KIPER (Total = 100%)
            [
                'kode' => 'K1',
                'kategori' => 'kiper',
                'nama_kriteria' => 'Kejelian',
                'bobot' => 0.2000,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Sering salah membaca arah bola/lawan'],
                    ['nilai' => 2, 'label' => 'Kurang — Kurang tepat mengambil keputusan keluar/bertahan'],
                    ['nilai' => 3, 'label' => 'Cukup — Mampu membaca situasi ancaman standar'],
                    ['nilai' => 4, 'label' => 'Baik — Tepat antisipasi umpan terobosan dan 1 vs 1'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Sangat jeli membaca arah serangan sejak awal'],
                ],
            ],
            [
                'kode' => 'K2',
                'kategori' => 'kiper',
                'nama_kriteria' => 'Refleks',
                'bobot' => 0.2000,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Reaksi lambat pada tembakan jarak dekat'],
                    ['nilai' => 2, 'label' => 'Kurang — Sering gagal menepis bola reaksi cepat'],
                    ['nilai' => 3, 'label' => 'Cukup — Mampu menyelamatkan tembakan reaksi sedang'],
                    ['nilai' => 4, 'label' => 'Baik — Cepat merespons tembakan keras jarak dekat'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Refleks sangat tajam dan penyelamatan krusial'],
                ],
            ],
            [
                'kode' => 'K3',
                'kategori' => 'kiper',
                'nama_kriteria' => 'Keterampilan',
                'bobot' => 0.2000,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Teknik tangkapan dan distribusi sering gagal'],
                    ['nilai' => 2, 'label' => 'Kurang — Lemparan/passing belum akurat dan rawan lepas'],
                    ['nilai' => 3, 'label' => 'Cukup — Menguasai teknik dasar menangkap dan memblok'],
                    ['nilai' => 4, 'label' => 'Baik — Tangkapan aman dan distribusi bola akurat'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Teknik kiper matang dan lemparan sangat akurat'],
                ],
            ],
            [
                'kode' => 'K4',
                'kategori' => 'kiper',
                'nama_kriteria' => 'Kedisiplinan',
                'bobot' => 0.2500,
                'jenis' => 'benefit',
                'is_auto_attendance' => true,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Kehadiran 0% - 20%'],
                    ['nilai' => 2, 'label' => 'Kurang — Kehadiran 21% - 40%'],
                    ['nilai' => 3, 'label' => 'Cukup — Kehadiran 41% - 60%'],
                    ['nilai' => 4, 'label' => 'Baik — Kehadiran 61% - 80%'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Kehadiran 81% - 100%'],
                ],
            ],
            [
                'kode' => 'K5',
                'kategori' => 'kiper',
                'nama_kriteria' => 'Konsentrasi',
                'bobot' => 0.1500,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat Kurang — Mudah lengah dan sering melakukan blunder'],
                    ['nilai' => 2, 'label' => 'Kurang — Fokus sering turun di momen krusial'],
                    ['nilai' => 3, 'label' => 'Cukup — Fokus terjaga sebagian besar durasi game'],
                    ['nilai' => 4, 'label' => 'Baik — Tenang, konsisten, dan minim kesalahan posisi'],
                    ['nilai' => 5, 'label' => 'Sangat Baik — Fokus penuh dan mampu mengomando lini belakang'],
                ],
            ],
        ];

        foreach ($criteriaList as $item) {
            DB::table('criteria')->updateOrInsert(
                ['kode' => $item['kode']],
                [
                    'kategori' => $item['kategori'],
                    'nama_kriteria' => $item['nama_kriteria'],
                    'bobot' => $item['bobot'],
                    'jenis' => $item['jenis'],
                    'is_auto_attendance' => $item['is_auto_attendance'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $criteriaId = DB::table('criteria')->where('kode', $item['kode'])->value('id');

            foreach ($item['rubrik'] as $sub) {
                DB::table('sub_criteria')->updateOrInsert(
                    ['criteria_id' => $criteriaId, 'nilai' => $sub['nilai']],
                    [
                        'label' => $sub['label'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }

        // 4. Contoh Anggota UKM Futsal (3 Pemain + 2 Kiper untuk uji coba 2 kategori)
        $sampleMembers = [
            ['nim' => '234110601001', 'nama' => 'Andi Pratama', 'angkatan' => '2023', 'posisi' => 'Pivot', 'no_hp' => '081234567001'],
            ['nim' => '234110601002', 'nama' => 'Budi Santoso', 'angkatan' => '2023', 'posisi' => 'Flank', 'no_hp' => '081234567002'],
            ['nim' => '234110601003', 'nama' => 'Citra Wijaya', 'angkatan' => '2024', 'posisi' => 'Anchor', 'no_hp' => '081234567003'],
            ['nim' => '234110601004', 'nama' => 'Dimas Kurniawan', 'angkatan' => '2023', 'posisi' => 'Kiper', 'no_hp' => '081234567004'],
            ['nim' => '234110601005', 'nama' => 'Eko Saputra', 'angkatan' => '2024', 'posisi' => 'Kiper', 'no_hp' => '081234567005'],
        ];

        foreach ($sampleMembers as $m) {
            DB::table('users')->updateOrInsert(
                ['username' => $m['nim']],
                [
                    'name' => $m['nama'],
                    'email' => $m['nim'] . '@student.uinsaizu.ac.id',
                    'password' => Hash::make('anggota123'),
                    'role' => 'anggota',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $userId = DB::table('users')->where('username', $m['nim'])->value('id');

            DB::table('members')->updateOrInsert(
                ['nim' => $m['nim']],
                [
                    'user_id' => $userId,
                    'nama' => $m['nama'],
                    'angkatan' => $m['angkatan'],
                    'posisi' => $m['posisi'],
                    'no_hp' => $m['no_hp'],
                    'status' => 'aktif',
                    'tanggal_gabung' => '2026-09-01',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
