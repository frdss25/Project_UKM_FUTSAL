<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Criteria;
use App\Models\Member;
use App\Models\Period;
use App\Models\TrainingSession;
use App\Services\SawService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori') === 'kiper' ? 'kiper' : 'pemain';

        $periods = Period::orderByDesc('is_active')->orderByDesc('tanggal_mulai')->get();
        $selectedPeriod = $request->filled('period_id')
            ? $periods->firstWhere('id', (int) $request->period_id)
            : $periods->firstWhere('is_active', true) ?? $periods->first();

        $criteria = Criteria::with('subCriteria')->kategori($kategori)->orderBy('kode')->get();
        $members = Member::where('status', 'aktif')->kategori($kategori)->orderBy('nama')->get();

        $pemainCount = Member::where('status', 'aktif')->kategori('pemain')->count();
        $kiperCount = Member::where('status', 'aktif')->kategori('kiper')->count();

        $assessments = [];
        $attendanceStats = [];
        $totalSessions = 0;

        if ($selectedPeriod) {
            $raw = Assessment::where('period_id', $selectedPeriod->id)
                ->whereIn('member_id', $members->pluck('id'))
                ->whereIn('criteria_id', $criteria->pluck('id'))
                ->get();

            foreach ($raw as $a) {
                $assessments[$a->member_id][$a->criteria_id] = $a->nilai;
            }

            $sessionsList = TrainingSession::where('period_id', $selectedPeriod->id)->get(['id', 'tanggal']);
            $totalSessions = $sessionsList->count();
            $allAtt = Attendance::whereIn('session_id', $sessionsList->pluck('id'))
                ->whereIn('member_id', $members->pluck('id'))
                ->get(['session_id', 'member_id', 'status'])
                ->groupBy('member_id');

            foreach ($members as $m) {
                $memberAtt = ($allAtt->get($m->id) ?? collect())->keyBy('session_id');
                $eligible = 0;
                $hadir = 0;

                foreach ($sessionsList as $s) {
                    $att = $memberAtt->get($s->id);
                    if (! $m->hasJoinedOn($s->tanggal->format('Y-m-d')) && ! $att) {
                        continue;
                    }
                    $eligible++;
                    if ($att && $att->status === 'hadir') {
                        $hadir++;
                    }
                }

                $percent = $eligible > 0 ? round(($hadir / $eligible) * 100, 1) : 0;
                $attendanceStats[$m->id] = [
                    'hadir' => $hadir,
                    'total' => $eligible,
                    'percent' => $percent,
                ];
            }
        }

        return view('admin.assessments.index', compact(
            'kategori',
            'periods',
            'selectedPeriod',
            'criteria',
            'members',
            'pemainCount',
            'kiperCount',
            'assessments',
            'attendanceStats',
            'totalSessions'
        ));
    }

    public function syncAttendance(Request $request, SawService $saw)
    {
        $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'scores' => ['nullable', 'array'],
            'scores.*' => ['array'],
            'scores.*.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $period = Period::findOrFail($request->period_id);
        $kategori = $request->query('kategori', $request->input('kategori', 'pemain')) === 'kiper' ? 'kiper' : 'pemain';

        // Simpan dulu nilai selain Kedisiplinan QR agar input yang belum disimpan tidak hilang saat sinkronisasi
        $autoCriteriaIds = Criteria::where('is_auto_attendance', true)->pluck('id')->all();
        if ($request->filled('scores')) {
            DB::transaction(function () use ($request, $period, $autoCriteriaIds) {
                foreach ($request->input('scores', []) as $memberId => $criteriaScores) {
                    foreach ($criteriaScores as $criteriaId => $value) {
                        if ($value === null || $value === '' || in_array((int) $criteriaId, $autoCriteriaIds, true)) {
                            continue;
                        }
                        Assessment::updateOrCreate(
                            [
                                'period_id' => $period->id,
                                'member_id' => (int) $memberId,
                                'criteria_id' => (int) $criteriaId,
                            ],
                            [
                                'nilai' => (float) $value,
                            ]
                        );
                    }
                }
            });
        }

        $res = $saw->syncAttendanceToCriteria($period);
        $msg = $res['message'];
        if ($res['ok'] && $request->filled('scores')) {
            $msg .= ' Nilai aspek lain yang sudah Anda isi tetap tersimpan.';
        }

        return redirect()
            ->route('admin.assessments.index', ['period_id' => $period->id, 'kategori' => $kategori])
            ->with($res['ok'] ? 'success' : 'error', $msg);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'kategori' => ['required', 'in:pemain,kiper'],
            'scores' => ['required', 'array'],
            'scores.*' => ['array'],
            'scores.*.*' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $periodId = (int) $data['period_id'];
        $kategori = $data['kategori'];

        DB::transaction(function () use ($periodId, $data) {
            foreach ($data['scores'] as $memberId => $criteriaScores) {
                foreach ($criteriaScores as $criteriaId => $value) {
                    Assessment::updateOrCreate(
                        [
                            'period_id' => $periodId,
                            'member_id' => (int) $memberId,
                            'criteria_id' => (int) $criteriaId,
                        ],
                        [
                            'nilai' => (float) $value,
                        ]
                    );
                }
            }
        });

        return redirect()
            ->route('admin.assessments.index', ['period_id' => $periodId, 'kategori' => $kategori])
            ->with('success', 'Nilai penilaian kategori ' . strtoupper($kategori) . ' berhasil disimpan.');
    }
}
