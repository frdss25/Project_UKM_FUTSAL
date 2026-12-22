@extends('layouts.member')

@section('title', 'Nilai Saya')

@section('content')
    @php
        $scaleLabels = [1 => 'Sangat Kurang', 2 => 'Kurang', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat Baik'];
        $predikat = function (float $vi): array {
            $s = $vi * 100;
            if ($s >= 85) return ['label' => 'Sangat Baik', 'class' => 'text-[#15803d] dark:text-[#4ade80]'];
            if ($s >= 70) return ['label' => 'Baik', 'class' => 'text-[#15803d] dark:text-[#4ade80]'];
            if ($s >= 55) return ['label' => 'Cukup', 'class' => 'text-amber-700 dark:text-amber-300'];
            return ['label' => 'Perlu Pembinaan', 'class' => 'text-red-700 dark:text-red-300'];
        };
    @endphp

    <div class="mb-5 flex flex-wrap items-end justify-between gap-2">
        <div>
            <h1 class="font-display text-3xl font-extrabold uppercase tracking-tight leading-none">Nilai Saya</h1>
            <p class="text-xs text-[#636661] dark:text-[#8c968f] mt-1">
                {{ $activePeriod?->nama_periode ?? 'Belum ada periode aktif' }}
            </p>
        </div>
        <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-[#111312] dark:bg-[#f1f3f1] text-white dark:text-[#111312] rounded-sm">
            {{ ucfirst($kategori) }}
        </span>
    </div>

    {{-- Personal Summary Strip (No Rank / No Other Members Shown) --}}
    <section class="panel rounded-md overflow-hidden mb-5">
        <div class="grid grid-cols-2 divide-x divider">
            <div class="p-4 sm:p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Skor Akhir</p>
                <p class="font-display text-4xl sm:text-5xl font-extrabold leading-none tabular mt-1.5">
                    {{ $myResult ? number_format($myResult->total_nilai * 100, 1) : '—' }}<span class="text-lg text-[#7c807a] font-sans font-medium">{{ $myResult ? '/100' : '' }}</span>
                </p>
            </div>
            <div class="p-4 sm:p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Predikat</p>
                @if ($myResult)
                    @php $p = $predikat($myResult->total_nilai); @endphp
                    <p class="font-display text-3xl sm:text-4xl font-extrabold uppercase leading-none mt-2 {{ $p['class'] }}">
                        {{ $p['label'] }}
                    </p>
                @else
                    <p class="font-display text-4xl sm:text-5xl font-extrabold leading-none mt-1.5">—</p>
                    <p class="text-[11px] text-[#7c807a] mt-1">Belum dipublikasikan</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Rincian Nilai Per Aspek --}}
    <section class="panel rounded-md overflow-hidden mb-5">
        <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
            <h2 class="font-display text-base font-extrabold uppercase tracking-wide">
                Rincian Penilaian {{ ucfirst($kategori) }}
            </h2>
        </div>
        <div class="divide-y divider text-sm">
            @foreach ($criteria as $c)
                @php
                    $val = $myScores->get($c->id);
                    $intVal = $val !== null ? (int) round((float) $val) : null;
                    $rubrik = $intVal !== null ? $c->subCriteria->firstWhere('nilai', $intVal) : null;
                @endphp
                <div class="px-5 py-3.5 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold">{{ $c->nama_kriteria }}</span>
                            <span class="text-[11px] text-[#7c807a] tabular">({{ number_format($c->bobot * 100, 0) }}%)</span>
                        </div>
                        <div class="text-xs text-[#636661] dark:text-[#8c968f] mt-0.5 truncate">
                            {{ $rubrik?->label ?? ($val !== null ? 'Skor tercatat' : 'Belum dinilai pelatih') }}
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="font-display text-2xl font-extrabold tabular leading-none">
                            {{ $intVal !== null ? $intVal : '—' }}<span class="text-xs text-[#7c807a] font-sans font-normal">{{ $intVal !== null ? '/5' : '' }}</span>
                        </div>
                        @if ($intVal !== null && isset($scaleLabels[$intVal]))
                            <div class="text-[10px] font-semibold text-[#15803d] dark:text-[#4ade80] mt-0.5 tabular">
                                {{ $scaleLabels[$intVal] }}
                                @if (isset($myContributions[$c->id]))
                                    · +{{ number_format($myContributions[$c->id] * 100, 1) }}%
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="border-l-2 border-[#15803d] pl-3.5 text-xs text-[#636661] dark:text-[#8c968f] leading-relaxed">
        Hasil penilaian bersifat pribadi dan hanya menampilkan evaluasi milik Anda. Peringkat keseluruhan hanya dapat dilihat oleh pengurus dan pelatih untuk keperluan evaluasi serta seleksi tim.
    </div>
@endsection
