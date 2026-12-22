@extends('layouts.admin')

@section('title', 'Sesi & QR Absensi')
@section('page-title', 'Sesi & QR Absensi')
@section('page-subtitle', 'Buat sesi latihan atau kegiatan, lalu tampilkan QR Code dinamis untuk presensi anggota.')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Create Session Form --}}
        <section class="panel rounded-md p-5 h-fit">
            <h2 class="font-display text-lg font-extrabold uppercase tracking-wide pb-3 mb-4 border-b divider">Buat Sesi Baru</h2>

            @if ($periods->isEmpty())
                <p class="text-sm text-[#636661]">
                    Tambahkan periode penilaian terlebih dahulu di menu
                    <a href="{{ route('admin.periods.index') }}" class="text-[#15803d] font-semibold underline">Periode</a>.
                </p>
            @else
                <form action="{{ route('admin.sessions.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Periode</label>
                        <select name="period_id" required class="field-input w-full rounded-md px-3 py-2 text-sm">
                            @foreach ($periods as $p)
                                <option value="{{ $p->id }}" @selected($activePeriod?->id === $p->id)>
                                    {{ $p->nama_periode }}{{ $p->is_active ? ' (Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Judul Sesi</label>
                        <input type="text" name="judul_sesi" value="{{ old('judul_sesi') }}" required placeholder="Contoh: Latihan Rutin #1"
                            class="field-input w-full rounded-md px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Jenis Sesi</label>
                        <select name="jenis" required class="field-input w-full rounded-md px-3 py-2 text-sm">
                            <option value="latihan" @selected(old('jenis') === 'latihan')>Latihan Rutin (Kedisiplinan)</option>
                            <option value="kegiatan" @selected(old('jenis') === 'kegiatan')>Kegiatan UKM (Kedisiplinan)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required
                            class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Mulai</label>
                            <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', '16:00') }}" required
                                class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Selesai</label>
                            <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', '18:00') }}" required
                                class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                        </div>
                    </div>
                    <button type="submit" class="btn-pitch w-full rounded-md font-semibold py-2.5 text-sm transition cursor-pointer">
                        Buat Sesi & Generate QR
                    </button>
                </form>
            @endif
        </section>

        {{-- Sessions Table --}}
        <section class="lg:col-span-2 panel rounded-md overflow-hidden h-fit">
            <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex items-center justify-between">
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Daftar Sesi ({{ $sessions->total() }})</h2>
                <span class="text-xs text-[#636661] dark:text-[#8c968f] tabular">{{ $totalActiveMembers }} anggota aktif</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">Sesi</th>
                            <th class="px-5 py-2.5 font-bold">Jadwal</th>
                            <th class="px-5 py-2.5 font-bold">Hadir</th>
                            <th class="px-5 py-2.5 font-bold">Status</th>
                            <th class="px-5 py-2.5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @forelse ($sessions as $s)
                            <tr class="hover:bg-[#fafaf8] dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-3">
                                    <div class="font-semibold">{{ $s->judul_sesi }}</div>
                                    <div class="text-[11px] uppercase font-bold tracking-wider text-[#636661] dark:text-[#8c968f]">
                                        {{ $s->jenis === 'latihan' ? 'Latihan Rutin' : 'Kegiatan UKM' }}
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-xs text-[#636661] dark:text-[#8c968f] whitespace-nowrap tabular">
                                    <div>{{ $s->tanggal->format('d/m/Y') }}</div>
                                    <div>{{ substr($s->waktu_mulai, 0, 5) }} – {{ substr($s->waktu_selesai, 0, 5) }}</div>
                                </td>
                                <td class="px-5 py-3 font-display text-xl font-bold tabular whitespace-nowrap">
                                    {{ $s->hadir_count }}<span class="text-sm text-[#7c807a] font-sans font-medium">/{{ $s->eligible_count }}</span>
                                </td>
                                <td class="px-5 py-3">
                                    @if ($s->status === 'buka')
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-[#15803d] text-white rounded-sm">Buka</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider border divider text-[#636661] rounded-sm">Tutup</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap text-xs font-semibold space-x-2">
                                    <a href="{{ route('admin.sessions.show', $s) }}" class="text-[#15803d] dark:text-[#4ade80] hover:underline">
                                        Buka QR
                                    </a>
                                    <form action="{{ route('admin.sessions.toggle', $s) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-[#4b4f4a] dark:text-[#aeb6b0] hover:underline cursor-pointer">
                                            {{ $s->status === 'buka' ? 'Tutup' : 'Buka' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-[#636661]">
                                    Belum ada sesi latihan. Buat sesi baru di panel kiri.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($sessions->hasPages())
                <div class="px-5 py-3.5 border-t divider">
                    {{ $sessions->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
