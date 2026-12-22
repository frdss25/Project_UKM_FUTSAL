<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Period;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
    public function index()
    {
        $periods = Period::orderByDesc('is_active')->orderByDesc('tanggal_mulai')->get();

        return view('admin.periods.index', compact('periods'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_periode' => ['required', 'string', 'max:100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $data['is_active'] = Period::count() === 0;
        Period::create($data);

        return back()->with('success', 'Periode berhasil ditambahkan.');
    }

    public function update(Request $request, Period $period)
    {
        $data = $request->validate([
            'nama_periode' => ['required', 'string', 'max:100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $period->update($data);

        return back()->with('success', 'Periode berhasil diperbarui.');
    }

    public function activate(Period $period)
    {
        Period::query()->update(['is_active' => false]);
        $period->update(['is_active' => true]);

        return back()->with('success', "Periode \"{$period->nama_periode}\" sekarang aktif.");
    }

    public function destroy(Period $period)
    {
        if ($period->is_active) {
            return back()->with('error', 'Tidak dapat menghapus periode yang sedang aktif.');
        }

        $period->delete();

        return back()->with('success', 'Periode berhasil dihapus.');
    }
}
