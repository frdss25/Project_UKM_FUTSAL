@extends('layouts.admin')

@section('title', 'Kriteria & Bobot')
@section('page-title', 'Kriteria & Bobot')
@section('page-subtitle', 'Total bobot harus 100%. Angka dapat diubah kapan saja sesuai hasil wawancara pengurus.')

@section('content')
    <section class="panel rounded-md overflow-hidden mb-6">
        <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Komposisi Bobot</h2>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider">
                <span class="text-[#636661] dark:text-[#8c968f]">Total:</span>
                <span id="totalWeightBadge" class="px-2.5 py-0.5 rounded-sm tabular {{ abs($totalPersen - 100) < 0.01 ? 'bg-[#15803d] text-white' : 'bg-red-600 text-white' }}">
                    {{ $totalPersen }}%
                </span>
            </div>
        </div>

        <form action="{{ route('admin.criteria.weights') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold w-20">Kode</th>
                            <th class="px-5 py-2.5 font-bold">Kriteria</th>
                            <th class="px-5 py-2.5 font-bold w-32">Tipe</th>
                            <th class="px-5 py-2.5 font-bold w-32">Bobot (%)</th>
                            <th class="px-5 py-2.5 font-bold">Sumber</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @foreach ($criteria as $i => $c)
                            <tr>
                                <td class="px-5 py-3 font-display text-xl font-extrabold text-[#15803d] dark:text-[#4ade80]">
                                    {{ $c->kode }}
                                    <input type="hidden" name="items[{{ $i }}][id]" value="{{ $c->id }}">
                                </td>
                                <td class="px-5 py-3">
                                    <input type="text" name="items[{{ $i }}][nama_kriteria]" value="{{ old("items.$i.nama_kriteria", $c->nama_kriteria) }}" required
                                        class="field-input w-full rounded-md px-3 py-1.5 text-sm">
                                </td>
                                <td class="px-5 py-3">
                                    <select name="items[{{ $i }}][jenis]" class="field-input w-full rounded-md px-2.5 py-1.5 text-sm">
                                        <option value="benefit" @selected(old("items.$i.jenis", $c->jenis) === 'benefit')>Benefit</option>
                                        <option value="cost" @selected(old("items.$i.jenis", $c->jenis) === 'cost')>Cost</option>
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
                                    {{ $c->is_auto_attendance ? 'Otomatis QR Absensi' : 'Rubrik Pengurus' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t divider bg-[#fafaf8] dark:bg-[#19201c] flex justify-end">
                <button type="submit" class="btn-pitch rounded-md font-semibold px-5 py-2 text-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>

    {{-- Rubrik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach ($criteria as $c)
            <section class="panel rounded-md overflow-hidden">
                <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex items-center gap-2.5">
                    <span class="font-display text-base font-extrabold text-[#15803d] dark:text-[#4ade80]">{{ $c->kode }}</span>
                    <h3 class="text-sm font-bold">{{ $c->nama_kriteria }}</h3>
                </div>
                <form action="{{ route('admin.criteria.sub', $c) }}" method="POST" class="p-4 space-y-2">
                    @csrf
                    @method('PUT')
                    @foreach ($c->subCriteria as $idx => $sub)
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-sm border divider font-display font-bold text-sm flex items-center justify-center shrink-0 tabular">
                                {{ $sub->nilai }}
                            </span>
                            <input type="hidden" name="rubrik[{{ $idx }}][id]" value="{{ $sub->id }}">
                            <input type="text" name="rubrik[{{ $idx }}][label]" value="{{ $sub->label }}" required
                                class="field-input w-full rounded-md px-3 py-1.5 text-xs">
                        </div>
                    @endforeach
                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="btn-ink rounded-md px-3.5 py-1.5 text-xs font-semibold cursor-pointer">
                            Update {{ $c->kode }}
                        </button>
                    </div>
                </form>
            </section>
        @endforeach
    </div>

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
