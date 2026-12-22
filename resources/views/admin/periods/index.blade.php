@extends('layouts.admin')

@section('title', 'Periode')
@section('page-title', 'Periode Penilaian')
@section('page-subtitle', 'Kelola rentang semester untuk pencatatan absensi dan perhitungan skor anggota.')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form --}}
        <section class="panel rounded-md p-5 h-fit">
            <h2 class="font-display text-lg font-extrabold uppercase tracking-wide pb-3 mb-4 border-b divider">Tambah Periode</h2>
            <form action="{{ route('admin.periods.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1.5">Nama Periode</label>
                    <input type="text" name="nama_periode" required placeholder="Semester Genap 2026/2027"
                        class="field-input w-full rounded-md px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1.5">Mulai</label>
                    <input type="date" name="tanggal_mulai" required class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1.5">Selesai</label>
                    <input type="date" name="tanggal_selesai" required class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                </div>
                <button type="submit" class="btn-pitch w-full rounded-md font-semibold py-2.5 text-sm transition cursor-pointer">
                    Simpan Periode
                </button>
            </form>
        </section>

        {{-- Table --}}
        <section class="lg:col-span-2 panel rounded-md overflow-hidden h-fit">
            <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Daftar Periode</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">Periode</th>
                            <th class="px-5 py-2.5 font-bold">Jadwal</th>
                            <th class="px-5 py-2.5 font-bold">Status</th>
                            <th class="px-5 py-2.5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @forelse ($periods as $period)
                            <tr class="hover:bg-[#fafaf8] dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-3 font-semibold">{{ $period->nama_periode }}</td>
                                <td class="px-5 py-3 text-xs text-[#636661] dark:text-[#8c968f] whitespace-nowrap tabular">
                                    {{ $period->tanggal_mulai->format('d/m/Y') }} – {{ $period->tanggal_selesai->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-3">
                                    @if ($period->is_active)
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-[#15803d] text-white rounded-sm">Aktif</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider border divider text-[#636661] rounded-sm">Arsip</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap text-xs font-semibold">
                                    @if (! $period->is_active)
                                        <form action="{{ route('admin.periods.activate', $period) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-[#15803d] dark:text-[#4ade80] hover:underline cursor-pointer">Aktifkan</button>
                                        </form>
                                        <form action="{{ route('admin.periods.destroy', $period) }}" method="POST" class="inline" onsubmit="return confirm('Hapus periode ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 dark:text-red-400 hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    @else
                                        <span class="text-[#8c918b] font-normal">Berjalan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-[#636661]">Belum ada periode.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
