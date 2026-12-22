<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use App\Models\Member;
use App\Models\Period;
use App\Models\SawResult;
use App\Models\TrainingSession;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $activePeriod = Period::where('is_active', true)->first();
        $totalMembers = Member::where('status', 'aktif')->count();
        $pemainCount = Member::where('status', 'aktif')->kategori('pemain')->count();
        $kiperCount = Member::where('status', 'aktif')->kategori('kiper')->count();
        $totalCriteria = Criteria::count();
        $totalSessions = $activePeriod
            ? TrainingSession::where('period_id', $activePeriod->id)->count()
            : 0;

        $topPemain = $activePeriod
            ? SawResult::with('member')
                ->where('period_id', $activePeriod->id)
                ->where('kategori', 'pemain')
                ->orderBy('peringkat')
                ->limit(5)
                ->get()
            : collect();

        $topKiper = $activePeriod
            ? SawResult::with('member')
                ->where('period_id', $activePeriod->id)
                ->where('kategori', 'kiper')
                ->orderBy('peringkat')
                ->limit(5)
                ->get()
            : collect();

        $pemainWeight = round(Criteria::kategori('pemain')->sum('bobot') * 100, 2);
        $kiperWeight = round(Criteria::kategori('kiper')->sum('bobot') * 100, 2);

        return view('admin.dashboard', compact(
            'activePeriod',
            'totalMembers',
            'pemainCount',
            'kiperCount',
            'totalCriteria',
            'totalSessions',
            'topPemain',
            'topKiper',
            'pemainWeight',
            'kiperWeight'
        ));
    }

    public function member()
    {
        $user = Auth::user();
        $member = $user->member;
        $activePeriod = Period::where('is_active', true)->first();

        $periodSessions = $activePeriod
            ? TrainingSession::where('period_id', $activePeriod->id)->get(['id', 'tanggal'])
            : collect();

        $myAttendanceIds = ($member && $activePeriod)
            ? $member->attendances()
                ->whereIn('session_id', $periodSessions->pluck('id'))
                ->get(['session_id', 'status'])
                ->keyBy('session_id')
            : collect();

        $totalSessions = 0;
        $attendedCount = 0;
        foreach ($periodSessions as $s) {
            $att = $myAttendanceIds->get($s->id);
            $joined = $member ? $member->hasJoinedOn($s->tanggal->format('Y-m-d')) : true;
            if (! $joined && ! $att) {
                continue;
            }
            $totalSessions++;
            if ($att && $att->status === 'hadir') {
                $attendedCount++;
            }
        }

        $attendanceRate = $totalSessions > 0
            ? round(($attendedCount / $totalSessions) * 100, 1)
            : 0;

        $myResult = ($member && $activePeriod)
            ? SawResult::where('period_id', $activePeriod->id)
                ->where('member_id', $member->id)
                ->first()
            : null;

        return view('member.dashboard', compact(
            'member',
            'activePeriod',
            'totalSessions',
            'attendedCount',
            'attendanceRate',
            'myResult'
        ));
    }
}
