@extends('layouts.member')

@section('title', 'Riwayat Kehadiran')

@section('content')
    <div class="mb-5">
        <h1 class="font-display text-3xl font-extrabold uppercase tracking-tight leading-none">Riwayat Kehadiran</h1>
        <p class="text-xs text-[#636661] dark:text-[#8c968f] mt-1">
            {{ $activePeriod?->nama_periode ?? 'Belum ada periode aktif' }}
        </p>
    </div>

    {{-- Summary Scoreboard Strip --}}
    <section class="panel rounded-md overflow-hidden mb-5">
        <div class="grid grid-cols-4 divide-x divider">
            <div class="p-3.5 sm:p-4">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">Hadir</p>
                <p class="font-display text-3xl sm:text-4xl font-extrabold text-[#15803d] dark:text-[#4ade80] tabular leading-none mt-1">{{ $hadirCount }}</p>
            </div>
            <div class="p-3.5 sm:p-4">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">Izin</p>
                <p class="font-display text-3xl sm:text-4xl font-extrabold tabular leading-none mt-1">{{ $izinCount }}</p>
            </div>
            <div class="p-3.5 sm:p-4">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">Alfa</p>
                <p class="font-display text-3xl sm:text-4xl font-extrabold tabular leading-none mt-1">{{ $alfaCount }}</p>
            </div>
            <div class="p-3.5 sm:p-4">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">Persen</p>
                <p class="font-display text-3xl sm:text-4xl font-extrabold tabular leading-none mt-1">{{ $attendanceRate }}<span class="text-base">%</span></p>
            </div>
        </div>
    </section>

    {{-- Session List --}}
    <section class="panel rounded-md overflow-hidden">
        <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex items-center justify-between">
            <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Daftar Sesi ({{ $totalSessions }})</h2>
            <a href="{{ route('member.scan') }}" class="text-xs font-bold text-[#15803d] dark:text-[#4ade80] hover:underline">
                Scan QR →
            </a>
        </div>

        <div class="divide-y divider text-sm">
            @forelse ($sessions as $s)
                @php $att = $myAttendances->get($s->id); @endphp
                <div class="px-5 py-3.5 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="font-semibold truncate">{{ $s->judul_sesi }}</div>
                        <div class="text-xs text-[#636661] dark:text-[#8c968f] tabular mt-0.5">
                            {{ $s->tanggal->format('d/m/Y') }} · {{ $s->jenis === 'latihan' ? 'Latihan' : 'Kegiatan' }}
                            @if ($att && $att->waktu_scan)
                                · Scan {{ $att->waktu_scan->format('H:i:s') }} ({{ strtoupper($att->metode) }})
                            @elseif ($att)
                                · {{ strtoupper($att->metode) }}
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0">
                        @if ($s->is_before_join)
                            <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider border divider text-[#7c807a] rounded-sm">Belum Gabung</span>
                        @elseif ($att && $att->status === 'hadir')
                            <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-[#15803d] text-white rounded-sm">Hadir</span>
                        @elseif ($att && $att->status === 'izin')
                            <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider border border-amber-500 text-amber-700 dark:text-amber-300 rounded-sm">Izin</span>
                        @else
                            <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider border border-red-500 text-red-700 dark:text-red-300 rounded-sm">Alfa</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-xs text-[#7c807a]">
                    Belum ada sesi latihan pada periode ini.
                </div>
            @endforelse
        </div>
    </section>
@endsection
