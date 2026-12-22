@extends('layouts.admin')

@section('title', 'Input Nilai')
@section('page-title', 'Input Nilai')
@section('page-subtitle', 'Cukup pilih skor 1 sampai 5 untuk tiap anggota. Langkah mudah: Sinkronkan Kehadiran → Pilih Nilai → Simpan.')

@section('content')
    @php
        $scaleLabels = [
            1 => 'Sangat Kurang',
            2 => 'Kurang',
            3 => 'Cukup',
            4 => 'Baik',
            5 => 'Sangat Baik',
        ];
    @endphp

    {{-- Period & Sync Bar --}}
    <div class="panel rounded-md p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('admin.assessments.index') }}" method="GET" class="flex items-center gap-2.5">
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
                @if ($members->isNotEmpty())
                    <button type="submit"
                            form="assessmentForm"
                            formaction="{{ route('admin.assessments.sync') }}"
                            class="btn-ink rounded-md px-4 py-2 text-xs font-semibold cursor-pointer">
                        1. Sinkronkan Kehadiran (QR)
                    </button>
                @else
                    <form action="{{ route('admin.assessments.sync') }}" method="POST">
                        @csrf
                        <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                        <button type="submit" class="btn-ink rounded-md px-4 py-2 text-xs font-semibold cursor-pointer">
                            1. Sinkronkan Kehadiran (QR)
                        </button>
                    </form>
                @endif

                <a href="{{ route('admin.saw.index', ['period_id' => $selectedPeriod->id, 'kategori' => $kategori]) }}"
                   class="px-4 py-2 rounded-md border divider text-xs font-semibold hover:border-[#15803d] transition">
                    Lihat Klasemen →
                </a>
            </div>
        @endif
    </div>

    {{-- Category Tabs --}}
    <div class="flex items-center gap-6 border-b divider mb-5 text-sm font-bold">
        <a href="{{ route('admin.assessments.index', ['period_id' => $selectedPeriod?->id, 'kategori' => 'pemain']) }}"
           class="pb-3 border-b-2 transition {{ $kategori === 'pemain' ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
            Pemain ({{ $pemainCount }})
        </a>
        <a href="{{ route('admin.assessments.index', ['period_id' => $selectedPeriod?->id, 'kategori' => 'kiper']) }}"
           class="pb-3 border-b-2 transition {{ $kategori === 'kiper' ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
            Kiper ({{ $kiperCount }})
        </a>
    </div>

    @if (! $selectedPeriod)
        <div class="panel rounded-md p-10 text-center text-sm text-[#636661]">
            Belum ada periode penilaian. Tambahkan di menu Periode terlebih dahulu.
        </div>
    @elseif ($members->isEmpty())
        <div class="panel rounded-md p-10 text-center text-sm text-[#636661]">
            Belum ada anggota aktif pada kategori <strong>{{ ucfirst($kategori) }}</strong>.
        </div>
    @else
        {{-- Collapsible Guide for Coaches --}}
        <details class="panel rounded-md overflow-hidden mb-5">
            <summary class="px-5 py-3 bg-[#fafaf8] dark:bg-[#19201c] cursor-pointer flex items-center justify-between text-xs font-bold uppercase tracking-wider select-none list-none hover:bg-[#f2f2ee] dark:hover:bg-[#1f2823]">
                <span>Panduan Arti Skor 1–5 ({{ ucfirst($kategori) }})</span>
                <span class="text-[#15803d] dark:text-[#4ade80]">Buka / Tutup</span>
            </summary>
            <div class="p-4 border-t divider grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                @foreach ($criteria as $c)
                    <div class="border divider rounded-md p-3">
                        <div class="font-bold text-sm mb-2">
                            {{ $c->nama_kriteria }}
                            <span class="text-[11px] font-normal text-[#636661]">(Bobot {{ number_format($c->bobot * 100, 0) }}%{{ $c->is_auto_attendance ? ' · Otomatis QR' : '' }})</span>
                        </div>
                        <ul class="space-y-1 text-[#4b4f4a] dark:text-[#aeb6b0]">
                            @foreach ($c->subCriteria as $sub)
                                @php $estPct = round(($sub->nilai / 5) * ($c->bobot * 100), 1); @endphp
                                <li class="flex items-start justify-between gap-2">
                                    <span><strong class="font-mono text-[#15803d] dark:text-[#4ade80]">{{ $sub->nilai }}</strong> = {{ $sub->label }}</span>
                                    <span class="font-mono font-bold text-[11px] text-[#15803d] dark:text-[#4ade80] shrink-0 tabular">+{{ rtrim(rtrim(number_format($estPct, 1), '0'), '.') }}%</span>
                                </li>
                            @endforeach
                        </ul>
                        <p class="text-[10px] text-[#7c807a] mt-2">Estimasi sumbangan jika nilai tertinggi kelompok = 5.</p>
                    </div>
                @endforeach
            </div>
        </details>

        {{-- Clean Input Matrix --}}
        <section class="panel rounded-md overflow-hidden">
            <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">
                    2. Pilih Nilai {{ ucfirst($kategori) }}
                </h2>
                <span class="text-xs text-[#636661] dark:text-[#8c968f] tabular">
                    Dari <strong>{{ $totalSessions }}</strong> sesi absensi periode ini
                </span>
            </div>

            <form id="assessmentForm" action="{{ route('admin.assessments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
                <input type="hidden" name="kategori" value="{{ $kategori }}">

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                            <tr>
                                <th class="px-4 py-3 font-bold sticky left-0 bg-white dark:bg-[#151a17]">Nama Anggota</th>
                                @foreach ($criteria as $c)
                                    <th class="px-3 py-3 font-bold min-w-[140px]">
                                        <div class="text-[#111312] dark:text-white normal-case tracking-normal text-[13px]">{{ $c->nama_kriteria }}</div>
                                        <div class="text-[10px] font-medium normal-case tracking-normal text-[#7c807a] tabular">
                                            Bobot {{ number_format($c->bobot * 100, 0) }}%{{ $c->is_auto_attendance ? ' · dari QR' : '' }}
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divider">
                            @foreach ($members as $m)
                                @php $stat = $attendanceStats[$m->id] ?? ['hadir' => 0, 'total' => 0, 'percent' => 0]; @endphp
                                <tr class="hover:bg-[#fafaf8] dark:hover:bg-white/[0.02]">
                                    <td class="px-4 py-3 sticky left-0 bg-white dark:bg-[#151a17] whitespace-nowrap">
                                        <div class="font-semibold">{{ $m->nama }}</div>
                                        <div class="text-[11px] text-[#7c807a] tabular">
                                            @if ($stat['total'] > 0)
                                                {{ $m->posisi }} · Hadir {{ $stat['hadir'] }}/{{ $stat['total'] }} ({{ $stat['percent'] }}%)
                                            @else
                                                {{ $m->posisi }} · Belum ada sesi sejak gabung
                                            @endif
                                        </div>
                                    </td>
                                    @foreach ($criteria as $c)
                                        @php
                                            $currentVal = isset($assessments[$m->id][$c->id]) ? (int) round((float) $assessments[$m->id][$c->id]) : 3;
                                        @endphp
                                        <td class="px-3 py-3">
                                            <select name="scores[{{ $m->id }}][{{ $c->id }}]"
                                                    class="field-input w-full rounded-md px-2.5 py-2 text-xs font-medium">
                                                @foreach ($scaleLabels as $num => $lbl)
                                                    <option value="{{ $num }}" @selected($currentVal === $num)>
                                                        {{ $num }} · {{ $lbl }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-[#636661] dark:text-[#8c968f]">
                        Nilai yang sudah dipilih ikut tersimpan otomatis saat klik <strong>Sinkronkan Kehadiran (QR)</strong>.
                    </p>
                    <button type="submit" class="btn-pitch rounded-md font-semibold px-5 py-2.5 text-sm cursor-pointer">
                        3. Simpan Nilai {{ ucfirst($kategori) }}
                    </button>
                </div>
            </form>
        </section>
    @endif
@endsection
