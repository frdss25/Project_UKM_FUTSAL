@extends('layouts.admin')

@section('title', 'Input Penilaian')
@section('page-title', 'Input Penilaian')
@section('page-subtitle', 'Sinkronkan kehadiran QR ke C1 dan lengkapi skor kriteria lainnya menggunakan rubrik 1–5.')

@section('content')
    {{-- Period Switcher & Sync Bar --}}
    <div class="panel rounded-md p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('admin.assessments.index') }}" method="GET" class="flex items-center gap-2.5">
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
                <form action="{{ route('admin.assessments.sync') }}" method="POST">
                    @csrf
                    <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">
                    <button type="submit" class="btn-ink rounded-md px-4 py-2 text-xs font-semibold cursor-pointer">
                        Sinkronkan Kehadiran QR ke C1
                    </button>
                </form>

                <a href="{{ route('admin.saw.index', ['period_id' => $selectedPeriod->id]) }}"
                   class="px-4 py-2 rounded-md border divider text-xs font-semibold hover:border-[#15803d] transition">
                    Lihat Hasil SAW →
                </a>
            </div>
        @endif
    </div>

    @if (! $selectedPeriod)
        <div class="panel rounded-md p-10 text-center text-sm text-[#636661]">
            Belum ada periode penilaian. Tambahkan di menu Periode terlebih dahulu.
        </div>
    @elseif ($members->isEmpty())
        <div class="panel rounded-md p-10 text-center text-sm text-[#636661]">
            Belum ada anggota aktif untuk dinilai.
        </div>
    @else
        {{-- Assessment Matrix Form --}}
        <section class="panel rounded-md overflow-hidden mb-5">
            <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">
                    Matriks Penilaian ({{ $members->count() }} Anggota)
                </h2>
                <span class="text-xs text-[#636661] dark:text-[#8c968f] tabular">
                    Total sesi latihan periode ini: <strong>{{ $totalLatihan }}</strong>
                </span>
            </div>

            <form action="{{ route('admin.assessments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="period_id" value="{{ $selectedPeriod->id }}">

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                            <tr>
                                <th class="px-4 py-3 font-bold sticky left-0 bg-white dark:bg-[#151a17]">Anggota</th>
                                @foreach ($criteria as $c)
                                    <th class="px-3 py-3 font-bold min-w-[140px]">
                                        <span class="text-[#15803d] dark:text-[#4ade80]">{{ $c->kode }}</span>
                                        <span class="font-normal normal-case tracking-normal ml-1">({{ number_format($c->bobot * 100, 0) }}%)</span>
                                        <div class="text-[10px] font-medium normal-case tracking-normal text-[#7c807a] truncate max-w-[150px]">
                                            {{ $c->nama_kriteria }}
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
                                        <div class="text-[11px] font-mono text-[#7c807a] tabular">
                                            {{ $m->nim }} · Hadir {{ $stat['hadir'] }}/{{ $stat['total'] }} ({{ $stat['percent'] }}%)
                                        </div>
                                    </td>
                                    @foreach ($criteria as $c)
                                        @php
                                            $currentVal = isset($assessments[$m->id][$c->id]) ? (float) $assessments[$m->id][$c->id] : 3;
                                        @endphp
                                        <td class="px-3 py-3">
                                            @if ($c->subCriteria->isNotEmpty())
                                                <select name="scores[{{ $m->id }}][{{ $c->id }}]"
                                                        class="field-input w-full rounded-md px-2 py-1.5 text-xs tabular">
                                                    @foreach ($c->subCriteria as $sub)
                                                        <option value="{{ $sub->nilai }}" @selected((int) round($currentVal) === (int) $sub->nilai)>
                                                            {{ $sub->nilai }} — {{ \Illuminate\Support\Str::limit($sub->label, 28) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <input type="number" step="0.01" min="0" max="100"
                                                       name="scores[{{ $m->id }}][{{ $c->id }}]"
                                                       value="{{ $currentVal }}"
                                                       class="field-input w-full rounded-md px-2.5 py-1.5 text-xs text-right tabular">
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-[#636661] dark:text-[#8c968f]">
                        Skala rubrik 1–5 (atau sinkronisasi otomatis dari persentase hadir QR untuk C1).
                    </p>
                    <button type="submit" class="btn-pitch rounded-md font-semibold px-5 py-2.5 text-sm cursor-pointer">
                        Simpan Nilai Penilaian
                    </button>
                </div>
            </form>
        </section>
    @endif
@endsection
