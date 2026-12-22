@extends('layouts.admin')

@section('title', 'Ringkasan')
@section('page-title', 'Ringkasan Klub')
@section('page-subtitle', 'Pantauan skuad Pemain & Kiper, sesi absensi QR, bobot kriteria, dan klasemen per posisi.')

@section('content')
    {{-- Single Scoreboard Strip --}}
    <section class="panel rounded-md mb-6 overflow-hidden">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divider">
            <div class="p-5 flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Periode Aktif</span>
                <div class="font-display text-2xl font-extrabold uppercase tracking-tight leading-tight mt-2">
                    {{ $activePeriod?->nama_periode ?? 'Belum Diatur' }}
                </div>
                <a href="{{ route('admin.periods.index') }}" class="text-xs font-semibold text-[#15803d] dark:text-[#4ade80] hover:underline mt-3 inline-block">
                    Ubah periode
                </a>
            </div>

            <div class="p-5 flex flex-col justify-between border-l divider lg:border-l-0">
                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Skuad Aktif</span>
                <div class="font-display text-5xl font-extrabold leading-none tabular mt-2">
                    {{ str_pad($totalMembers, 2, '0', STR_PAD_LEFT) }}
                </div>
                <a href="{{ route('admin.members.index') }}" class="text-xs font-semibold text-[#15803d] dark:text-[#4ade80] hover:underline mt-3 inline-block tabular">
                    {{ $pemainCount }} Pemain · {{ $kiperCount }} Kiper
                </a>
            </div>

            <div class="p-5 flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Sesi Absensi</span>
                <div class="font-display text-5xl font-extrabold leading-none tabular mt-2">
                    {{ str_pad($totalSessions, 2, '0', STR_PAD_LEFT) }}
                </div>
                <a href="{{ route('admin.sessions.index') }}" class="text-xs font-semibold text-[#15803d] dark:text-[#4ade80] hover:underline mt-3 inline-block">
                    Kelola sesi & QR
                </a>
            </div>

            <div class="p-5 flex flex-col justify-between border-l divider lg:border-l-0">
                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Bobot Pemain / Kiper</span>
                <div class="font-display text-3xl font-extrabold leading-none tabular mt-3 {{ abs($pemainWeight - 100) < 0.01 && abs($kiperWeight - 100) < 0.01 ? 'text-[#15803d] dark:text-[#4ade80]' : 'text-red-600' }}">
                    {{ $pemainWeight }}% / {{ $kiperWeight }}%
                </div>
                <a href="{{ route('admin.criteria.index') }}" class="text-xs font-semibold text-[#15803d] dark:text-[#4ade80] hover:underline mt-3 inline-block">
                    Atur {{ $totalCriteria }} kriteria
                </a>
            </div>
        </div>
    </section>

    {{-- Split Standings: Pemain & Kiper --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Top 5 Pemain --}}
        <section class="panel rounded-md overflow-hidden">
            <div class="px-5 py-3.5 border-b divider flex items-center justify-between gap-2 bg-[#fafaf8] dark:bg-[#19201c]">
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Klasemen Pemain</h2>
                <a href="{{ route('admin.saw.index', ['kategori' => 'pemain']) }}" class="text-[11px] font-bold uppercase tracking-wider text-[#15803d] dark:text-[#4ade80] hover:underline">
                    Detail →
                </a>
            </div>

            @if ($topPemain->isEmpty())
                <div class="px-5 py-10 text-center text-xs text-[#636661] dark:text-[#8c968f]">
                    Belum ada hasil peringkat Pemain pada periode ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                            <tr>
                                <th class="px-4 py-2.5 font-bold w-12">Pos</th>
                                <th class="px-4 py-2.5 font-bold">Pemain</th>
                                <th class="px-4 py-2.5 font-bold text-right">Skor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divider">
                            @foreach ($topPemain as $res)
                                <tr>
                                    <td class="px-4 py-2.5 font-display text-xl font-extrabold tabular {{ $res->peringkat === 1 ? 'text-[#15803d] dark:text-[#4ade80]' : '' }}">
                                        {{ str_pad($res->peringkat, 2, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <div class="font-semibold">{{ $res->member->nama }}</div>
                                        <div class="text-[10px] uppercase font-bold tracking-wider text-[#7c807a]">{{ $res->member->posisi }}</div>
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-display text-xl font-bold tabular">{{ number_format($res->total_nilai * 100, 1) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Top 5 Kiper --}}
        <section class="panel rounded-md overflow-hidden">
            <div class="px-5 py-3.5 border-b divider flex items-center justify-between gap-2 bg-[#fafaf8] dark:bg-[#19201c]">
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Klasemen Kiper</h2>
                <a href="{{ route('admin.saw.index', ['kategori' => 'kiper']) }}" class="text-[11px] font-bold uppercase tracking-wider text-[#15803d] dark:text-[#4ade80] hover:underline">
                    Detail →
                </a>
            </div>

            @if ($topKiper->isEmpty())
                <div class="px-5 py-10 text-center text-xs text-[#636661] dark:text-[#8c968f]">
                    Belum ada hasil peringkat Kiper pada periode ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                            <tr>
                                <th class="px-4 py-2.5 font-bold w-12">Pos</th>
                                <th class="px-4 py-2.5 font-bold">Kiper</th>
                                <th class="px-4 py-2.5 font-bold text-right">Skor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divider">
                            @foreach ($topKiper as $res)
                                <tr>
                                    <td class="px-4 py-2.5 font-display text-xl font-extrabold tabular {{ $res->peringkat === 1 ? 'text-[#15803d] dark:text-[#4ade80]' : '' }}">
                                        {{ str_pad($res->peringkat, 2, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <div class="font-semibold">{{ $res->member->nama }}</div>
                                        <div class="text-[10px] font-bold font-mono text-[#7c807a] tabular">{{ $res->member->nim }}</div>
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-display text-xl font-bold tabular">{{ number_format($res->total_nilai * 100, 1) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
