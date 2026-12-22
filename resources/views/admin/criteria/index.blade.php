@extends('layouts.admin')

@section('title', 'Kriteria & Bobot')
@section('page-title', 'Kriteria & Bobot')
@section('page-subtitle', 'Atur aspek penilaian dan persentase bobotnya. Total bobot untuk masing-masing posisi harus 100%.')

@section('content')
    {{-- Category Underline Tabs --}}
    <div class="flex items-center gap-6 border-b divider mb-5 text-sm font-bold">
        <a href="{{ route('admin.criteria.index', ['kategori' => 'pemain']) }}"
           class="pb-3 border-b-2 transition {{ $kategori === 'pemain' ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
            Pemain
            <span class="ml-1 text-xs font-mono tabular {{ abs($pemainWeight - 100) < 0.01 ? 'text-[#15803d] dark:text-[#4ade80]' : 'text-red-600' }}">{{ $pemainWeight }}%</span>
        </a>
        <a href="{{ route('admin.criteria.index', ['kategori' => 'kiper']) }}"
           class="pb-3 border-b-2 transition {{ $kategori === 'kiper' ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
            Kiper
            <span class="ml-1 text-xs font-mono tabular {{ abs($kiperWeight - 100) < 0.01 ? 'text-[#15803d] dark:text-[#4ade80]' : 'text-red-600' }}">{{ $kiperWeight }}%</span>
        </a>
    </div>

    <section class="panel rounded-md overflow-hidden mb-6">
        <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">
                Aspek Penilaian {{ ucfirst($kategori) }}
            </h2>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider">
                <span class="text-[#636661] dark:text-[#8c968f]">Total Bobot:</span>
                <span id="totalWeightBadge" class="px-2.5 py-0.5 rounded-sm tabular {{ abs($totalPersen - 100) < 0.01 ? 'bg-[#15803d] text-white' : 'bg-red-600 text-white' }}">
                    {{ $totalPersen }}%
                </span>
            </div>
        </div>

        <form action="{{ route('admin.criteria.weights') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="kategori" value="{{ $kategori }}">

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">Nama Aspek</th>
                            <th class="px-5 py-2.5 font-bold w-60">Aturan Nilai</th>
                            <th class="px-5 py-2.5 font-bold w-32">Bobot (%)</th>
                            <th class="px-5 py-2.5 font-bold">Sumber Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($criteria as $i => $c)
                            <tr>
                                <td class="px-5 py-3">
                                    <input type="hidden" name="items[{{ $i }}][id]" value="{{ $c->id }}">
                                    <div class="flex items-center gap-2">
                                        <input type="text" name="items[{{ $i }}][nama_kriteria]" value="{{ old("items.$i.nama_kriteria", $c->nama_kriteria) }}" required
                                            class="field-input w-full rounded-md px-3 py-1.5 text-sm font-semibold">
                                        <span class="text-[10px] font-mono text-[#7c807a] shrink-0">{{ $c->kode }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <select name="items[{{ $i }}][jenis]" class="field-input w-full rounded-md px-2.5 py-1.5 text-xs font-medium">
                                        <option value="benefit" @selected(old("items.$i.jenis", $c->jenis) === 'benefit')>Makin tinggi makin baik</option>
                                        <option value="cost" @selected(old("items.$i.jenis", $c->jenis) === 'cost')>Makin rendah makin baik</option>
                                    </select>
                                </td>
                                <td class="px-5 py-3">
                                    <input type="number" step="0.01" min="1" max="100"
                                        name="items[{{ $i }}][bobot_persen]"
                                        value="{{ old("items.$i.bobot_persen", round($c->bobot * 100, 2)) }}"
                                        oninput="recalcTotalWeight()"
                                        required
                                        class="weight-input field-input w-full rounded-md px-3 py-1.5 text-sm text-right font-bold tabular">
                                </td>
                                <td class="px-5 py-3 text-xs text-[#636661] dark:text-[#8c968f]">
                                    {{ $c->is_auto_attendance ? 'Otomatis dari Absensi QR' : 'Penilaian Pelatih (1–5)' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t divider bg-[#fafaf8] dark:bg-[#19201c] flex justify-end">
                <button type="submit" class="btn-pitch rounded-md font-semibold px-5 py-2 text-sm transition cursor-pointer">
                    Simpan Bobot {{ ucfirst($kategori) }}
                </button>
            </div>
        </form>
    </section>

    {{-- Panduan / Rubrik Indikator (Bisa diedit) --}}
    <details class="panel rounded-md overflow-hidden">
        <summary class="px-5 py-4 bg-[#fafaf8] dark:bg-[#19201c] cursor-pointer flex items-center justify-between gap-3 select-none list-none hover:bg-[#f2f2ee] dark:hover:bg-[#1f2823]">
            <div>
                <div class="font-display text-base font-extrabold uppercase tracking-wide">Edit Panduan Keterangan Skor (1–5)</div>
                <p class="text-[11px] text-[#636661] dark:text-[#8c968f]">Sesuaikan deskripsi tiap angka skor agar pelatih punya patokan yang jelas.</p>
            </div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#15803d] dark:text-[#4ade80] shrink-0">Buka / Tutup</span>
        </summary>
        <div class="p-5 border-t divider grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach ($criteria as $c)
                <section class="border divider rounded-md overflow-hidden">
                    <div class="px-4 py-2.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex items-center justify-between">
                        <h3 class="text-sm font-bold">{{ $c->nama_kriteria }}</h3>
                        <span class="text-[10px] font-mono text-[#7c807a]">{{ $c->kode }}</span>
                    </div>
                    <form action="{{ route('admin.criteria.sub', $c) }}" method="POST" class="p-4 space-y-2">
                        @csrf
                        @method('PUT')
                        @foreach ($c->subCriteria as $idx => $sub)
                            @php $estPct = round(($sub->nilai / 5) * ($c->bobot * 100), 1); @endphp
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-sm border divider font-display font-bold text-sm flex items-center justify-center shrink-0 tabular">
                                    {{ $sub->nilai }}
                                </span>
                                <input type="hidden" name="rubrik[{{ $idx }}][id]" value="{{ $sub->id }}">
                                <input type="text" name="rubrik[{{ $idx }}][label]" value="{{ $sub->label }}" required
                                    class="field-input w-full rounded-md px-3 py-1.5 text-xs">
                                <span class="w-12 text-right font-mono font-bold text-[11px] text-[#15803d] dark:text-[#4ade80] shrink-0 tabular" title="Sumbangan jika nilai tertinggi kelompok = 5">
                                    {{ rtrim(rtrim(number_format($estPct, 1), '0'), '.') }}%
                                </span>
                            </div>
                        @endforeach
                        <div class="pt-2 flex justify-end">
                            <button type="submit" class="btn-ink rounded-md px-3.5 py-1.5 text-xs font-semibold cursor-pointer">
                                Simpan Keterangan
                            </button>
                        </div>
                    </form>
                </section>
            @endforeach
        </div>
    </details>

    <script>
        function recalcTotalWeight() {
            const inputs = document.querySelectorAll('.weight-input');
            let sum = 0;
            inputs.forEach(el => {
                sum += parseFloat(el.value || 0);
            });
            const badge = document.getElementById('totalWeightBadge');
            badge.textContent = sum.toFixed(2).replace(/\.00$/, '') + '%';
            badge.className = Math.abs(sum - 100) < 0.01
                ? 'px-2.5 py-0.5 rounded-sm tabular bg-[#15803d] text-white'
                : 'px-2.5 py-0.5 rounded-sm tabular bg-red-600 text-white';
        }
    </script>
@endsection
