<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Period;
use App\Models\SawResult;
use App\Services\SawService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SawController extends Controller
{
    public function index(Request $request, SawService $saw)
    {
        $periods = Period::orderByDesc('is_active')->orderByDesc('tanggal_mulai')->get();
        $selectedPeriod = $request->filled('period_id')
            ? $periods->firstWhere('id', (int) $request->period_id)
            : $periods->firstWhere('is_active', true) ?? $periods->first();

        $computed = $selectedPeriod ? $saw->compute($selectedPeriod) : null;
        $lastSaved = $selectedPeriod
            ? SawResult::where('period_id', $selectedPeriod->id)->max('calculated_at')
            : null;

        return view('admin.saw.index', compact('periods', 'selectedPeriod', 'computed', 'lastSaved'));
    }

    public function calculate(Request $request, SawService $saw)
    {
        $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
        ]);

        $period = Period::findOrFail($request->period_id);
        $res = $saw->calculateAndSave($period);

        return redirect()
            ->route('admin.saw.index', ['period_id' => $period->id])
            ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function exportPdf(Request $request, SawService $saw)
    {
        $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
        ]);

        $period = Period::findOrFail($request->period_id);
        $computed = $saw->compute($period);

        $slug = preg_replace('/[^A-Za-z0-9\-_]+/', '-', strtolower($period->nama_periode));
        $filename = "laporan-penilaian-ukm-futsal-{$slug}.pdf";

        $pdf = Pdf::loadView('admin.saw.pdf', [
            'period' => $period,
            'computed' => $computed,
            'printedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download($filename);
    }
}
