@extends('layouts.admin')

@section('title', 'Anggota')
@section('page-title', 'Skuad Anggota')
@section('page-subtitle', 'Data anggota sekaligus akun login untuk melakukan absensi QR.')

@section('content')
    {{-- Import Excel / CSV Panel --}}
    <section class="panel rounded-md p-5 mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Import Data Excel / CSV</h2>
                <p class="text-xs text-[#636661] dark:text-[#8c968f] mt-0.5">
                    Unggah file <strong>.xlsx</strong> atau <strong>.csv</strong> (kolom wajib: <code>nim</code>, <code>nama</code>; opsional: <code>angkatan</code>, <code>posisi</code>, <code>no_hp</code>, <code>tanggal_gabung</code>).
                    Password login awal otomatis sama dengan <strong>NIM masing-masing</strong>.
                </p>
            </div>
            <a href="{{ route('admin.members.template') }}"
               class="px-3.5 py-2 rounded-md border divider text-xs font-semibold hover:border-[#15803d] transition whitespace-nowrap w-fit">
                Unduh Template Excel (.xlsx)
            </a>
        </div>

        <form action="{{ route('admin.members.import') }}" method="POST" enctype="multipart/form-data"
              class="mt-4 pt-4 border-t divider flex flex-col sm:flex-row sm:items-center gap-3">
            @csrf
            <input type="file" name="file" accept=".xlsx,.csv,.txt" required
                class="field-input flex-1 rounded-md px-3 py-2 text-xs file:mr-3 file:py-1 file:px-3 file:rounded-sm file:border-0 file:bg-[#111312] file:text-white file:text-xs file:font-semibold file:cursor-pointer">
            <button type="submit" class="btn-pitch px-5 py-2.5 rounded-md text-xs font-semibold uppercase tracking-wider cursor-pointer shrink-0">
                Import Anggota
            </button>
        </form>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Add Member --}}
        <section class="panel rounded-md p-5 h-fit">
            <h2 class="font-display text-lg font-extrabold uppercase tracking-wide pb-3 mb-4 border-b divider">Tambah Anggota</h2>
            <form action="{{ route('admin.members.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">NIM (Username)</label>
                    <input type="text" name="nim" value="{{ old('nim') }}" required placeholder="234110601074"
                        class="field-input w-full rounded-md px-3 py-2 text-sm font-mono tabular">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Nama anggota"
                        class="field-input w-full rounded-md px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Angkatan</label>
                        <input type="text" name="angkatan" value="{{ old('angkatan', '2024') }}" required
                            class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Posisi</label>
                        <select name="posisi" class="field-input w-full rounded-md px-3 py-2 text-sm">
                            @foreach (['Kiper', 'Anchor', 'Flank', 'Pivot'] as $pos)
                                <option value="{{ $pos }}" @selected(old('posisi') === $pos)>{{ $pos }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Tanggal Gabung</label>
                    <input type="date" name="tanggal_gabung" value="{{ old('tanggal_gabung', now()->format('Y-m-d')) }}"
                        class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">No. HP (Opsional)</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08..."
                        class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1">Password Awal (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan = sesuai NIM"
                        class="field-input w-full rounded-md px-3 py-2 text-sm">
                </div>
                <button type="submit" class="btn-pitch w-full rounded-md font-semibold py-2.5 text-sm transition cursor-pointer">
                    Simpan Anggota
                </button>
            </form>
        </section>

        {{-- List --}}
        <section class="lg:col-span-2 panel rounded-md overflow-hidden h-fit">
            <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="font-display text-lg font-extrabold uppercase tracking-wide">Daftar ({{ $members->total() }})</h2>
                <form action="{{ route('admin.members.index') }}" method="GET" class="flex gap-2">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / NIM / posisi"
                        class="field-input rounded-md px-3 py-1.5 text-xs">
                    <button type="submit" class="btn-ink rounded-md px-3 py-1.5 text-xs font-semibold cursor-pointer">Cari</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                        <tr>
                            <th class="px-5 py-2.5 font-bold">NIM</th>
                            <th class="px-5 py-2.5 font-bold">Nama</th>
                            <th class="px-5 py-2.5 font-bold">Posisi</th>
                            <th class="px-5 py-2.5 font-bold">Status</th>
                            <th class="px-5 py-2.5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divider">
                        @forelse ($members as $member)
                            <tr class="hover:bg-[#fafaf8] dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-3 font-mono text-xs text-[#636661] dark:text-[#8c968f] tabular">{{ $member->nim }}</td>
                                <td class="px-5 py-3">
                                    <div class="font-semibold">{{ $member->nama }}</div>
                                    <div class="text-[11px] text-[#7c807a] tabular">Angkatan {{ $member->angkatan }} · Gabung {{ $member->tanggal_gabung ? $member->tanggal_gabung->format('d/m/Y') : '-' }}</div>
                                </td>
                                <td class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-[#4b4f4a] dark:text-[#aeb6b0]">
                                    {{ $member->posisi }}
                                </td>
                                <td class="px-5 py-3">
                                    @if ($member->status === 'aktif')
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-[#15803d] text-white rounded-sm">Aktif</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider border divider text-[#636661] rounded-sm">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap text-xs font-semibold">
                                    <button type="button" onclick='openEditModal(@json($member))' class="text-[#15803d] dark:text-[#4ade80] hover:underline cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Hapus anggota dan akun loginnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 dark:text-red-400 hover:underline cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-[#636661]">Data tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($members->hasPages())
                <div class="px-5 py-3.5 border-t divider">
                    {{ $members->links() }}
                </div>
            @endif
        </section>
    </div>

    {{-- Edit Modal --}}
    <div id="editModal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="panel rounded-md max-w-md w-full p-6">
            <div class="flex items-center justify-between pb-3 mb-4 border-b divider">
                <h3 class="font-display text-lg font-extrabold uppercase tracking-wide">Edit Anggota</h3>
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="text-[#636661] hover:text-black dark:hover:text-white cursor-pointer">✕</button>
            </div>
            <form id="editForm" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] mb-1">NIM</label>
                    <input id="edit_nim" type="text" name="nim" required class="field-input w-full rounded-md px-3 py-2 text-sm font-mono">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] mb-1">Nama Lengkap</label>
                    <input id="edit_nama" type="text" name="nama" required class="field-input w-full rounded-md px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] mb-1">Angkatan</label>
                        <input id="edit_angkatan" type="text" name="angkatan" required class="field-input w-full rounded-md px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] mb-1">Posisi</label>
                        <select id="edit_posisi" name="posisi" class="field-input w-full rounded-md px-3 py-2 text-sm">
                            @foreach (['Kiper', 'Anchor', 'Flank', 'Pivot'] as $pos)
                                <option value="{{ $pos }}">{{ $pos }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] mb-1">No. HP</label>
                        <input id="edit_no_hp" type="text" name="no_hp" class="field-input w-full rounded-md px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] mb-1">Status</label>
                        <select id="edit_status" name="status" class="field-input w-full rounded-md px-3 py-2 text-sm">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] mb-1">Tanggal Gabung</label>
                    <input id="edit_tanggal_gabung" type="date" name="tanggal_gabung" class="field-input w-full rounded-md px-3 py-2 text-sm tabular">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] mb-1">Reset Password (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tetap" class="field-input w-full rounded-md px-3 py-2 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="px-4 py-2 rounded-md border divider text-xs font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="btn-pitch px-4 py-2 rounded-md text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(member) {
            document.getElementById('editForm').action = '/admin/members/' + member.id;
            document.getElementById('edit_nim').value = member.nim;
            document.getElementById('edit_nama').value = member.nama;
            document.getElementById('edit_angkatan').value = member.angkatan;
            document.getElementById('edit_posisi').value = member.posisi;
            document.getElementById('edit_no_hp').value = member.no_hp ?? '';
            document.getElementById('edit_status').value = member.status;
            document.getElementById('edit_tanggal_gabung').value = member.tanggal_gabung ? String(member.tanggal_gabung).slice(0, 10) : '';
            document.getElementById('editModal').classList.remove('hidden');
        }
    </script>
@endsection
