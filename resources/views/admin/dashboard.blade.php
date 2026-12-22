@extends('layouts.admin')

@section('title', 'Ringkasan')
@section('page-title', 'Ringkasan Klub')
@section('page-subtitle', 'Pantauan anggota aktif, sesi latihan, bobot kriteria, dan klasemen sementara.')

@section('content')
    {{-- Single Scoreboard Strip (FotMob / Strava style) --}}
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
                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Anggota Aktif</span>
                <div class="font-display text-5xl font-extrabold leading-none tabular mt-2">
                    {{ str_pad($totalMembers, 2, '0', STR_PAD_LEFT) }}
                </div>
                <a href="{{ route('admin.members.index') }}" class="text-xs font-semibold text-[#15803d] dark:text-[#4ade80] hover:underline mt-3 inline-block">
                    Kelola anggota
                </a>
            </div>

            <div class="p-5 flex flex-col justify-between">
                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Sesi Terjadwal</span>
                <div class="font-display text-5xl font-extrabold leading-none tabular mt-2">
                    {{ str_pad($totalSessions, 2, '0', STR_PAD_LEFT) }}
                </div>
                <a href="{{ route('admin.sessions.index') }}" class="text-xs font-semibold text-[#15803d] dark:text-[#4ade80] hover:underline mt-3 inline-block">
                    Kelola sesi & QR
                </a>
            </div>

            <div class="p-5 flex flex-col justify-between border-l divider lg:border-l-0">
                <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Total Bobot</span>
                <div class="font-display text-5xl font-extrabold leading-none tabular mt-2 {{ abs($totalWeight - 1.0) < 0.0001 ? 'text-[#15803d] dark:text-[#4ade80]' : 'text-red-600' }}">
                    {{ number_format($totalWeight * 100, 0) }}%
                </div>
                <a href="{{ route('admin.criteria.index') }}" class="text-xs font-semibold text-[#15803d] dark:text-[#4ade80] hover:underline mt-3 inline-block">
                    Atur {{ $totalCriteria }} kriteria
                </a>
            </div>
        </div>
    </section>

    {{-- Standings Table --}}
    <section class="panel rounded-md overflow-hidden">
        <div class="px-5 py-3.5 border-b divider flex items-center justify-between gap-2 bg-[#fafaf8] dark:bg-[#19201c]">
            <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Klasemen Top 5</h2>
            @if ($activePeriod)
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                    {{ $activePeriod->nama_periode }}
                </span>
            @endif
        </div>

        @if ($topResults->isEmpty())
            <div class="px-5 py-12 text-center">
                <p class="text-sm font-semibold">Belum ada skor pada periode ini.</p>
                <p class="text-xs text-[#636661] dark:text-[#8c968f] mt-1">
                    Peringkat akan terisi setelah absensi QR dan input penilaian selesai dijalankan.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold w-16">Pos</th>
                            <th class="px-5 py-2.5 font-bold">Anggota</th>
                            <th class="px-5 py-2.5 font-bold">NIM</th>
                            <th class="px-5 py-2.5 font-bold">Posisi</th>
                            <th class="px-5 py-2.5 font-bold text-right">Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($topResults as $res)
                            <tr class="hover:bg-[#fafaf8] dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-3 font-display text-xl font-extrabold tabular {{ $res->peringkat === 1 ? 'text-[#15803d] dark:text-[#4ade80]' : '' }}">
                                    {{ str_pad($res->peringkat, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-5 py-3 font-semibold">{{ $res->member->nama }}</td>
                                <td class="px-5 py-3 font-mono text-xs text-[#636661] dark:text-[#8c968f] tabular">{{ $res->member->nim }}</td>
                                <td class="px-5 py-3 text-xs uppercase font-bold tracking-wider text-[#4b4f4a] dark:text-[#aeb6b0]">{{ $res->member->posisi }}</td>
                                <td class="px-5 py-3 text-right font-display text-xl font-bold tabular">{{ number_format($res->total_nilai, 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
