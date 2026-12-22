<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Criteria;
use App\Models\Member;
use App\Models\Period;
use App\Models\SawResult;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\DB;

class SawService
{
    /**
     * Sinkronisasi data kehadiran QR (semua sesi latihan + kegiatan pada periode)
     * ke kriteria Kedisiplinan (is_auto_attendance = true) untuk kategori Pemain (P5) & Kiper (K4).
     * Mengikuti alur Gambar 3.2 & Tabel 3.3:
     * 81-100% => 5, 61-80% => 4, 41-60% => 3, 21-40% => 2, 0-20% => 1.
     */
    public function syncAttendanceToCriteria(Period $period): array
    {
        $sessions = TrainingSession::where('period_id', $period->id)->get(['id', 'tanggal']);
        $totalAllSessions = $sessions->count();

        if ($totalAllSessions === 0) {
            return ['ok' => false, 'message' => 'Belum ada sesi absensi (latihan/kegiatan) pada periode ini.'];
        }

        $autoCriteria = Criteria::where('is_auto_attendance', true)->get()->keyBy('kategori');
        if ($autoCriteria->isEmpty()) {
            return ['ok' => false, 'message' => 'Tidak ada kriteria Kedisiplinan otomatis yang ditemukan.'];
        }

        $members = Member::where('status', 'aktif')->get();
        $syncedCount = 0;
        $skippedNewCount = 0;

        DB::transaction(function () use ($period, $autoCriteria, $sessions, $members, &$syncedCount, &$skippedNewCount) {
            foreach ($members as $member) {
                $criteria = $autoCriteria->get($member->kategori());
                if (! $criteria) {
                    continue;
                }

                // Hanya hitung sesi sejak tanggal anggota bergabung (atau yang memang pernah dia hadiri)
                $memberAttIds = Attendance::whereIn('session_id', $sessions->pluck('id'))
                    ->where('member_id', $member->id)
                    ->get(['session_id', 'status'])
                    ->keyBy('session_id');

                $eligibleTotal = 0;
                $hadirCount = 0;

                foreach ($sessions as $s) {
                    $att = $memberAttIds->get($s->id);
                    if (! $member->hasJoinedOn($s->tanggal->format('Y-m-d')) && ! $att) {
                        continue;
                    }
                    $eligibleTotal++;
                    if ($att && $att->status === 'hadir') {
                        $hadirCount++;
                    }
                }

                // Anggota baru yang belum melewati sesi satupun sejak bergabung tidak langsung dihukum nilai 1
                if ($eligibleTotal === 0) {
                    $skippedNewCount++;
                    continue;
                }

                $percent = ($hadirCount / $eligibleTotal) * 100;
                $score = $this->percentageToScale($percent);

                Assessment::updateOrCreate(
                    [
                        'period_id' => $period->id,
                        'member_id' => $member->id,
                        'criteria_id' => $criteria->id,
                    ],
                    [
                        'nilai' => $score,
                    ]
                );
                $syncedCount++;
            }
        });

        $msg = "Nilai Kedisiplinan berhasil disinkronkan untuk {$syncedCount} anggota.";
        if ($skippedNewCount > 0) {
            $msg .= " ({$skippedNewCount} anggota baru dilewati karena belum ada sesi sejak tanggal bergabung.)";
        }

        return [
            'ok' => true,
            'message' => $msg,
        ];
    }

    public function percentageToScale(float $percent): int
    {
        if ($percent > 80) {
            return 5;
        }
        if ($percent > 60) {
            return 4;
        }
        if ($percent > 40) {
            return 3;
        }
        if ($percent > 20) {
            return 2;
        }

        return 1;
    }

