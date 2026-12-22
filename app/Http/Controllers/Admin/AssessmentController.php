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
        $periods = Period::orderByDesc('is_active')->orderByDesc('tanggal_mulai')->get();
        $selectedPeriod = $request->filled('period_id')
            ? $periods->firstWhere('id', (int) $request->period_id)
            : $periods->firstWhere('is_active', true) ?? $periods->first();

        $criteria = Criteria::with('subCriteria')->orderBy('kode')->get();
        $members = Member::where('status', 'aktif')->orderBy('nama')->get();

        $assessments = [];
        $attendanceStats = [];
        $totalLatihan = 0;

        if ($selectedPeriod) {
            $raw = Assessment::where('period_id', $selectedPeriod->id)->get();
            foreach ($raw as $a) {
                $assessments[$a->member_id][$a->criteria_id] = $a->nilai;
            }

            $latihanIds = TrainingSession::where('period_id', $selectedPeriod->id)
                ->where('jenis', 'latihan')
                ->pluck('id');
            $totalLatihan = $latihanIds->count();

            foreach ($members as $m) {
                $hadir = $totalLatihan > 0
                    ? Attendance::whereIn('session_id', $latihanIds)
                        ->where('member_id', $m->id)
                        ->where('status', 'hadir')
                        ->count()
                    : 0;
                $percent = $totalLatihan > 0 ? round(($hadir / $totalLatihan) * 100, 1) : 0;
                $attendanceStats[$m->id] = [
                    'hadir' => $hadir,
                    'total' => $totalLatihan,
                    'percent' => $percent,
                ];
            }
        }

        return view('admin.assessments.index', compact(
            'periods',
            'selectedPeriod',
            'criteria',
            'members',
            'assessments',
            'attendanceStats',
            'totalLatihan'
        ));
    }

    public function syncAttendance(Request $request, SawService $saw)
    {
        $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
        ]);

        $period = Period::findOrFail($request->period_id);
        $res = $saw->syncAttendanceToCriteria($period);

        return redirect()
            ->route('admin.assessments.index', ['period_id' => $period->id])
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'scores' => ['required', 'array'],
            'scores.*' => ['array'],
            'scores.*.*' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $periodId = (int) $data['period_id'];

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
            ->route('admin.assessments.index', ['period_id' => $periodId])
            ->with('success', 'Data penilaian anggota berhasil disimpan.');
    }
}
