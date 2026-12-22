<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $layout = $user->isAdmin() ? 'layouts.admin' : 'layouts.member';

        return view('auth.password', compact('user', 'layout'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini salah.',
            ]);
        }

        if ($request->password === $user->username) {
            return back()->withErrors([
                'password' => 'Password baru tidak boleh sama dengan NIM/Username Anda.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        $targetRoute = $user->isAdmin() ? 'admin.dashboard' : 'member.dashboard';

        return redirect()
            ->route($targetRoute)
            ->with('success', 'Password berhasil diperbarui. Gunakan password baru untuk login berikutnya.');
    }
}