    /**
     * Hitung matriks keputusan (X), normalisasi (R), nilai preferensi (Vi), dan peringkat SAW
     * khusus untuk satu kategori ('pemain' atau 'kiper').
     */
    public function computeByCategory(Period $period, string $kategori): array
    {
        $kategori = $kategori === 'kiper' ? 'kiper' : 'pemain';
        $criteria = Criteria::kategori($kategori)->orderBy('kode')->get();
        $members = Member::where('status', 'aktif')->kategori($kategori)->orderBy('nama')->get();

        $totalWeight = round($criteria->sum('bobot'), 4);
        $weightValid = abs($totalWeight - 1.0) <= 0.001;

        $assessmentsRaw = Assessment::where('period_id', $period->id)
            ->whereIn('member_id', $members->pluck('id'))
            ->whereIn('criteria_id', $criteria->pluck('id'))
            ->get();

        $matrixX = [];
        $hasAnyAssessment = $assessmentsRaw->isNotEmpty();

        foreach ($members as $member) {
            $row = [];
            foreach ($criteria as $c) {
                $found = $assessmentsRaw
                    ->where('member_id', $member->id)
                    ->where('criteria_id', $c->id)
                    ->first();
                $row[$c->id] = $found ? (float) $found->nilai : 0.0;
            }
            $matrixX[$member->id] = $row;
        }

        $colStats = [];
        foreach ($criteria as $c) {
            $values = [];
            foreach ($members as $member) {
                $values[] = $matrixX[$member->id][$c->id] ?? 0.0;
            }
            $nonZeroValues = array_values(array_filter($values, fn ($v) => $v > 0));
            $colStats[$c->id] = [
                'max' => count($values) ? max($values) : 0.0,
                'min' => count($nonZeroValues) ? min($nonZeroValues) : 0.0,
            ];
        }

        $disciplineCriteria = $criteria->firstWhere('is_auto_attendance', true) ?? $criteria->first();
        $matrixR = [];
        $results = [];

        foreach ($members as $member) {
            $normRow = [];
            $weightedParts = [];
            $totalVi = 0.0;

            foreach ($criteria as $c) {
                $xij = $matrixX[$member->id][$c->id] ?? 0.0;
                if ($c->jenis === 'cost') {
                    $min = $colStats[$c->id]['min'];
                    $rij = ($xij > 0 && $min > 0) ? ($min / $xij) : 0.0;
                } else {
                    $max = $colStats[$c->id]['max'];
                    $rij = $max > 0 ? ($xij / $max) : 0.0;
                }

                $part = $rij * (float) $c->bobot;
                $normRow[$c->id] = $rij;
                $weightedParts[$c->id] = $part;
                $totalVi += $part;
            }

            $matrixR[$member->id] = $normRow;
            $results[] = [
                'member' => $member,
                'kategori' => $kategori,
                'scores' => $matrixX[$member->id],
                'normalized' => $normRow,
                'weighted' => $weightedParts,
                'total_nilai' => round($totalVi, 4),
                'discipline_score' => $disciplineCriteria ? ($matrixX[$member->id][$disciplineCriteria->id] ?? 0.0) : 0.0,
            ];
        }

        // Urutkan peringkat tertinggi ke terendah (tie-breaker: Kedisiplinan tertinggi, lalu nama)
        usort($results, function ($a, $b) {
            if (abs($b['total_nilai'] - $a['total_nilai']) > 0.00001) {
                return $b['total_nilai'] <=> $a['total_nilai'];
            }
            if (abs($b['discipline_score'] - $a['discipline_score']) > 0.00001) {
                return $b['discipline_score'] <=> $a['discipline_score'];
            }

            return strcmp($a['member']->nama, $b['member']->nama);
        });

        foreach ($results as $idx => &$row) {
            $row['peringkat'] = $idx + 1;
        }
        unset($row);

        return [
            'period' => $period,
            'kategori' => $kategori,
            'criteria' => $criteria,
            'members' => $members,
            'total_weight' => $totalWeight,
            'weight_valid' => $weightValid,
            'has_assessments' => $hasAnyAssessment,
            'col_stats' => $colStats,
            'matrix_x' => $matrixX,
            'matrix_r' => $matrixR,
            'results' => $results,
        ];
    }

    /**
     * Hitung dan simpan snapshot peringkat Pemain DAN Kiper ke tabel saw_results.
     */
    public function calculateAndSave(Period $period): array
    {
        $pemain = $this->computeByCategory($period, 'pemain');
        $kiper = $this->computeByCategory($period, 'kiper');

        if (! $pemain['weight_valid']) {
            return [
                'ok' => false,
                'message' => 'Total bobot kriteria PEMAIN belum 100%. Perbaiki di menu Kriteria & Bobot.',
                'pemain' => $pemain,
                'kiper' => $kiper,
            ];
        }

        if (! $kiper['weight_valid']) {
            return [
                'ok' => false,
                'message' => 'Total bobot kriteria KIPER belum 100%. Perbaiki di menu Kriteria & Bobot.',
                'pemain' => $pemain,
                'kiper' => $kiper,
            ];
        }

        if ($pemain['members']->isEmpty() && $kiper['members']->isEmpty()) {
            return [
                'ok' => false,
                'message' => 'Belum ada anggota aktif untuk dinilai.',
                'pemain' => $pemain,
                'kiper' => $kiper,
            ];
        }

        $now = now();

        DB::transaction(function () use ($period, $pemain, $kiper, $now) {
            SawResult::where('period_id', $period->id)->delete();

            foreach ([$pemain, $kiper] as $group) {
                foreach ($group['results'] as $row) {
                    SawResult::create([
                        'period_id' => $period->id,
                        'member_id' => $row['member']->id,
                        'kategori' => $group['kategori'],
                        'total_nilai' => $row['total_nilai'],
                        'peringkat' => $row['peringkat'],
                        'calculated_at' => $now,
                    ]);
                }
            }
        });

        return [
            'ok' => true,
            'message' => "Perhitungan SAW Pemain & Kiper untuk periode \"{$period->nama_periode}\" selesai dan peringkat telah disimpan.",
            'pemain' => $pemain,
            'kiper' => $kiper,
        ];
    }
}
