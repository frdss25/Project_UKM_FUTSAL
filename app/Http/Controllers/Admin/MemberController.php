<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use App\Services\MemberSpreadsheetReader;
use App\Services\MemberTemplateGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Throwable;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->toString();

        $members = Member::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('posisi', 'like', "%{$search}%");
            })
            ->orderBy('status')
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('admin.members.index', compact('members', 'search'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => ['required', 'string', 'max:30', 'unique:members,nim', 'unique:users,username'],
            'nama' => ['required', 'string', 'max:120'],
            'angkatan' => ['required', 'string', 'max:10'],
            'posisi' => ['required', Rule::in(['Kiper', 'Anchor', 'Flank', 'Pivot'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'tanggal_gabung' => ['nullable', 'date'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $usingDefault = empty($data['password']);
        $plainPassword = $usingDefault ? $data['nim'] : $data['password'];

        DB::transaction(function () use ($data, $plainPassword, $usingDefault) {
            $user = User::create([
                'name' => $data['nama'],
                'username' => $data['nim'],
                'email' => $data['nim'] . '@student.uinsaizu.ac.id',
                'password' => Hash::make($plainPassword),
                'role' => 'anggota',
                'must_change_password' => $usingDefault,
            ]);

            Member::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'nama' => $data['nama'],
                'angkatan' => $data['angkatan'],
                'posisi' => $data['posisi'],
                'no_hp' => $data['no_hp'] ?? null,
                'status' => 'aktif',
                'tanggal_gabung' => $data['tanggal_gabung'] ?? now()->format('Y-m-d'),
            ]);
        });

        $msg = $usingDefault
            ? 'Anggota berhasil ditambahkan. Password awal otomatis sama dengan NIM (diminta ganti saat login).'
            : 'Anggota dan akun login berhasil ditambahkan.';

        return back()->with('success', $msg);
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'nim' => [
                'required',
                'string',
                'max:30',
                Rule::unique('members', 'nim')->ignore($member->id),
                Rule::unique('users', 'username')->ignore($member->user_id),
            ],
            'nama' => ['required', 'string', 'max:120'],
            'angkatan' => ['required', 'string', 'max:10'],
            'posisi' => ['required', Rule::in(['Kiper', 'Anchor', 'Flank', 'Pivot'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'tanggal_gabung' => ['nullable', 'date'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($data, $member) {
            $member->update([
                'nim' => $data['nim'],
                'nama' => $data['nama'],
                'angkatan' => $data['angkatan'],
                'posisi' => $data['posisi'],
                'no_hp' => $data['no_hp'] ?? null,
                'status' => $data['status'],
                'tanggal_gabung' => $data['tanggal_gabung'] ?? $member->tanggal_gabung,
            ]);

            if ($member->user) {
                $userUpdates = [
                    'name' => $data['nama'],
                    'username' => $data['nim'],
                ];
                if (! empty($data['password'])) {
                    $userUpdates['password'] = Hash::make($data['password']);
                    $userUpdates['must_change_password'] = true;
                }
                $member->user->update($userUpdates);
            }
        });

        return back()->with('success', "Data anggota \"{$member->nama}\" berhasil diperbarui.");
    }

    public function destroy(Member $member)
    {
        DB::transaction(function () use ($member) {
            $user = $member->user;
            $member->delete();
            if ($user && $user->role === 'anggota') {
                $user->delete();
            }
        });

        return back()->with('success', 'Data anggota berhasil dihapus.');
    }

    public function downloadTemplate(MemberTemplateGenerator $generator)
    {
        $xlsx = $generator->generate(now()->format('Y-m-d'));

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="template-import-anggota-ukm-futsal.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function import(Request $request, MemberSpreadsheetReader $reader)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:2048'],
        ], [
            'file.required' => 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
            'file.mimes' => 'Format file harus .xlsx atau .csv.',
        ]);

        $file = $request->file('file');
        try {
            $rows = $reader->read($file->getRealPath(), $file->getClientOriginalExtension());
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        if (empty($rows)) {
            return back()->with('error', 'File tidak berisi data anggota (hanya header atau kosong).');
        }

        $imported = 0;
        $skippedDuplicate = 0;
        $skippedInvalid = 0;
        $today = now()->format('Y-m-d');

        DB::transaction(function () use ($rows, $today, &$imported, &$skippedDuplicate, &$skippedInvalid) {
            foreach ($rows as $row) {
                $nim = trim($row['nim']);
                $nama = trim($row['nama']);

                if ($nim === '' || $nama === '') {
                    $skippedInvalid++;
                    continue;
                }

                // Hindari notasi ilmiah jika ada titik desimal dari Excel
                $nim = preg_replace('/\.0+$/', '', $nim);

                if (Member::where('nim', $nim)->exists() || User::where('username', $nim)->exists()) {
                    $skippedDuplicate++;
                    continue;
                }

                $angkatan = trim($row['angkatan']) !== '' ? preg_replace('/\.0+$/', '', trim($row['angkatan'])) : substr($today, 0, 4);
                $posisiRaw = ucfirst(strtolower(trim($row['posisi'])));
                $posisi = in_array($posisiRaw, ['Kiper', 'Anchor', 'Flank', 'Pivot'], true) ? $posisiRaw : 'Flank';

                $tanggalGabung = $today;
                if ($row['tanggal_gabung'] !== '') {
                    $ts = strtotime(str_replace('/', '-', $row['tanggal_gabung']));
                    if ($ts !== false) {
                        $tanggalGabung = date('Y-m-d', $ts);
                    }
                }

                $user = User::create([
                    'name' => $nama,
                    'username' => $nim,
                    'email' => $nim . '@student.uinsaizu.ac.id',
                    'password' => Hash::make($nim), // Password default = NIM
                    'role' => 'anggota',
                    'must_change_password' => true,
                ]);

                Member::create([
                    'user_id' => $user->id,
                    'nim' => $nim,
                    'nama' => $nama,
                    'angkatan' => $angkatan,
                    'posisi' => $posisi,
                    'no_hp' => $row['no_hp'] !== '' ? $row['no_hp'] : null,
                    'status' => 'aktif',
                    'tanggal_gabung' => $tanggalGabung,
                ]);

                $imported++;
            }
        });

        $parts = ["{$imported} anggota berhasil diimport (password awal = NIM masing-masing)."];
        if ($skippedDuplicate > 0) {
            $parts[] = "{$skippedDuplicate} dilewati karena NIM sudah terdaftar.";
        }
        if ($skippedInvalid > 0) {
            $parts[] = "{$skippedInvalid} baris tidak lengkap dilewati.";
        }

        return back()->with($imported > 0 ? 'success' : 'error', implode(' ', $parts));
    }
}
