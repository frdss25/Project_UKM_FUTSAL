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
        DB::table('periods')->updateOrInsert(
            ['nama_periode' => 'Semester Ganjil 2026/2027'],
            [
                'tanggal_mulai' => '2026-09-01',
                'tanggal_selesai' => '2027-01-31',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // 3. Kriteria SAW (Bobot sementara, dapat diubah dari dashboard Admin)
        $criteriaList = [
            [
                'kode' => 'C1',
                'nama_kriteria' => 'Kehadiran Latihan',
                'bobot' => 0.3000,
                'jenis' => 'benefit',
                'is_auto_attendance' => true,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Kehadiran 0% - 20%'],
                    ['nilai' => 2, 'label' => 'Kehadiran 21% - 40%'],
                    ['nilai' => 3, 'label' => 'Kehadiran 41% - 60%'],
                    ['nilai' => 4, 'label' => 'Kehadiran 61% - 80%'],
                    ['nilai' => 5, 'label' => 'Kehadiran 81% - 100%'],
                ],
            ],
            [
                'kode' => 'C2',
                'nama_kriteria' => 'Partisipasi Kegiatan UKM',
                'bobot' => 0.2000,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Tidak pernah mengikuti kegiatan UKM'],
                    ['nilai' => 2, 'label' => 'Mengikuti 1 kegiatan UKM'],
                    ['nilai' => 3, 'label' => 'Mengikuti 2 kegiatan UKM'],
                    ['nilai' => 4, 'label' => 'Mengikuti 3 kegiatan UKM'],
                    ['nilai' => 5, 'label' => 'Selalu aktif (>3 kegiatan UKM)'],
                ],
            ],
            [
                'kode' => 'C3',
                'nama_kriteria' => 'Kontribusi Kepanitiaan',
                'bobot' => 0.2000,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Tidak pernah terlibat kepanitiaan'],
                    ['nilai' => 2, 'label' => 'Membantu secara non-struktural'],
                    ['nilai' => 3, 'label' => 'Anggota panitia (1 kali)'],
                    ['nilai' => 4, 'label' => 'Anggota panitia (>1 kali)'],
                    ['nilai' => 5, 'label' => 'Koordinator / Panitia Inti'],
                ],
            ],
            [
                'kode' => 'C4',
                'nama_kriteria' => 'Kedisiplinan Anggota',
                'bobot' => 0.1500,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Sangat sering terlambat atau melanggar aturan'],
                    ['nilai' => 2, 'label' => 'Sering terlambat'],
                    ['nilai' => 3, 'label' => 'Cukup disiplin'],
                    ['nilai' => 4, 'label' => 'Disiplin dan mematuhi aturan'],
                    ['nilai' => 5, 'label' => 'Sangat disiplin dan selalu tepat waktu'],
                ],
            ],
            [
                'kode' => 'C5',
                'nama_kriteria' => 'Kontribusi Prestasi Tim',
                'bobot' => 0.1500,
                'jenis' => 'benefit',
                'is_auto_attendance' => false,
                'rubrik' => [
                    ['nilai' => 1, 'label' => 'Belum berkontribusi pada tim atau sparring'],
                    ['nilai' => 2, 'label' => 'Aktif latihan dan sparring internal'],
                    ['nilai' => 3, 'label' => 'Masuk skuad turnamen UKM'],
                    ['nilai' => 4, 'label' => 'Membawa tim mencapai semifinal / peringkat'],
                    ['nilai' => 5, 'label' => 'Membawa tim meraih juara / prestasi terbaik'],
                ],
            ],
        ];

        foreach ($criteriaList as $item) {
            DB::table('criteria')->updateOrInsert(
                ['kode' => $item['kode']],
                [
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

        // 4. Contoh Anggota UKM Futsal (untuk testing awal)
        $sampleMembers = [
            ['nim' => '234110601001', 'nama' => 'Andi Pratama', 'angkatan' => '2023', 'posisi' => 'Pivot', 'no_hp' => '081234567001'],
            ['nim' => '234110601002', 'nama' => 'Budi Santoso', 'angkatan' => '2023', 'posisi' => 'Flank', 'no_hp' => '081234567002'],
            ['nim' => '234110601003', 'nama' => 'Citra Wijaya', 'angkatan' => '2024', 'posisi' => 'Anchor', 'no_hp' => '081234567003'],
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
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
