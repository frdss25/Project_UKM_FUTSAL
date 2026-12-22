<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Period;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SessionController extends Controller
{
    public function index()
    {
        $activePeriod = Period::where('is_active', true)->first();
        $periods = Period::orderByDesc('is_active')->orderByDesc('tanggal_mulai')->get();
        $activeMembers = Member::where('status', 'aktif')->get(['id', 'tanggal_gabung']);
        $totalActiveMembers = $activeMembers->count();

        $sessions = TrainingSession::with('period')
            ->withCount([
                'attendances as hadir_count' => fn ($q) => $q->where('status', 'hadir'),
                'attendances as izin_count' => fn ($q) => $q->where('status', 'izin'),
            ])
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate(12);

        // Hitung peserta yang sudah bergabung pada tanggal tiap sesi
        $sessions->getCollection()->transform(function ($session) use ($activeMembers) {
            $sessionDate = $session->tanggal->format('Y-m-d');
            $eligibleCount = $activeMembers->filter(fn ($m) => $m->hasJoinedOn($sessionDate))->count();
            $session->eligible_count = max($eligibleCount, $session->hadir_count);
            return $session;
        });

        return view('admin.sessions.index', compact('sessions', 'activePeriod', 'periods', 'totalActiveMembers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'period_id' => ['required', 'exists:periods,id'],
            'judul_sesi' => ['required', 'string', 'max:120'],
            'jenis' => ['required', Rule::in(['latihan', 'kegiatan'])],
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['required'],
            'waktu_selesai' => ['required'],
        ]);

        $data['qr_token'] = $this->generateToken();
        $data['status'] = 'buka';

        $session = TrainingSession::create($data);

        return redirect()
            ->route('admin.sessions.show', $session)
            ->with('success', "Sesi \"{$session->judul_sesi}\" berhasil dibuat. QR Code siap dipindai anggota.");
    }

    public function show(TrainingSession $session)
    {
        $session->load('period');
        $members = Member::where('status', 'aktif')->orderBy('nama')->get();
        $attendances = Attendance::where('session_id', $session->id)
            ->get()
            ->keyBy('member_id');

        $hadirCount = $attendances->where('status', 'hadir')->count();
        $izinCount = $attendances->where('status', 'izin')->count();
        $sessionDate = $session->tanggal->format('Y-m-d');
        $eligibleCount = max(
            $members->filter(fn ($m) => $m->hasJoinedOn($sessionDate))->count(),
            $hadirCount
        );

        return view('admin.sessions.show', compact('session', 'members', 'attendances', 'hadirCount', 'izinCount', 'eligibleCount'));
    }

    public function refreshQr(TrainingSession $session)
    {
        if ($session->status !== 'buka') {
            return response()->json([
                'ok' => false,
                'message' => 'Sesi sedang ditutup. Buka sesi terlebih dahulu untuk memperbarui QR.',
            ], 422);
        }

        $session->update([
            'qr_token' => $this->generateToken(),
        ]);

        return response()->json([
            'ok' => true,
            'qr_token' => $session->qr_token,
            'updated_at' => now()->format('H:i:s'),
        ]);
    }

    public function attendees(TrainingSession $session)
    {
        $rows = Attendance::with('member:id,nim,nama,posisi')
            ->where('session_id', $session->id)
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn ($att) => [
                'member_id' => $att->member_id,
                'nim' => $att->member?->nim ?? '-',
                'nama' => $att->member?->nama ?? '-',
                'posisi' => $att->member?->posisi ?? '-',
                'status' => $att->status,
                'metode' => $att->metode,
                'waktu_scan' => $att->waktu_scan ? $att->waktu_scan->format('H:i:s') : '-',
            ]);

        return response()->json([
            'hadir_count' => $rows->where('status', 'hadir')->count(),
            'izin_count' => $rows->where('status', 'izin')->count(),
            'total_recorded' => $rows->count(),
            'attendances' => $rows->values(),
        ]);
    }

    public function manualAttendance(Request $request, TrainingSession $session)
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'status' => ['required', Rule::in(['hadir', 'izin', 'alfa'])],
        ]);

        Attendance::updateOrCreate(
            [
                'session_id' => $session->id,
                'member_id' => $data['member_id'],
            ],
            [
                'status' => $data['status'],
                'metode' => 'manual',
                'waktu_scan' => $data['status'] === 'hadir' ? now() : null,
            ]
        );

        return back()->with('success', 'Status kehadiran anggota berhasil diperbarui secara manual.');
    }

    public function toggleStatus(TrainingSession $session)
    {
        $nextStatus = $session->status === 'buka' ? 'tutup' : 'buka';
        $updates = ['status' => $nextStatus];

        if ($nextStatus === 'buka') {
            $updates['qr_token'] = $this->generateToken();
        }

        $session->update($updates);

        $label = $nextStatus === 'buka' ? 'dibuka' : 'ditutup';

        return back()->with('success', "Sesi \"{$session->judul_sesi}\" berhasil {$label}.");
    }

    public function destroy(TrainingSession $session)
    {
        $session->delete();

        return redirect()
            ->route('admin.sessions.index')
            ->with('success', 'Sesi latihan berhasil dihapus.');
    }

    private function generateToken(): string
    {
        return 'FUTSAL-' . strtoupper(Str::random(6)) . '-' . strtoupper(Str::random(6));
    }
}
