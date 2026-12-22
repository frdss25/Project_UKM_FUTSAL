@extends('layouts.admin')

@section('title', 'Perhitungan SAW')
@section('page-title', 'Perhitungan & Klasemen SAW')
@section('page-subtitle', 'Tahapan transparan metode Simple Additive Weighting: Matriks Keputusan (X), Normalisasi (R), Nilai Preferensi (Vi), dan Export PDF.')

@section('content')
    {{-- Top Control Bar --}}
    <div class="panel rounded-md p-4 mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('admin.saw.index') }}" method="GET" class="flex items-center gap-2.5">
            <label class="text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] shrink-0">Periode:</label>
            <select name="period_id" onchange="this.form.submit()" class="field-input rounded-md px-3 py-2 text-sm font-semibold">
                @foreach ($periods as $p)
                    <option value="{{ $p->id }}" @selected($selectedPeriod?->id === $p->id)>
                        {{ $p->nama_periode }}{{ $p->is_active ? ' (Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </form>

        @if ($selectedPeriod)
            <div class="flex flex-wrap items-center gap-2">
                <form action="{{ route('admin.saw.calculate') }}" method="POST">
                    @csrf
                    <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
                    <button type="submit" class="btn-pitch rounded-md px-4 py-2 text-xs font-semibold cursor-pointer">
                        Hitung & Simpan Peringkat
                    </button>
                </form>

                <a href="{{ route('admin.saw.pdf', ['period_id' => $selectedPeriod->id]) }}"
                   class="btn-ink rounded-md px-4 py-2 text-xs font-semibold">
                    Export PDF
                </a>
            </div>
        @endif
    </div>

    @if (! $computed || $computed['members']->isEmpty())
        <div class="panel rounded-md p-10 text-center text-sm text-[#636661]">
            Belum ada data periode atau anggota aktif untuk dihitung.
        </div>
    @else
        @if (! $computed['weight_valid'])
            <div class="mb-5 border-l-4 border-red-600 bg-red-50 dark:bg-red-950/40 px-4 py-3 text-sm font-medium text-red-800 dark:text-red-300">
                Peringatan: total bobot kriteria saat ini <strong>{{ number_format($computed['total_weight'] * 100, 2) }}%</strong> (harus 100%). Perbaiki di menu Kriteria & Bobot.
            </div>
        @endif

        @if (! $computed['has_assessments'])
            <div class="mb-5 border-l-4 border-amber-500 bg-amber-50 dark:bg-amber-950/30 px-4 py-3 text-sm text-amber-900 dark:text-amber-200">
                Belum ada nilai penilaian yang tersimpan untuk periode ini. Isi terlebih dahulu di menu
                <a href="{{ route('admin.assessments.index', ['period_id' => $selectedPeriod->id]) }}" class="font-bold underline">Input Nilai</a>.
            </div>
        @endif

        {{-- 1. Referensi Bobot Kriteria --}}
        <section class="panel rounded-md overflow-hidden mb-5">
            <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Kriteria & Bobot (W)</h2>
                @if ($lastSaved)
                    <span class="text-[11px] text-[#636661] dark:text-[#8c968f] tabular">
                        Terakhir disimpan: {{ \Carbon\Carbon::parse($lastSaved)->format('d/m/Y H:i') }}
                    </span>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">Kode</th>
                            <th class="px-5 py-2.5 font-bold">Nama Kriteria</th>
                            <th class="px-5 py-2.5 font-bold">Tipe</th>
                            <th class="px-5 py-2.5 font-bold text-right">Bobot (w)</th>
                            <th class="px-5 py-2.5 font-bold text-right">Persen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($computed['criteria'] as $c)
                            <tr>
                                <td class="px-5 py-2 font-display text-lg font-extrabold text-[#15803d] dark:text-[#4ade80]">{{ $c->kode }}</td>
                                <td class="px-5 py-2 font-medium">{{ $c->nama_kriteria }}</td>
                                <td class="px-5 py-2 text-xs uppercase font-bold tracking-wider">{{ $c->jenis }}</td>
                                <td class="px-5 py-2 text-right font-mono tabular">{{ number_format($c->bobot, 2) }}</td>
                                <td class="px-5 py-2 text-right font-bold tabular">{{ number_format($c->bobot * 100, 0) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 2. Matriks Keputusan (X) --}}
        <section class="panel rounded-md overflow-hidden mb-5">
            <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
                <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Tahap 1 — Matriks Keputusan (X)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">Anggota</th>
                            @foreach ($computed['criteria'] as $c)
                                <th class="px-4 py-2.5 font-bold text-center">{{ $c->kode }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($computed['members'] as $m)
                            <tr>
                                <td class="px-5 py-2.5 font-semibold whitespace-nowrap">{{ $m->nama }}</td>
                                @foreach ($computed['criteria'] as $c)
                                    <td class="px-4 py-2.5 text-center font-mono tabular">
                                        {{ rtrim(rtrim(number_format($computed['matrix_x'][$m->id][$c->id] ?? 0, 2), '0'), '.') }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 divider bg-[#fafaf8] dark:bg-[#19201c] text-xs font-bold">
                        <tr>
                            <td class="px-5 py-2 uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">Max / Min Kolom</td>
                            @foreach ($computed['criteria'] as $c)
                                <td class="px-4 py-2 text-center font-mono tabular text-[#15803d] dark:text-[#4ade80]">
                                    @if ($c->jenis === 'benefit')
                                        max={{ rtrim(rtrim(number_format($computed['col_stats'][$c->id]['max'], 2), '0'), '.') }}
                                    @else
                                        min={{ rtrim(rtrim(number_format($computed['col_stats'][$c->id]['min'], 2), '0'), '.') }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        {{-- 3. Matriks Normalisasi (R) --}}
        <section class="panel rounded-md overflow-hidden mb-5">
            <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
                <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Tahap 2 — Matriks Normalisasi (R)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">Anggota</th>
                            @foreach ($computed['criteria'] as $c)
                                <th class="px-4 py-2.5 font-bold text-center">{{ $c->kode }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($computed['members'] as $m)
                            <tr>
                                <td class="px-5 py-2.5 font-semibold whitespace-nowrap">{{ $m->nama }}</td>
                                @foreach ($computed['criteria'] as $c)
                                    <td class="px-4 py-2.5 text-center font-mono tabular">
                                        {{ number_format($computed['matrix_r'][$m->id][$c->id] ?? 0, 4) }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- 4. Nilai Preferensi (Vi) & Klasemen Akhir --}}
        <section class="panel rounded-md overflow-hidden">
            <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex items-center justify-between">
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Tahap 3 — Nilai Preferensi (Vi) & Peringkat</h2>
                <span class="text-xs text-[#636661] dark:text-[#8c968f]">Urut tertinggi ke terendah</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold w-16">Rank</th>
                            <th class="px-5 py-2.5 font-bold">Anggota</th>
                            @foreach ($computed['criteria'] as $c)
                                <th class="px-3 py-2.5 font-bold text-center">w×{{ $c->kode }}</th>
                            @endforeach
                            <th class="px-5 py-2.5 font-bold text-right">Nilai Vi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($computed['results'] as $row)
                            <tr class="{{ $row['peringkat'] === 1 ? 'bg-[#f0f7f2] dark:bg-[#14261b]' : 'hover:bg-[#fafaf8] dark:hover:bg-white/[0.02]' }}">
                                <td class="px-5 py-3 font-display text-2xl font-extrabold tabular {{ $row['peringkat'] === 1 ? 'text-[#15803d] dark:text-[#4ade80]' : '' }}">
                                    {{ str_pad($row['peringkat'], 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <div class="font-semibold">{{ $row['member']->nama }}</div>
                                    <div class="text-[11px] font-mono text-[#7c807a] tabular">{{ $row['member']->nim }} · {{ $row['member']->posisi }}</div>
                                </td>
                                @foreach ($computed['criteria'] as $c)
                                    <td class="px-3 py-3 text-center font-mono text-xs tabular text-[#636661] dark:text-[#aeb6b0]">
                                        {{ number_format($row['weighted'][$c->id] ?? 0, 4) }}
                                    </td>
                                @endforeach
                                <td class="px-5 py-3 text-right font-display text-2xl font-extrabold tabular {{ $row['peringkat'] === 1 ? 'text-[#15803d] dark:text-[#4ade80]' : '' }}">
                                    {{ number_format($row['total_nilai'], 4) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
