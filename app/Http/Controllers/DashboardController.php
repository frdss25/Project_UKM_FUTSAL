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
        $totalCriteria = Criteria::count();
        $totalSessions = $activePeriod
            ? TrainingSession::where('period_id', $activePeriod->id)->count()
            : 0;

        $topResults = $activePeriod
            ? SawResult::with('member')
                ->where('period_id', $activePeriod->id)
                ->orderBy('peringkat')
                ->limit(5)
                ->get()
            : collect();

        $totalWeight = Criteria::sum('bobot');

        return view('admin.dashboard', compact(
            'activePeriod',
            'totalMembers',
            'totalCriteria',
            'totalSessions',
            'topResults',
            'totalWeight'
        ));
    }

    public function member()
    {
        $user = Auth::user();
        $member = $user->member;
        $activePeriod = Period::where('is_active', true)->first();

        $totalSessions = $activePeriod
            ? TrainingSession::where('period_id', $activePeriod->id)->count()
            : 0;

        $attendedCount = ($member && $activePeriod)
            ? $member->attendances()
                ->where('status', 'hadir')
                ->whereHas('session', fn ($q) => $q->where('period_id', $activePeriod->id))
                ->count()
            : 0;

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
