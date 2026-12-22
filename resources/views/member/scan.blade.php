@extends('layouts.member')

@section('title', 'Scan QR Absensi')

@section('content')
    <div class="mb-5">
        <h1 class="font-display text-3xl font-extrabold uppercase tracking-tight leading-none">Scan QR Absensi</h1>
        <p class="text-xs text-[#636661] dark:text-[#8c968f] mt-1">Arahkan kamera ke QR Code yang ditampilkan pengurus di lapangan.</p>
    </div>

    {{-- Live JS Feedback Banner --}}
    <div id="scanFeedback" class="hidden mb-4 border-l-4 px-4 py-3 text-sm font-medium"></div>

    {{-- Camera Scanner Panel --}}
    <section class="panel rounded-md overflow-hidden mb-5">
        <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c] flex items-center justify-between">
            <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Kamera Pemindai</h2>
            <div class="flex items-center gap-2">
                <button type="button" id="startCamBtn" onclick="startCamera()"
                        class="px-3 py-1 rounded-sm bg-[#15803d] hover:bg-[#166534] text-white text-[11px] font-bold uppercase tracking-wider cursor-pointer">
                    Buka Kamera
                </button>
                <button type="button" id="stopCamBtn" onclick="stopCamera()"
                        class="hidden px-3 py-1 rounded-sm border divider text-[11px] font-bold uppercase tracking-wider cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>

        <div class="p-4 sm:p-5">
            <div id="reader" class="w-full max-w-md mx-auto bg-[#0e110f] rounded-sm overflow-hidden min-h-[240px] flex items-center justify-center text-xs text-[#9ea8a1]">
                <span id="readerPlaceholder" class="px-6 text-center">
                    Tekan <strong>Buka Kamera</strong> untuk mulai memindai QR Code.
                </span>
            </div>
            <p class="text-[11px] text-[#7c807a] text-center mt-3">
                Catatan: browser HP mewajibkan koneksi <strong>HTTPS</strong> atau <strong>localhost</strong> untuk membuka kamera.
            </p>
        </div>
    </section>

    {{-- Manual Token Input (Fallback / Pengujian Desktop) --}}
    <section class="panel rounded-md p-5 mb-5">
        <h2 class="font-display text-base font-extrabold uppercase tracking-wide mb-1">Input Kode Token Manual</h2>
        <p class="text-xs text-[#636661] dark:text-[#8c968f] mb-3">Gunakan jika kamera perangkat bermasalah atau saat pengujian tanpa webcam.</p>
        <form action="{{ route('member.scan.submit') }}" method="POST" class="flex flex-col sm:flex-row gap-2.5">
            @csrf
            <input type="text" name="token" required placeholder="Contoh: FUTSAL-XXXXXX-XXXXXX"
                class="flex-1 bg-[#fafaf8] dark:bg-[#0e1210] border divider rounded-md px-3 py-2 text-sm font-mono uppercase focus:outline-none focus:border-[#15803d]">
            <button type="submit" class="px-4 py-2 rounded-md bg-[#111312] dark:bg-[#f1f3f1] text-white dark:text-[#111312] text-xs font-bold uppercase tracking-wider cursor-pointer shrink-0">
                Catat Hadir
            </button>
        </form>
    </section>

    {{-- Open Sessions Info --}}
    <section class="panel rounded-md overflow-hidden">
        <div class="px-5 py-3 border-b divider bg-[#fafaf8] dark:bg-[#19201c]">
            <h2 class="font-display text-base font-extrabold uppercase tracking-wide">Sesi Aktif Saat Ini</h2>
        </div>
        <div class="divide-y divider text-sm">
            @forelse ($openSessions as $s)
                @php $already = in_array($s->id, $scannedSessionIds); @endphp
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div>
                        <div class="font-semibold">{{ $s->judul_sesi }}</div>
                        <div class="text-xs text-[#636661] dark:text-[#8c968f] tabular">
                            {{ $s->tanggal->format('d/m/Y') }} · {{ substr($s->waktu_mulai, 0, 5) }}–{{ substr($s->waktu_selesai, 0, 5) }}
                        </div>
                    </div>
                    @if ($already)
                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-[#15803d] text-white rounded-sm shrink-0">Sudah Hadir</span>
                    @else
                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase border border-[#15803d] text-[#15803d] dark:text-[#4ade80] rounded-sm shrink-0">Terbuka</span>
                    @endif
                </div>
            @empty
                <div class="px-5 py-6 text-center text-xs text-[#7c807a]">
                    Tidak ada sesi absensi yang sedang dibuka.
                </div>
            @endforelse
        </div>
    </section>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        const submitUrl = @json(route('member.scan.submit'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let scanner = null;
        let isSubmitting = false;

        function showFeedback(ok, message) {
            const box = document.getElementById('scanFeedback');
            box.textContent = message;
            box.classList.remove('hidden', 'border-[#15803d]', 'bg-[#f0f7f2]', 'text-[#14532d]', 'border-red-600', 'bg-red-50', 'text-red-800', 'dark:bg-[#14261b]', 'dark:text-[#86efac]', 'dark:bg-red-950/40', 'dark:text-red-300');
            if (ok) {
                box.classList.add('border-[#15803d]', 'bg-[#f0f7f2]', 'text-[#14532d]', 'dark:bg-[#14261b]', 'dark:text-[#86efac]');
            } else {
                box.classList.add('border-red-600', 'bg-red-50', 'text-red-800', 'dark:bg-red-950/40', 'dark:text-red-300');
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        async function handleDecoded(token) {
            if (isSubmitting) return;
            isSubmitting = true;
            await stopCamera();

            try {
                const res = await fetch(submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ token }),
                });
                const data = await res.json();
                showFeedback(data.ok, data.message);
                if (data.ok) {
                    setTimeout(() => window.location.reload(), 1600);
                }
            } catch (e) {
                showFeedback(false, 'Gagal terhubung ke server. Coba ulangi.');
            } finally {
                isSubmitting = false;
            }
        }

        async function startCamera() {
            const placeholder = document.getElementById('readerPlaceholder');
            if (placeholder) placeholder.classList.add('hidden');
            try {
                scanner = new Html5Qrcode('reader');
                await scanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 220, height: 220 } },
                    (decodedText) => handleDecoded(decodedText),
                    () => {}
                );
                document.getElementById('startCamBtn').classList.add('hidden');
                document.getElementById('stopCamBtn').classList.remove('hidden');
            } catch (err) {
                if (placeholder) placeholder.classList.remove('hidden');
                showFeedback(false, 'Kamera tidak dapat diakses. Pastikan izin kamera aktif atau gunakan input token manual di bawah.');
            }
        }

        async function stopCamera() {
            if (scanner) {
                try {
                    await scanner.stop();
                    scanner.clear();
                } catch (e) {}
                scanner = null;
            }
            document.getElementById('startCamBtn').classList.remove('hidden');
            document.getElementById('stopCamBtn').classList.add('hidden');
        }
    </script>
@endsection
