@extends('layouts.admin')

@section('title', $session->judul_sesi)
@section('page-title', $session->judul_sesi)
@section('page-subtitle', ($session->jenis === 'latihan' ? 'Latihan Rutin (C1)' : 'Kegiatan UKM (C2)') . ' · ' . $session->tanggal->format('d/m/Y') . ' · ' . substr($session->waktu_mulai, 0, 5) . '–' . substr($session->waktu_selesai, 0, 5))

@section('content')
    {{-- Action Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <a href="{{ route('admin.sessions.index') }}" class="text-xs font-semibold text-[#636661] dark:text-[#8c968f] hover:text-[#111312] dark:hover:text-white">
            ← Kembali ke Daftar Sesi
        </a>

        <div class="flex items-center gap-2">
            <form action="{{ route('admin.sessions.toggle', $session) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-3.5 py-2 rounded-md text-xs font-semibold cursor-pointer {{ $session->status === 'buka' ? 'btn-ink' : 'btn-pitch' }}">
                    {{ $session->status === 'buka' ? 'Tutup Sesi Absensi' : 'Buka Kembali Sesi' }}
                </button>
            </form>

            <form action="{{ route('admin.sessions.destroy', $session) }}" method="POST" onsubmit="return confirm('Hapus sesi ini beserta seluruh data presensinya?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 rounded-md border divider text-xs font-semibold text-red-600 dark:text-red-400 hover:border-red-600 cursor-pointer">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Left: Dynamic QR Panel --}}
        <section class="lg:col-span-5 panel rounded-md overflow-hidden h-fit">
            <div class="px-5 py-3.5 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex items-center justify-between">
                <span class="font-display text-lg font-extrabold uppercase tracking-wide">QR Presensi</span>
                @if ($session->status === 'buka')
                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-[#15803d] text-white rounded-sm">Aktif</span>
                @else
                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-red-600 text-white rounded-sm">Ditutup</span>
                @endif
            </div>

            <div class="p-6 flex flex-col items-center text-center">
                @if ($session->status === 'buka')
                    {{-- White high-contrast pad so camera scans easily even in dark mode --}}
                    <div class="bg-white p-4 border border-[#e0e0da] rounded-sm mb-4">
                        <div id="qrcode" class="w-[220px] h-[220px] flex items-center justify-center"></div>
                    </div>

                    <div class="w-full max-w-[260px] mb-4">
                        <div class="flex items-center justify-between text-[11px] font-semibold text-[#636661] dark:text-[#8c968f] mb-1.5 tabular">
                            <span id="autoStatusLabel">Auto-refresh QR</span>
                            <span id="countdownText">60s</span>
                        </div>
                        <div class="w-full h-1 bg-[#e0e0da] dark:bg-[#2a332d] overflow-hidden">
                            <div id="countdownBar" class="h-full bg-[#15803d] transition-all duration-1000 linear" style="width: 100%"></div>
                        </div>
                    </div>

                    <div class="w-full border divider rounded-md px-3 py-2 bg-[#fafaf8] dark:bg-[#0e1210] flex items-center justify-between gap-2 mb-4">
                        <code id="qrTokenText" class="text-xs font-mono font-bold tracking-wider truncate">{{ $session->qr_token }}</code>
                        <button type="button" onclick="copyToken()" id="copyBtn" class="text-[11px] font-bold uppercase text-[#15803d] dark:text-[#4ade80] hover:underline shrink-0 cursor-pointer">
                            Salin
                        </button>
                    </div>

                    <div class="w-full flex items-center justify-between gap-2">
                        <label class="inline-flex items-center gap-2 text-xs text-[#636661] dark:text-[#8c968f] cursor-pointer select-none">
                            <input type="checkbox" id="autoRefreshToggle" checked class="accent-[#15803d]">
                            <span>Refresh tiap 60 dtk</span>
                        </label>
                        <button type="button" onclick="refreshQrNow()" class="btn-pitch px-3.5 py-2 rounded-md text-xs font-semibold cursor-pointer">
                            Perbarui QR
                        </button>
                    </div>
                    <p id="lastRefreshText" class="text-[11px] text-[#7c807a] mt-3 tabular">
                        Token diperbarui pukul {{ now()->format('H:i:s') }}
                    </p>
                @else
                    <div class="py-12 px-4">
                        <p class="font-display text-2xl font-extrabold uppercase text-[#636661]">Sesi Ditutup</p>
                        <p class="text-xs text-[#7c807a] mt-1">
                            QR Code dinonaktifkan sehingga anggota tidak bisa melakukan scan. Klik "Buka Kembali Sesi" jika ingin melanjutkan presensi.
                        </p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Right: Live Attendance & Manual Fallback --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Counter Strip --}}
            <section class="panel rounded-md overflow-hidden">
                <div class="grid grid-cols-3 divide-x divider">
                    <div class="p-4">
                        <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Hadir</span>
                        <div id="hadirCount" class="font-display text-4xl font-extrabold text-[#15803d] dark:text-[#4ade80] tabular leading-none mt-1">
                            {{ $hadirCount }}
                        </div>
                    </div>
                    <div class="p-4">
                        <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Izin</span>
                        <div id="izinCount" class="font-display text-4xl font-extrabold tabular leading-none mt-1">
                            {{ $izinCount }}
                        </div>
                    </div>
                    <div class="p-4">
                        <span class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f]">Total Aktif</span>
                        <div class="font-display text-4xl font-extrabold tabular leading-none mt-1">
                            {{ $members->count() }}
                        </div>
                    </div>
                </div>
            </section>

            {{-- Manual Fallback Form --}}
            <section class="panel rounded-md p-5">
                <h2 class="font-display text-base font-extrabold uppercase tracking-wide mb-3">Input / Koreksi Manual</h2>
                <form action="{{ route('admin.sessions.manual', $session) }}" method="POST" class="flex flex-col sm:flex-row gap-2.5">
                    @csrf
                    <select name="member_id" required class="field-input flex-1 rounded-md px-3 py-2 text-sm">
                        <option value="">Pilih anggota...</option>
                        @foreach ($members as $m)
                            <option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->nim }})</option>
                        @endforeach
                    </select>
                    <select name="status" required class="field-input sm:w-32 rounded-md px-3 py-2 text-sm">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="alfa">Alfa</option>
                    </select>
                    <button type="submit" class="btn-ink rounded-md px-4 py-2 text-xs font-semibold cursor-pointer shrink-0">
                        Simpan
                    </button>
                </form>
                <p class="text-[11px] text-[#7c807a] mt-2">
                    Digunakan jika ada anggota yang mengalami kendala perangkat saat latihan atau mengajukan izin.
                </p>
            </section>

            {{-- Live Attendance Table --}}
            <section class="panel rounded-md overflow-hidden">
                <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex items-center justify-between">
                    <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Rekap Kehadiran</h2>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#15803d] dark:text-[#4ade80]">
                        Live · 5 dtk
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b divider text-[11px] uppercase tracking-wider text-[#636661] dark:text-[#8c968f]">
                            <tr>
                                <th class="px-5 py-2.5 font-bold">Anggota</th>
                                <th class="px-5 py-2.5 font-bold">Status</th>
                                <th class="px-5 py-2.5 font-bold">Metode</th>
                                <th class="px-5 py-2.5 font-bold text-right">Waktu</th>
                            </tr>
                        </thead>
                        <tbody id="attendeesBody" class="divide-y divider">
                            @forelse ($attendances as $att)
                                <tr>
                                    <td class="px-5 py-2.5">
                                        <div class="font-semibold">{{ $att->member?->nama ?? '-' }}</div>
                                        <div class="text-[11px] font-mono text-[#7c807a] tabular">{{ $att->member?->nim ?? '-' }}</div>
                                    </td>
                                    <td class="px-5 py-2.5">
                                        @if ($att->status === 'hadir')
                                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase bg-[#15803d] text-white rounded-sm">Hadir</span>
                                        @elseif ($att->status === 'izin')
                                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase border border-amber-500 text-amber-700 dark:text-amber-300 rounded-sm">Izin</span>
                                        @else
                                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase border border-red-500 text-red-700 dark:text-red-300 rounded-sm">Alfa</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-2.5 text-xs uppercase font-bold tracking-wider text-[#636661] dark:text-[#8c968f]">
                                        {{ $att->metode }}
                                    </td>
                                    <td class="px-5 py-2.5 text-right font-mono text-xs tabular text-[#636661] dark:text-[#8c968f]">
                                        {{ $att->waktu_scan ? $att->waktu_scan->format('H:i:s') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-xs text-[#7c807a]">
                                        Belum ada anggota yang melakukan presensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        const isSessionOpen = @json($session->status === 'buka');
        const refreshUrl = @json(route('admin.sessions.refresh-qr', $session));
        const attendeesUrl = @json(route('admin.sessions.attendees', $session));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const INTERVAL = 60;
        let remaining = INTERVAL;
        let currentToken = @json($session->qr_token);
        let qrInstance = null;

        function renderQr(token) {
            const box = document.getElementById('qrcode');
            if (!box) return;
            box.innerHTML = '';
            qrInstance = new QRCode(box, {
                text: token,
                width: 220,
                height: 220,
                colorDark: '#111312',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H,
            });
            document.getElementById('qrTokenText').textContent = token;
        }

        async function refreshQrNow() {
            try {
                const res = await fetch(refreshUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json();
                if (data.ok) {
                    currentToken = data.qr_token;
                    renderQr(currentToken);
                    remaining = INTERVAL;
                    document.getElementById('lastRefreshText').textContent = 'Token diperbarui pukul ' + data.updated_at;
                    updateCountdownUi();
                }
            } catch (e) {
                console.error('Gagal refresh QR', e);
            }
        }

        function copyToken() {
            navigator.clipboard.writeText(currentToken).then(() => {
                const btn = document.getElementById('copyBtn');
                btn.textContent = 'Disalin';
                setTimeout(() => btn.textContent = 'Salin', 1500);
            });
        }

        function updateCountdownUi() {
            const textEl = document.getElementById('countdownText');
            const barEl = document.getElementById('countdownBar');
            if (!textEl || !barEl) return;
            textEl.textContent = remaining + 's';
            barEl.style.width = ((remaining / INTERVAL) * 100) + '%';
        }

        if (isSessionOpen) {
            renderQr(currentToken);
            setInterval(() => {
                const toggle = document.getElementById('autoRefreshToggle');
                if (!toggle || !toggle.checked) return;
                remaining--;
                if (remaining <= 0) {
                    refreshQrNow();
                } else {
                    updateCountdownUi();
                }
            }, 1000);
        }

        function statusBadgeHtml(status) {
            if (status === 'hadir') return '<span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase bg-[#15803d] text-white rounded-sm">Hadir</span>';
            if (status === 'izin') return '<span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase border border-amber-500 text-amber-700 dark:text-amber-300 rounded-sm">Izin</span>';
            return '<span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase border border-red-500 text-red-700 dark:text-red-300 rounded-sm">Alfa</span>';
        }

        function escHtml(str) {
            const d = document.createElement('div');
            d.textContent = str ?? '';
            return d.innerHTML;
        }

        async function pollAttendees() {
            try {
                const res = await fetch(attendeesUrl, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                document.getElementById('hadirCount').textContent = data.hadir_count;
                document.getElementById('izinCount').textContent = data.izin_count;

                const tbody = document.getElementById('attendeesBody');
                if (!data.attendances.length) {
                    tbody.innerHTML = '<tr><td colspan="4" class="px-5 py-8 text-center text-xs text-[#7c807a]">Belum ada anggota yang melakukan presensi.</td></tr>';
                    return;
                }
                tbody.innerHTML = data.attendances.map(row => `
                    <tr>
                        <td class="px-5 py-2.5">
                            <div class="font-semibold">${escHtml(row.nama)}</div>
                            <div class="text-[11px] font-mono text-[#7c807a] tabular">${escHtml(row.nim)}</div>
                        </td>
                        <td class="px-5 py-2.5">${statusBadgeHtml(row.status)}</td>
                        <td class="px-5 py-2.5 text-xs uppercase font-bold tracking-wider text-[#636661] dark:text-[#8c968f]">${escHtml(row.metode)}</td>
                        <td class="px-5 py-2.5 text-right font-mono text-xs tabular text-[#636661] dark:text-[#8c968f]">${escHtml(row.waktu_scan)}</td>
                    </tr>
                `).join('');
            } catch (e) {
                console.error('Polling error', e);
            }
        }

        if (isSessionOpen) {
            setInterval(pollAttendees, 5000);
        }
    </script>
@endsection
