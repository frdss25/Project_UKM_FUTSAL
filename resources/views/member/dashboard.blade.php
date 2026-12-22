@extends('layouts.member')

@section('title', 'Beranda Anggota')

@section('content')
    {{-- Player Club Card (Charcoal + Solid Pitch Green Accent Bar) --}}
    <section class="club-card rounded-md p-5 sm:p-6 mb-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#4ade80]">
                    {{ $activePeriod?->nama_periode ?? 'Periode Belum Diatur' }}
                </p>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold uppercase tracking-tight leading-none mt-1.5">
                    {{ $member?->nama ?? auth()->user()->name }}
                </h1>
                <div class="flex flex-wrap items-center gap-3 mt-2.5 text-xs text-[#b5bdb7]">
                    <span class="font-mono tabular">{{ $member?->nim ?? auth()->user()->username }}</span>
                    <span class="w-1 h-1 rounded-full bg-[#4ade80]"></span>
                    <span class="uppercase font-bold tracking-wider text-white">{{ $member?->posisi ?? 'Anggota' }}</span>
                    @if ($member)
                        <span class="w-1 h-1 rounded-full bg-[#4ade80]"></span>
                        <span class="tabular">Angkatan {{ $member->angkatan }}</span>
                    @endif
                </div>
            </div>

            @if ($member)
                <span class="shrink-0 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-sm {{ $member->status === 'aktif' ? 'bg-[#15803d] text-white' : 'border border-white/30 text-[#b5bdb7]' }}">
                    {{ $member->status }}
                </span>
            @endif
        </div>
    </section>

    {{-- 3-Column Scoreboard Stat Strip --}}
    <section class="panel rounded-md overflow-hidden mb-5">
        <div class="grid grid-cols-3 divide-x divider">
            <div class="p-4 sm:p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Kehadiran</p>
                <p class="font-display text-4xl sm:text-5xl font-extrabold leading-none tabular text-[#15803d] dark:text-[#4ade80] mt-1.5">
                    {{ $attendanceRate }}<span class="text-xl sm:text-2xl">%</span>
                </p>
                <p class="text-[11px] text-[#7c807a] mt-1.5 tabular">{{ $attendedCount }}/{{ $totalSessions }} sesi</p>
            </div>

            @php
                $predikatShort = '—';
                if ($myResult) {
                    $s100 = $myResult->total_nilai * 100;
                    $predikatShort = $s100 >= 85 ? 'Sangat Baik' : ($s100 >= 70 ? 'Baik' : ($s100 >= 55 ? 'Cukup' : 'Pembinaan'));
                }
            @endphp
            <div class="p-4 sm:p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Predikat</p>
                <p class="font-display text-2xl sm:text-3xl font-extrabold uppercase leading-none mt-2.5">
                    {{ $predikatShort }}
                </p>
                <p class="text-[11px] text-[#7c807a] mt-1.5">{{ $myResult ? 'Hasil evaluasi' : 'Belum ada' }}</p>
            </div>

            <div class="p-4 sm:p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Skor Akhir</p>
                <p class="font-display text-4xl sm:text-5xl font-extrabold leading-none tabular mt-1.5">
                    {{ $myResult ? number_format($myResult->total_nilai * 100, 1) : '—' }}
                </p>
                <p class="text-[11px] text-[#7c807a] mt-1.5">{{ $myResult ? 'Skala 0–100' : 'Belum ada' }}</p>
            </div>
        </div>

        {{-- Sharp Rectangular Attendance Bar --}}
        <div class="px-4 sm:px-5 py-3 border-t divider bg-[#fafaf8] dark:bg-[#19201c]">
            <div class="w-full h-1.5 bg-[#e0e0da] dark:bg-[#2a332d] overflow-hidden">
                <div class="h-full bg-[#15803d] dark:bg-[#22c55e]" style="width: {{ min(100, max(0, $attendanceRate)) }}%"></div>
            </div>
        </div>
    </section>

    {{-- Feature Rows (Strava / FotMob list style) --}}
    <section class="panel rounded-md overflow-hidden mb-5">
        <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
            <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Aksi Anggota</h2>
        </div>
        <div class="divide-y divider text-sm">
            <a href="{{ route('member.scan') }}" class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-[#fafaf8] dark:hover:bg-white/[0.02] transition">
                <div>
                    <div class="font-semibold">Scan QR Absensi</div>
                    <div class="text-xs text-[#636661] dark:text-[#8c968f]">Catat kehadiran sesi latihan lewat kamera HP</div>
                </div>
                <span class="text-xs font-bold text-[#15803d] dark:text-[#4ade80] shrink-0">Buka →</span>
            </a>

            <a href="{{ route('member.attendances') }}" class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-[#fafaf8] dark:hover:bg-white/[0.02] transition">
                <div>
                    <div class="font-semibold">Riwayat Kehadiran</div>
                    <div class="text-xs text-[#636661] dark:text-[#8c968f]">Rekap hadir, izin, dan jam scan per sesi</div>
                </div>
                <span class="text-xs font-bold text-[#15803d] dark:text-[#4ade80] shrink-0">Lihat →</span>
            </a>

            <a href="{{ route('member.ranking') }}" class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-[#fafaf8] dark:hover:bg-white/[0.02] transition">
                <div>
                    <div class="font-semibold">Rincian Nilai Saya</div>
                    <div class="text-xs text-[#636661] dark:text-[#8c968f]">Lihat skor akhir, predikat, dan evaluasi per aspek</div>
                </div>
                <span class="text-xs font-bold text-[#15803d] dark:text-[#4ade80] shrink-0">Lihat →</span>
            </a>

            <a href="{{ route('password.edit') }}" class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-[#fafaf8] dark:hover:bg-white/[0.02] transition">
                <div>
                    <div class="font-semibold">Ubah Password Akun</div>
                    <div class="text-xs text-[#636661] dark:text-[#8c968f]">Ganti password default (NIM) dengan password pribadi</div>
                </div>
                <span class="text-xs font-bold text-[#15803d] dark:text-[#4ade80] shrink-0">Atur →</span>
            </a>
        </div>
    </section>

    {{-- Membership Info Rows --}}
    <section class="panel rounded-md overflow-hidden">
        <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
            <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Data Anggota</h2>
        </div>

        @if ($member)
            <dl class="divide-y divider text-sm">
                <div class="px-5 py-3 flex items-center justify-between gap-4">
                    <dt class="text-[#636661] dark:text-[#8c968f]">NIM</dt>
                    <dd class="font-mono font-semibold tabular">{{ $member->nim }}</dd>
                </div>
                <div class="px-5 py-3 flex items-center justify-between gap-4">
                    <dt class="text-[#636661] dark:text-[#8c968f]">Nama Lengkap</dt>
                    <dd class="font-semibold text-right">{{ $member->nama }}</dd>
                </div>
                <div class="px-5 py-3 flex items-center justify-between gap-4">
                    <dt class="text-[#636661] dark:text-[#8c968f]">Posisi</dt>
                    <dd class="font-bold uppercase tracking-wider text-xs">{{ $member->posisi }}</dd>
                </div>
                <div class="px-5 py-3 flex items-center justify-between gap-4">
                    <dt class="text-[#636661] dark:text-[#8c968f]">Angkatan</dt>
                    <dd class="font-semibold tabular">{{ $member->angkatan }}</dd>
                </div>
            </dl>
        @else
            <div class="px-5 py-6 text-sm text-[#636661]">Data profil anggota belum terhubung dengan akun ini.</div>
        @endif
    </section>
@endsection
