<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Period;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function showScanner()
    {
        $member = Auth::user()->member;
        $activePeriod = Period::where('is_active', true)->first();

        $openSessions = $activePeriod
            ? TrainingSession::where('period_id', $activePeriod->id)
                ->where('status', 'buka')
                ->orderByDesc('tanggal')
                ->get()
            : collect();

        $scannedSessionIds = $member
            ? Attendance::where('member_id', $member->id)
                ->where('status', 'hadir')
                ->pluck('session_id')
                ->all()
            : [];

        return view('member.scan', compact('member', 'openSessions', 'scannedSessionIds'));
    }

    public function submitScan(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:100'],
        ], [
            'token.required' => 'Kode QR tidak terbaca atau masih kosong.',
        ]);

        $member = Auth::user()->member;

        if (! $member) {
            return $this->scanResponse($request, false, 'Akun Anda belum terhubung dengan data anggota UKM.', 422);
        }

        if ($member->status !== 'aktif') {
            return $this->scanResponse($request, false, 'Status keanggotaan Anda tidak aktif.', 422);
        }

        $token = trim($data['token']);
        $session = TrainingSession::where('qr_token', $token)->first();

        if (! $session) {
            return $this->scanResponse($request, false, 'QR Code tidak valid atau sudah diperbarui. Silakan scan ulang QR terbaru di layar pengurus.', 422);
        }

        if ($session->status !== 'buka') {
            return $this->scanResponse($request, false, "Sesi \"{$session->judul_sesi}\" sudah ditutup.", 422);
        }

        $existing = Attendance::where('session_id', $session->id)
            ->where('member_id', $member->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'hadir') {
                return $this->scanResponse($request, false, "Anda sudah melakukan absensi pada sesi \"{$session->judul_sesi}\".", 409);
            }

            $existing->update([
                'status' => 'hadir',
                'metode' => 'qr',
                'waktu_scan' => now(),
            ]);
        } else {
            Attendance::create([
                'session_id' => $session->id,
                'member_id' => $member->id,
                'status' => 'hadir',
                'metode' => 'qr',
                'waktu_scan' => now(),
            ]);
        }

        $jam = now()->format('H:i:s');

        return $this->scanResponse(
            $request,
            true,
            "Kehadiran tercatat untuk \"{$session->judul_sesi}\" pada pukul {$jam}.",
            200,
            [
                'session_title' => $session->judul_sesi,
                'waktu_scan' => $jam,
            ]
        );
    }

    public function history()
    {
        $member = Auth::user()->member;
        $activePeriod = Period::where('is_active', true)->first();

        $sessions = $activePeriod
            ? TrainingSession::where('period_id', $activePeriod->id)
                ->orderByDesc('tanggal')
                ->orderByDesc('waktu_mulai')
                ->get()
            : collect();

        $myAttendances = ($member && $activePeriod)
            ? Attendance::where('member_id', $member->id)
                ->whereIn('session_id', $sessions->pluck('id'))
                ->get()
                ->keyBy('session_id')
            : collect();

        $totalSessions = 0;
        $hadirCount = 0;
        $izinCount = 0;
        $alfaCount = 0;

        foreach ($sessions as $s) {
            $att = $myAttendances->get($s->id);
            $joinedOnSession = $member ? $member->hasJoinedOn($s->tanggal->format('Y-m-d')) : true;
            $s->is_before_join = ! $joinedOnSession && ! $att;

            if ($s->is_before_join) {
                continue;
            }

            $totalSessions++;
            if ($att && $att->status === 'hadir') {
                $hadirCount++;
            } elseif ($att && $att->status === 'izin') {
                $izinCount++;
            } else {
                $alfaCount++;
            }
        }

        $attendanceRate = $totalSessions > 0 ? round(($hadirCount / $totalSessions) * 100, 1) : 0;

        return view('member.attendances', compact(
            'member',
            'activePeriod',
            'sessions',
            'myAttendances',
            'totalSessions',
            'hadirCount',
            'izinCount',
            'alfaCount',
            'attendanceRate'
        ));
    }

    private function scanResponse(Request $request, bool $ok, string $message, int $status, array $extra = [])
    {
        if ($request->expectsJson()) {
            return response()->json(array_merge([
                'ok' => $ok,
                'message' => $message,
            ], $extra), $status);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }
}
