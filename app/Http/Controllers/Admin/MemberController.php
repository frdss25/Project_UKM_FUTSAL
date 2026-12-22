<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'username' => $data['nim'],
                'email' => $data['nim'] . '@student.uinsaizu.ac.id',
                'password' => Hash::make($data['password'] ?: 'anggota123'),
                'role' => 'anggota',
            ]);

            Member::create([
                'user_id' => $user->id,
                'nim' => $data['nim'],
                'nama' => $data['nama'],
                'angkatan' => $data['angkatan'],
                'posisi' => $data['posisi'],
                'no_hp' => $data['no_hp'] ?? null,
                'status' => 'aktif',
            ]);
        });

        return back()->with('success', 'Anggota dan akun login berhasil ditambahkan (password default: anggota123).');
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
            ]);

            if ($member->user) {
                $userUpdates = [
                    'name' => $data['nama'],
                    'username' => $data['nim'],
                ];
                if (! empty($data['password'])) {
                    $userUpdates['password'] = Hash::make($data['password']);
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
}
