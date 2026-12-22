@extends($layout)

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')
@section('page-subtitle', 'Ganti password default atau password lama Anda dengan password baru minimal 6 karakter.')

@section('content')
    <div class="max-w-lg {{ auth()->user()->isAdmin() ? '' : 'mx-auto' }}">
        @if (! auth()->user()->isAdmin())
            <div class="mb-5">
                <h1 class="font-display text-3xl font-extrabold uppercase tracking-tight leading-none">Ubah Password</h1>
                <p class="text-xs text-[#636661] dark:text-[#8c968f] mt-1">
                    Perbarui password akun <strong class="font-mono">{{ $user->username }}</strong> agar lebih aman.
                </p>
            </div>
        @endif

        @if ($user->must_change_password)
            <div class="mb-5 border-l-4 border-amber-500 bg-amber-50 dark:bg-amber-950/35 px-4 py-3 text-sm text-amber-900 dark:text-amber-200">
                Akun Anda masih memakai <strong>password default (NIM)</strong>. Silakan buat password baru di bawah ini.
            </div>
        @endif

        <section class="panel rounded-md p-6">
            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1.5">
                        Password Saat Ini
                    </label>
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                        placeholder="{{ $user->must_change_password ? 'Masukkan NIM Anda' : 'Masukkan password saat ini' }}"
                        class="w-full rounded-md px-3.5 py-2.5 text-sm bg-[#fafaf8] dark:bg-[#0e1210] border divider focus:outline-none focus:border-[#15803d]">
                    @error('current_password')
                        <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1.5">
                        Password Baru
                    </label>
                    <input id="password" type="password" name="password" required minlength="6" autocomplete="new-password"
                        placeholder="Minimal 6 karakter (jangan sama dengan NIM)"
                        class="w-full rounded-md px-3.5 py-2.5 text-sm bg-[#fafaf8] dark:bg-[#0e1210] border divider focus:outline-none focus:border-[#15803d]">
                    @error('password')
                        <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[11px] font-bold uppercase tracking-wider text-[#636661] dark:text-[#8c968f] mb-1.5">
                        Ulangi Password Baru
                    </label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password"
                        placeholder="Ketik ulang password baru"
                        class="w-full rounded-md px-3.5 py-2.5 text-sm bg-[#fafaf8] dark:bg-[#0e1210] border divider focus:outline-none focus:border-[#15803d]">
                </div>

                <div class="pt-2 flex items-center justify-between gap-3">
                    <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'member.dashboard') }}"
                       class="px-4 py-2 rounded-md border divider text-xs font-semibold hover:border-[#15803d] transition">
                        Kembali
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-md bg-[#15803d] hover:bg-[#166534] text-white text-sm font-semibold transition cursor-pointer">
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
