@extends('layouts.member')

@section('title', 'Nilai & Klasemen')

@section('content')
    <div class="mb-5">
        <h1 class="font-display text-3xl font-extrabold uppercase tracking-tight leading-none">Nilai & Klasemen</h1>
        <p class="text-xs text-[#636661] dark:text-[#8c968f] mt-1">
            {{ $activePeriod?->nama_periode ?? 'Belum ada periode aktif' }}
        </p>
    </div>

    {{-- Personal Summary Strip --}}
    <section class="panel rounded-md overflow-hidden mb-5">
        <div class="grid grid-cols-2 divide-x divider">
            <div class="p-4 sm:p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Peringkat Saya</p>
                <p class="font-display text-4xl sm:text-5xl font-extrabold leading-none tabular text-[#15803d] dark:text-[#4ade80] mt-1.5">
                    {{ $myResult ? '#' . $myResult->peringkat : '—' }}
                </p>
            </div>
            <div class="p-4 sm:p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Skor Akhir (Vi)</p>
                <p class="font-display text-4xl sm:text-5xl font-extrabold leading-none tabular mt-1.5">
                    {{ $myResult ? number_format($myResult->total_nilai, 4) : '—' }}
                </p>
            </div>
        </div>
    </section>

    {{-- Rincian Nilai Per Kriteria --}}
    <section class="panel rounded-md overflow-hidden mb-5">
        <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
            <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Rincian Nilai Kriteria Saya</h2>
        </div>
        <div class="divide-y divider text-sm">
            @foreach ($criteria as $c)
                @php
                    $val = $myScores->get($c->id);
                    $rubrik = $val !== null
                        ? $c->subCriteria->firstWhere('nilai', (int) round((float) $val))
                        : null;
                @endphp
                <div class="px-5 py-3.5 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-display text-base font-extrabold text-[#15803d] dark:text-[#4ade80]">{{ $c->kode }}</span>
                            <span class="font-semibold">{{ $c->nama_kriteria }}</span>
                            <span class="text-[10px] font-bold text-[#7c807a] tabular">({{ number_format($c->bobot * 100, 0) }}%)</span>
                        </div>
                        <div class="text-xs text-[#636661] dark:text-[#8c968f] mt-0.5 truncate">
                            {{ $rubrik?->label ?? ($val !== null ? 'Skor tercatat' : 'Belum dinilai pengurus') }}
                        </div>
                    </div>
                    <div class="font-display text-3xl font-extrabold tabular shrink-0">
                        {{ $val !== null ? rtrim(rtrim(number_format((float) $val, 2), '0'), '.') : '—' }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Papan Peringkat Klub --}}
    <section class="panel rounded-md overflow-hidden">
        <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
            <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Klasemen Anggota</h2>
        </div>

        @if ($standings->isEmpty())
            <div class="px-5 py-10 text-center text-xs text-[#7c807a]">
                Hasil klasemen belum dipublikasikan oleh pengurus untuk periode ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold w-14">Pos</th>
                            <th class="px-5 py-2.5 font-bold">Anggota</th>
                            <th class="px-5 py-2.5 font-bold">Posisi</th>
                            <th class="px-5 py-2.5 font-bold text-right">Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($standings as $row)
                            @php $isMe = $member && $row->member_id === $member->id; @endphp
                            <tr class="{{ $isMe ? 'bg-[#f0f7f2] dark:bg-[#14261b]' : '' }}">
                                <td class="px-5 py-3 font-display text-xl font-extrabold tabular {{ $row->peringkat === 1 ? 'text-[#15803d] dark:text-[#4ade80]' : '' }}">
                                    {{ str_pad($row->peringkat, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-5 py-3">
                                    <span class="font-semibold">{{ $row->member?->nama ?? '-' }}</span>
                                    @if ($isMe)
                                        <span class="ml-1.5 text-[10px] font-bold uppercase px-1.5 py-0.5 bg-[#15803d] text-white rounded-sm">Saya</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                                    {{ $row->member?->posisi ?? '-' }}
                                </td>
                                <td class="px-5 py-3 text-right font-display text-xl font-bold tabular">
                                    {{ number_format($row->total_nilai, 4) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
