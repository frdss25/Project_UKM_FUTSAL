<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use App\Models\SubCriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CriteriaController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori') === 'kiper' ? 'kiper' : 'pemain';

        $criteria = Criteria::with('subCriteria')
            ->kategori($kategori)
            ->orderBy('kode')
            ->get();

        $totalPersen = round($criteria->sum('bobot') * 100, 2);
        $pemainWeight = round(Criteria::kategori('pemain')->sum('bobot') * 100, 2);
        $kiperWeight = round(Criteria::kategori('kiper')->sum('bobot') * 100, 2);

        return view('admin.criteria.index', compact(
            'kategori',
            'criteria',
            'totalPersen',
            'pemainWeight',
            'kiperWeight'
        ));
    }

    public function updateWeights(Request $request)
    {
        $validated = $request->validate([
            'kategori' => ['required', Rule::in(['pemain', 'kiper'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'exists:criteria,id'],
            'items.*.nama_kriteria' => ['required', 'string', 'max:120'],
            'items.*.jenis' => ['required', Rule::in(['benefit', 'cost'])],
            'items.*.bobot_persen' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $kategori = $validated['kategori'];
        $totalPersen = collect($validated['items'])->sum(fn ($row) => (float) $row['bobot_persen']);

        if (abs($totalPersen - 100.0) > 0.01) {
            return redirect()
                ->route('admin.criteria.index', ['kategori' => $kategori])
                ->withInput()
                ->with('error', "Total bobot kategori " . strtoupper($kategori) . " harus tepat 100% (saat ini: {$totalPersen}%). Perubahan tidak disimpan.");
        }

        DB::transaction(function () use ($validated, $kategori) {
            foreach ($validated['items'] as $row) {
                Criteria::where('id', $row['id'])
                    ->where('kategori', $kategori)
                    ->update([
                        'nama_kriteria' => $row['nama_kriteria'],
                        'jenis' => $row['jenis'],
                        'bobot' => round(((float) $row['bobot_persen']) / 100, 4),
                    ]);
            }
        });

        return redirect()
            ->route('admin.criteria.index', ['kategori' => $kategori])
            ->with('success', 'Kriteria & bobot kategori ' . strtoupper($kategori) . ' berhasil diperbarui (Total = 100%).');
    }

    public function updateSubCriteria(Request $request, Criteria $criterion)
    {
        $validated = $request->validate([
            'rubrik' => ['required', 'array'],
            'rubrik.*.id' => ['required', 'exists:sub_criteria,id'],
            'rubrik.*.label' => ['required', 'string', 'max:200'],
        ]);

        foreach ($validated['rubrik'] as $item) {
            SubCriteria::where('id', $item['id'])
                ->where('criteria_id', $criterion->id)
                ->update(['label' => $item['label']]);
        }

        return redirect()
            ->route('admin.criteria.index', ['kategori' => $criterion->kategori])
            ->with('success', "Rubrik penilaian {$criterion->kode} ({$criterion->nama_kriteria}) berhasil diperbarui.");
    }
}
