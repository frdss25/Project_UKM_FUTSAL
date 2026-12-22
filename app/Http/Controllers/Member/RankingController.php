<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Criteria;
use App\Models\Period;
use App\Models\SawResult;
use App\Services\SawService;
use Illuminate\Support\Facades\Auth;

class RankingController extends Controller
{
    public function index(SawService $saw)
    {
        $member = Auth::user()->member;
        $kategori = $member ? $member->kategori() : 'pemain';
        $activePeriod = Period::where('is_active', true)->first();

        $criteria = Criteria::with('subCriteria')
            ->kategori($kategori)
            ->orderBy('kode')
            ->get();

        $myScores = collect();
        $myContributions = [];
        $myResult = null;

        if ($activePeriod && $member) {
            $myScores = Assessment::where('period_id', $activePeriod->id)
                ->where('member_id', $member->id)
                ->whereIn('criteria_id', $criteria->pluck('id'))
                ->pluck('nilai', 'criteria_id');

            $myResult = SawResult::where('period_id', $activePeriod->id)
                ->where('member_id', $member->id)
                ->first();

            if ($myResult) {
                $computed = $saw->computeByCategory($activePeriod, $kategori);
                foreach ($computed['results'] as $row) {
                    if ($row['member']->id === $member->id) {
                        $myContributions = $row['weighted'];
                        break;
                    }
                }
            }
        }

        return view('member.ranking', compact(
            'member',
            'kategori',
            'activePeriod',
            'criteria',
            'myScores',
            'myContributions',
            'myResult'
        ));
    }
}
