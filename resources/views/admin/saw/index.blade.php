@extends('layouts.admin')

@section('title', 'Klasemen & Laporan')
@section('page-title', 'Klasemen & Laporan')
@section('page-subtitle', 'Ringkasan peringkat akhir yang mudah dibaca pelatih. Detail rumus SAW tersedia pada bagian lipat di bawah.')

@section('content')
    @php
        $predikat = function (float $vi): array {
            $skor = $vi * 100;
            if ($skor >= 85) return ['label' => 'Sangat Baik', 'class' => 'bg-[#15803d] text-white'];
            if ($skor >= 70) return ['label' => 'Baik', 'class' => 'border border-[#15803d] text-[#15803d] dark:text-[#4ade80]'];
            if ($skor >= 55) return ['label' => 'Cukup', 'class' => 'border border-amber-500 text-amber-700 dark:text-amber-300'];
            return ['label' => 'Perlu Pembinaan', 'class' => 'border border-red-500 text-red-700 dark:text-red-300'];
        };
    @endphp

    {{-- Top Control Bar --}}
    <div class="panel rounded-md p-4 mb-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('admin.saw.index') }}" method="GET" class="flex items-center gap-2.5">
            <input type="hidden" name="kategori" value="{{ $kategori }}">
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
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                    <button type="submit" class="btn-pitch rounded-md px-4 py-2 text-xs font-semibold cursor-pointer">
                        Hitung & Simpan Peringkat
                    </button>
                </form>

                <a href="{{ route('admin.saw.pdf', ['period_id' => $selectedPeriod->id]) }}"
                   class="btn-ink rounded-md px-4 py-2 text-xs font-semibold">
                    Unduh Laporan PDF
                </a>
            </div>
        @endif
    </div>

    {{-- Category Tabs --}}
    <div class="flex items-center gap-6 border-b divider mb-5 text-sm font-bold">
        <a href="{{ route('admin.saw.index', ['period_id' => $selectedPeriod?->id, 'kategori' => 'pemain']) }}"
           class="pb-3 border-b-2 transition {{ $kategori === 'pemain' ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
            Pemain
        </a>
        <a href="{{ route('admin.saw.index', ['period_id' => $selectedPeriod?->id, 'kategori' => 'kiper']) }}"
           class="pb-3 border-b-2 transition {{ $kategori === 'kiper' ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
            Kiper
        </a>
    </div>

    @if (! $computed || $computed['members']->isEmpty())
        <div class="panel rounded-md p-10 text-center text-sm text-[#636661]">
            Belum ada anggota aktif pada kategori <strong>{{ ucfirst($kategori) }}</strong>.
        </div>
    @else
        @if (! $computed['weight_valid'])
            <div class="mb-5 border-l-4 border-red-600 bg-red-50 dark:bg-red-950/40 px-4 py-3 text-sm font-medium text-red-800 dark:text-red-300">
                Total bobot kategori {{ ucfirst($kategori) }} saat ini <strong>{{ number_format($computed['total_weight'] * 100, 2) }}%</strong>. Sesuaikan dulu agar pas 100%.
            </div>
        @endif

        @if (! $computed['has_assessments'])
            <div class="mb-5 border-l-4 border-amber-500 bg-amber-50 dark:bg-amber-950/30 px-4 py-3 text-sm text-amber-900 dark:text-amber-200">
                Nilai untuk <strong>{{ ucfirst($kategori) }}</strong> belum diisi pada periode ini.
                <a href="{{ route('admin.assessments.index', ['period_id' => $selectedPeriod->id, 'kategori' => $kategori]) }}" class="font-bold underline ml-1">Isi Nilai Sekarang →</a>
            </div>
        @endif

        {{-- DEFAULT CLEAN VIEW FOR COACH & COMMITTEE --}}
        <section class="panel rounded-md overflow-hidden mb-6">
            <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Peringkat {{ ucfirst($kategori) }}</h2>
                    <p class="text-[11px] text-[#636661] dark:text-[#8c968f]">Skala nilai akhir 0–100 (makin tinggi makin baik).</p>
                </div>
                @if ($lastSaved)
                    <span class="text-[11px] text-[#636661] dark:text-[#8c968f] tabular">
                        Disimpan: {{ \Carbon\Carbon::parse($lastSaved)->format('d/m/Y H:i') }}
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-3 font-bold w-16">Rank</th>
                            <th class="px-5 py-3 font-bold">Nama</th>
                            <th class="px-5 py-3 font-bold">Posisi</th>
                            <th class="px-5 py-3 font-bold">Predikat</th>
                            <th class="px-5 py-3 font-bold text-right">Skor Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($computed['results'] as $row)
                            @php
                                $skor100 = $row['total_nilai'] * 100;
                                $badge = $predikat($row['total_nilai']);
                            @endphp
                            <tr class="{{ $row['peringkat'] === 1 ? 'bg-[#f0f7f2] dark:bg-[#14261b]' : 'hover:bg-[#fafaf8] dark:hover:bg-white/[0.02]' }}">
                                <td class="px-5 py-3.5 font-display text-2xl font-extrabold tabular {{ $row['peringkat'] === 1 ? 'text-[#15803d] dark:text-[#4ade80]' : '' }}">
                                    {{ str_pad($row['peringkat'], 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="font-semibold text-[15px]">{{ $row['member']->nama }}</div>
                                    <div class="text-[11px] text-[#7c807a] font-mono tabular">{{ $row['member']->nim }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                                    {{ $row['member']->posisi }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-sm {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="font-display text-3xl font-extrabold tabular {{ $row['peringkat'] === 1 ? 'text-[#15803d] dark:text-[#4ade80]' : '' }}">
                                        {{ number_format($skor100, 1) }}
                                    </span>
                                    <span class="text-xs text-[#7c807a] ml-0.5">/100</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- COLLAPSIBLE TECHNICAL SAW AUDIT (FOR THESIS / EXAMINER CHECK) --}}
        <details class="panel rounded-md overflow-hidden group">
            <summary class="px-5 py-4 bg-[#fafaf8] dark:bg-[#19201c] cursor-pointer flex items-center justify-between gap-3 select-none list-none hover:bg-[#f2f2ee] dark:hover:bg-[#1f2823] transition">
                <div>
                    <div class="font-display text-base font-extrabold uppercase tracking-wide">Lihat Detail Perhitungan SAW (Teknis / Audit)</div>
                    <p class="text-[11px] text-[#636661] dark:text-[#8c968f]">Buka untuk mencocokkan nilai bobot, matriks keputusan, normalisasi, dan nilai Vi dengan Excel.</p>
                </div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#15803d] dark:text-[#4ade80] shrink-0 group-open:hidden">Tampilkan ↓</span>
                <span class="text-xs font-bold uppercase tracking-wider text-[#636661] shrink-0 hidden group-open:inline">Sembunyikan ↑</span>
            </summary>

            <div class="p-5 space-y-6 border-t divider">
                {{-- Bobot --}}
                <div>
                    <h3 class="font-display text-sm font-extrabold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-2">1. Bobot Kriteria {{ ucfirst($kategori) }}</h3>
                    <div class="overflow-x-auto border divider rounded-md">
                        <table class="w-full text-xs text-left">
                            <thead class="border-b divider bg-[#fafaf8] dark:bg-[#19201c] uppercase tracking-wider text-[#636661]">
                                <tr>
                                    <th class="px-4 py-2 font-bold">Kode</th>
                                    <th class="px-4 py-2 font-bold">Kriteria</th>
                                    <th class="px-4 py-2 font-bold">Sifat</th>
                                    <th class="px-4 py-2 font-bold text-right">Bobot (w)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divider">
                                @foreach ($computed['criteria'] as $c)
                                    <tr>
                                        <td class="px-4 py-2 font-mono font-bold text-[#15803d] dark:text-[#4ade80]">{{ $c->kode }}</td>
                                        <td class="px-4 py-2 font-medium">{{ $c->nama_kriteria }}</td>
                                        <td class="px-4 py-2 uppercase">{{ $c->jenis }}</td>
                                        <td class="px-4 py-2 text-right font-mono tabular">{{ number_format($c->bobot, 2) }} ({{ number_format($c->bobot * 100, 0) }}%)</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Matriks X --}}
                <div>
                    <h3 class="font-display text-sm font-extrabold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-2">2. Matriks Keputusan (Nilai Awal)</h3>
                    <div class="overflow-x-auto border divider rounded-md">
                        <table class="w-full text-xs text-left">
                            <thead class="border-b divider bg-[#fafaf8] dark:bg-[#19201c] uppercase tracking-wider text-[#636661]">
                                <tr>
                                    <th class="px-4 py-2 font-bold">Anggota</th>
                                    @foreach ($computed['criteria'] as $c)
                                        <th class="px-3 py-2 font-bold text-center">{{ $c->kode }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divider">
                                @foreach ($computed['members'] as $m)
                                    <tr>
                                        <td class="px-4 py-2 font-semibold whitespace-nowrap">{{ $m->nama }}</td>
                                        @foreach ($computed['criteria'] as $c)
                                            <td class="px-3 py-2 text-center font-mono tabular">{{ rtrim(rtrim(number_format($computed['matrix_x'][$m->id][$c->id] ?? 0, 2), '0'), '.') }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-t divider bg-[#fafaf8] dark:bg-[#19201c] font-bold">
                                <tr>
                                    <td class="px-4 py-2 text-[#636661]">Nilai Pembagi (Max/Min)</td>
                                    @foreach ($computed['criteria'] as $c)
                                        <td class="px-3 py-2 text-center font-mono tabular text-[#15803d] dark:text-[#4ade80]">
                                            {{ $c->jenis === 'benefit' ? 'max ' . rtrim(rtrim(number_format($computed['col_stats'][$c->id]['max'], 2), '0'), '.') : 'min ' . rtrim(rtrim(number_format($computed['col_stats'][$c->id]['min'], 2), '0'), '.') }}
                                        </td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- Matriks R --}}
                <div>
                    <h3 class="font-display text-sm font-extrabold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-2">3. Matriks Normalisasi (R)</h3>
                    <div class="overflow-x-auto border divider rounded-md">
                        <table class="w-full text-xs text-left">
                            <thead class="border-b divider bg-[#fafaf8] dark:bg-[#19201c] uppercase tracking-wider text-[#636661]">
                                <tr>
                                    <th class="px-4 py-2 font-bold">Anggota</th>
                                    @foreach ($computed['criteria'] as $c)
                                        <th class="px-3 py-2 font-bold text-center">{{ $c->kode }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divider">
                                @foreach ($computed['members'] as $m)
                                    <tr>
                                        <td class="px-4 py-2 font-semibold whitespace-nowrap">{{ $m->nama }}</td>
                                        @foreach ($computed['criteria'] as $c)
                                            <td class="px-3 py-2 text-center font-mono tabular">{{ number_format($computed['matrix_r'][$m->id][$c->id] ?? 0, 4) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Nilai Preferensi Vi --}}
                <div>
                    <h3 class="font-display text-sm font-extrabold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-2">4. Perkalian Bobot & Nilai Preferensi (Vi)</h3>
                    <div class="overflow-x-auto border divider rounded-md">
                        <table class="w-full text-xs text-left">
                            <thead class="border-b divider bg-[#fafaf8] dark:bg-[#19201c] uppercase tracking-wider text-[#636661]">
                                <tr>
                                    <th class="px-4 py-2 font-bold w-12">Rank</th>
                                    <th class="px-4 py-2 font-bold">Anggota</th>
                                    @foreach ($computed['criteria'] as $c)
                                        <th class="px-3 py-2 font-bold text-center">w×{{ $c->kode }}</th>
                                    @endforeach
                                    <th class="px-4 py-2 font-bold text-right">Vi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divider">
                                @foreach ($computed['results'] as $row)
                                    <tr>
                                        <td class="px-4 py-2 font-bold tabular">#{{ $row['peringkat'] }}</td>
                                        <td class="px-4 py-2 font-semibold whitespace-nowrap">{{ $row['member']->nama }}</td>
                                        @foreach ($computed['criteria'] as $c)
                                            <td class="px-3 py-2 text-center font-mono tabular">{{ number_format($row['weighted'][$c->id] ?? 0, 4) }}</td>
                                        @endforeach
                                        <td class="px-4 py-2 text-right font-mono font-bold tabular text-[#15803d] dark:text-[#4ade80]">{{ number_format($row['total_nilai'], 4) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </details>
    @endif
@endsection
