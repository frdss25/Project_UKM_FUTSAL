<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Criteria;
use App\Models\Period;
use App\Models\SawResult;
use Illuminate\Support\Facades\Auth;

class RankingController extends Controller
{
    public function index()
    {
        $member = Auth::user()->member;
        $activePeriod = Period::where('is_active', true)->first();
        $criteria = Criteria::with('subCriteria')->orderBy('kode')->get();

        $myScores = collect();
        $myResult = null;
        $standings = collect();

        if ($activePeriod) {
            $standings = SawResult::with('member')
                ->where('period_id', $activePeriod->id)
                ->orderBy('peringkat')
                ->get();

            if ($member) {
                $myScores = Assessment::where('period_id', $activePeriod->id)
                    ->where('member_id', $member->id)
                    ->pluck('nilai', 'criteria_id');

                $myResult = $standings->firstWhere('member_id', $member->id);
            }
        }

        return view('member.ranking', compact(
            'member',
            'activePeriod',
            'criteria',
            'myScores',
            'myResult',
            'standings'
        ));
    }
}
