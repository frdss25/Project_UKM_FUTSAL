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
     * Sinkronisasi data kehadiran QR (sesi jenis 'latihan') ke kriteria auto-attendance (C1).
     * Skala konversi sesuai BOOK_INDUK.md:
     * 81-100% => 5, 61-80% => 4, 41-60% => 3, 21-40% => 2, 0-20% => 1.
     */
    public function syncAttendanceToCriteria(Period $period): array
    {
        $criteria = Criteria::where('is_auto_attendance', true)->first();
        if (! $criteria) {
            return ['ok' => false, 'message' => 'Tidak ada kriteria yang ditandai otomatis dari kehadiran QR.'];
        }

        $sessionIds = TrainingSession::where('period_id', $period->id)
            ->where('jenis', 'latihan')
            ->pluck('id');

        $totalSessions = $sessionIds->count();
        if ($totalSessions === 0) {
            return ['ok' => false, 'message' => 'Belum ada sesi latihan pada periode ini untuk disinkronkan.'];
        }

        $members = Member::where('status', 'aktif')->get();

        DB::transaction(function () use ($period, $criteria, $sessionIds, $totalSessions, $members) {
            foreach ($members as $member) {
                $hadirCount = Attendance::whereIn('session_id', $sessionIds)
                    ->where('member_id', $member->id)
                    ->where('status', 'hadir')
                    ->count();

                $percent = ($hadirCount / $totalSessions) * 100;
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
            }
        });

        return [
            'ok' => true,
            'message' => "Nilai {$criteria->kode} ({$criteria->nama_kriteria}) berhasil disinkronkan untuk {$members->count()} anggota dari {$totalSessions} sesi latihan.",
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
     * Hitung matriks keputusan (X), normalisasi (R), nilai preferensi (Vi), dan peringkat SAW.
     */
    public function compute(Period $period): array
    {
        $criteria = Criteria::orderBy('kode')->get();
        $members = Member::where('status', 'aktif')->orderBy('nama')->get();

        $totalWeight = round($criteria->sum('bobot'), 4);
        $weightValid = abs($totalWeight - 1.0) <= 0.001;

        $assessmentsRaw = Assessment::where('period_id', $period->id)->get();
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

        // Hitung nilai Max & Min tiap kolom kriteria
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

        // Normalisasi Matriks (R) dan Nilai Preferensi (Vi)
        $c1 = $criteria->firstWhere('is_auto_attendance', true) ?? $criteria->first();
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
                'scores' => $matrixX[$member->id],
                'normalized' => $normRow,
                'weighted' => $weightedParts,
                'total_nilai' => round($totalVi, 4),
                'c1_score' => $c1 ? ($matrixX[$member->id][$c1->id] ?? 0.0) : 0.0,
            ];
        }

        // Urutkan peringkat tertinggi ke terendah (tie-breaker: C1 tertinggi, lalu nama)
        usort($results, function ($a, $b) {
            if (abs($b['total_nilai'] - $a['total_nilai']) > 0.00001) {
                return $b['total_nilai'] <=> $a['total_nilai'];
            }
            if (abs($b['c1_score'] - $a['c1_score']) > 0.00001) {
                return $b['c1_score'] <=> $a['c1_score'];
            }

            return strcmp($a['member']->nama, $b['member']->nama);
        });

        foreach ($results as $idx => &$row) {
            $row['peringkat'] = $idx + 1;
        }
        unset($row);

        return [
            'period' => $period,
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
     * Hitung dan simpan snapshot peringkat ke tabel saw_results.
     */
    public function calculateAndSave(Period $period): array
    {
        $computed = $this->compute($period);

        if (! $computed['weight_valid']) {
            return [
                'ok' => false,
                'message' => 'Total bobot kriteria belum 100%. Perbaiki di menu Kriteria & Bobot sebelum menghitung SAW.',
                'data' => $computed,
            ];
        }

        if ($computed['members']->isEmpty()) {
            return [
                'ok' => false,
                'message' => 'Belum ada anggota aktif untuk dinilai.',
                'data' => $computed,
            ];
        }

        $now = now();

        DB::transaction(function () use ($period, $computed, $now) {
            SawResult::where('period_id', $period->id)->delete();

            foreach ($computed['results'] as $row) {
                SawResult::create([
                    'period_id' => $period->id,
                    'member_id' => $row['member']->id,
                    'total_nilai' => $row['total_nilai'],
                    'peringkat' => $row['peringkat'],
                    'calculated_at' => $now,
                ]);
            }
        });

        return [
            'ok' => true,
            'message' => "Perhitungan SAW untuk periode \"{$period->nama_periode}\" selesai dan peringkat telah disimpan.",
            'data' => $computed,
        ];
    }
}
