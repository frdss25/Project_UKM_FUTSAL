<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — UKM Futsal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --bg-base: #eef5f1;
            --bg-grad-a: #f7fbf8;
            --bg-grad-b: #e1eee7;
            --surface: rgba(244, 249, 246, 0.88);
            --surface-solid: #f0f6f2;
            --shadow-dark: rgba(13, 62, 42, 0.12);
            --shadow-light: rgba(255, 255, 255, 0.95);
            --border-soft: rgba(255, 255, 255, 0.85);
            --text-main: #06281c;
            --text-sub: #517063;
            --text-muted: #6f8b7f;
            --input-bg: rgba(236, 244, 239, 0.85);
            --input-ring: rgba(16, 185, 129, 0.25);
        }

        html.dark {
            --bg-base: #071913;
            --bg-grad-a: #0a221a;
            --bg-grad-b: #04110c;
            --surface: rgba(12, 36, 27, 0.82);
            --surface-solid: #0f2c21;
            --shadow-dark: rgba(0, 0, 0, 0.55);
            --shadow-light: rgba(39, 114, 83, 0.18);
            --border-soft: rgba(52, 211, 153, 0.18);
            --text-main: #ecfdf5;
            --text-sub: #9cc4b3;
            --text-muted: #6f9c88;
            --input-bg: rgba(9, 29, 22, 0.9);
            --input-ring: rgba(52, 211, 153, 0.3);
        }

        body {
            background: radial-gradient(circle at 20% 15%, var(--bg-grad-a) 0%, var(--bg-base) 48%, var(--bg-grad-b) 100%);
            color: var(--text-main);
            transition: background 0.3s ease, color 0.3s ease;
        }

        .neu-card {
            background: var(--surface);
            box-shadow: 16px 16px 34px var(--shadow-dark), -14px -14px 30px var(--shadow-light), inset 0 1px 0 var(--border-soft);
            border: 1px solid var(--border-soft);
        }

        .neu-logo-box {
            background: linear-gradient(145deg, var(--surface-solid), var(--bg-grad-a));
            box-shadow: 14px 14px 28px var(--shadow-dark), -12px -12px 26px var(--shadow-light), inset 0 2px 2px var(--border-soft);
            border: 1.5px solid var(--border-soft);
        }

        .neu-icon-btn {
            background: linear-gradient(145deg, var(--bg-grad-a), var(--surface-solid));
            box-shadow: 6px 6px 14px var(--shadow-dark), -5px -5px 12px var(--shadow-light);
            border: 1px solid var(--border-soft);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .neu-icon-btn:active {
            transform: scale(0.95);
            box-shadow: inset 3px 3px 7px var(--shadow-dark), inset -3px -3px 7px var(--shadow-light);
        }

        .neu-input-wrap {
            background: var(--input-bg);
            box-shadow: inset 4px 4px 10px var(--shadow-dark), inset -4px -4px 10px var(--shadow-light), 0 1px 0 var(--border-soft);
            border: 1px solid var(--border-soft);
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .neu-input-wrap:focus-within {
            border-color: #10b981;
            box-shadow: inset 3px 3px 8px var(--shadow-dark), inset -3px -3px 8px var(--shadow-light), 0 0 0 4px var(--input-ring);
        }

        .btn-green-gloss {
            background: linear-gradient(95deg, #10b981 0%, #059669 55%, #047857 100%);
            box-shadow: 0 14px 28px -6px rgba(5, 150, 105, 0.52), 0 4px 10px -2px rgba(4, 120, 87, 0.3), inset 0 2px 3px rgba(255, 255, 255, 0.38);
            transition: transform 0.18s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-green-gloss:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 18px 34px -6px rgba(5, 150, 105, 0.6), 0 6px 12px -2px rgba(4, 120, 87, 0.35), inset 0 2px 4px rgba(255, 255, 255, 0.45);
        }

        .btn-green-gloss:active {
            transform: translateY(1px) scale(0.99);
        }

        /* Decorative 3D soft spheres & arcs */
        .deco-orb {
            position: fixed;
            border-radius: 9999px;
            pointer-events: none;
            z-index: 0;
        }
        .orb-tl {
            width: 340px;
            height: 340px;
            top: -120px;
            left: -120px;
            background: linear-gradient(145deg, rgba(16, 185, 129, 0.14), rgba(255, 255, 255, 0.45));
            border: 14px solid rgba(16, 185, 129, 0.16);
            box-shadow: 24px 24px 48px var(--shadow-dark), inset -12px -12px 30px rgba(5, 150, 105, 0.22);
        }
        .orb-r {
            width: 190px;
            height: 190px;
            top: 22%;
            right: -70px;
            background: radial-gradient(circle at 30% 30%, rgba(167, 243, 208, 0.9), rgba(16, 185, 129, 0.55) 72%, rgba(5, 150, 105, 0.65));
            box-shadow: -14px 20px 36px rgba(5, 150, 105, 0.28), inset 10px 10px 24px rgba(255, 255, 255, 0.65);
        }
        .orb-bl {
            width: 260px;
            height: 260px;
            bottom: -115px;
            left: -90px;
            background: radial-gradient(circle at 35% 30%, rgba(209, 250, 229, 0.85), rgba(52, 211, 153, 0.35));
            border: 8px solid rgba(255, 255, 255, 0.55);
            box-shadow: 18px -10px 40px var(--shadow-dark), inset -10px -10px 28px rgba(5, 150, 105, 0.18);
        }
        .orb-br {
            width: 310px;
            height: 310px;
            bottom: -145px;
            right: -110px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.5), rgba(16, 185, 129, 0.14));
            border: 10px solid rgba(16, 185, 129, 0.14);
            box-shadow: -18px -18px 42px var(--shadow-dark), inset 10px 10px 28px rgba(255, 255, 255, 0.55);
        }
        html.dark .orb-tl,
        html.dark .orb-br {
            background: linear-gradient(145deg, rgba(16, 185, 129, 0.12), rgba(6, 78, 59, 0.25));
            border-color: rgba(52, 211, 153, 0.18);
            box-shadow: 20px 20px 50px rgba(0, 0, 0, 0.6), inset -10px -10px 25px rgba(16, 185, 129, 0.15);
        }
        html.dark .orb-r {
            background: radial-gradient(circle at 30% 30%, rgba(52, 211, 153, 0.45), rgba(6, 95, 70, 0.65) 75%, rgba(4, 47, 36, 0.9));
            box-shadow: -14px 20px 40px rgba(0, 0, 0, 0.55), inset 8px 8px 20px rgba(167, 243, 208, 0.25);
        }
        html.dark .orb-bl {
            background: radial-gradient(circle at 35% 30%, rgba(16, 185, 129, 0.25), rgba(6, 78, 59, 0.4));
            border-color: rgba(52, 211, 153, 0.16);
        }

        /* Custom green checkbox */
        .green-check:checked {
            background-color: #059669;
            border-color: #059669;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3E%3C/svg%3E");
            background-size: 85% 85%;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="min-h-screen font-sans relative overflow-x-hidden flex flex-col items-center justify-center px-5 py-10">
    {{-- Decorative Floating Shapes --}}
    <div class="deco-orb orb-tl"></div>
    <div class="deco-orb orb-r"></div>
    <div class="deco-orb orb-bl"></div>
    <div class="deco-orb orb-br"></div>

    {{-- Theme Toggle (Top Right) --}}
    <button
        type="button"
        id="themeToggle"
        aria-label="Ganti Tema"
        class="neu-icon-btn fixed top-5 right-5 z-20 w-11 h-11 rounded-2xl flex items-center justify-center cursor-pointer"
        style="color: var(--text-main);"
    >
        {{-- Moon icon (shown in light mode) --}}
        <svg id="iconMoon" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
        </svg>
        {{-- Sun icon (shown in dark mode) --}}
        <svg id="iconSun" class="w-5 h-5 hidden text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M4.22 4.22l1.06 1.06M18.72 18.72l1.06 1.06M3 12h1.5M19.5 12H21M4.22 19.78l1.06-1.06M18.72 5.28l1.06-1.06M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
        </svg>
    </button>

    {{-- Main Login Content --}}
    <main class="relative z-10 w-full max-w-[390px] flex flex-col items-center">
        {{-- Logo UKM Futsal Squircle --}}
        <div class="neu-logo-box w-36 h-36 rounded-[2.25rem] flex items-center justify-center p-2.5 mb-7 overflow-hidden">
            @if (file_exists(public_path('images/logo-ukm-futsal.png')))
                <img
                    src="{{ asset('images/logo-ukm-futsal.png') }}"
                    alt="Logo UKM Futsal"
                    class="w-full h-full object-contain rounded-2xl"
                >
            @else
                <img
                    src="{{ asset('images/logo-ukm-futsal.svg') }}"
                    alt="Logo UKM Futsal"
                    class="w-full h-full object-contain"
                >
            @endif
        </div>

        {{-- Heading --}}
        <h1 class="text-[2rem] font-extrabold tracking-tight text-center leading-tight" style="color: var(--text-main);">
            Welcome Back
        </h1>
        <p class="text-[13px] tracking-[0.2em] uppercase mt-1.5 mb-8 text-center font-medium" style="color: var(--text-sub);">
            Sign in to continue
        </p>

        {{-- Alerts --}}
        @if (session('success'))
            <div class="w-full mb-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/35 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="w-full mb-4 rounded-2xl bg-rose-500/12 border border-rose-500/35 px-4 py-3 text-sm text-rose-700 dark:text-rose-200 text-center">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('login.post') }}" method="POST" class="w-full space-y-4">
            @csrf

            {{-- Username / NIM --}}
            <div class="neu-input-wrap rounded-full flex items-center px-5 py-3.5 gap-3.5">
                <svg class="w-5 h-5 shrink-0" style="color: var(--text-muted);" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                </svg>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Username atau NIM"
                    class="w-full bg-transparent text-[15px] font-medium focus:outline-none placeholder:opacity-70"
                    style="color: var(--text-main);"
                >
            </div>

            {{-- Password --}}
            <div class="neu-input-wrap rounded-full flex items-center px-5 py-3.5 gap-3.5">
                <svg class="w-5 h-5 shrink-0" style="color: var(--text-muted);" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                </svg>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Password"
                    class="w-full bg-transparent text-[15px] font-medium focus:outline-none placeholder:opacity-70"
                    style="color: var(--text-main);"
                >
                <button
                    type="button"
                    id="togglePassword"
                    aria-label="Tampilkan Password"
                    class="shrink-0 cursor-pointer focus:outline-none transition hover:opacity-80"
                    style="color: var(--text-muted);"
                >
                    <svg id="eyeOff" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                    </svg>
                    <svg id="eyeOn" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>
            </div>

            {{-- Remember Me & Lupa Password --}}
            <div class="flex items-center justify-between px-2 pt-1 text-[13px] font-medium">
                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none" style="color: var(--text-sub);">
                    <input
                        type="checkbox"
                        name="remember"
                        class="green-check appearance-none w-[18px] h-[18px] rounded-[6px] border border-emerald-600/40 bg-white/70 dark:bg-emerald-950/60 cursor-pointer transition shadow-sm"
                    >
                    <span>Remember Me</span>
                </label>

                <button
                    type="button"
                    onclick="document.getElementById('forgotModal').classList.remove('hidden')"
                    class="text-emerald-600 dark:text-emerald-400 hover:underline font-semibold cursor-pointer"
                >
                    Lupa Password?
                </button>
            </div>

            {{-- Login Button --}}
            <div class="pt-3">
                <button
                    type="submit"
                    class="btn-green-gloss w-full rounded-full py-3.5 px-5 text-white font-bold text-[16px] tracking-wide flex items-center justify-center relative cursor-pointer"
                >
                    <span>Login</span>
                    <span class="absolute right-3 w-9 h-9 rounded-full bg-white/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </span>
                </button>
            </div>
        </form>

        {{-- Tagline Footer --}}
        <div class="mt-10 text-center space-y-3">
            <p class="text-[11px] font-semibold tracking-[0.26em] uppercase" style="color: var(--text-muted);">
                Play &bull; Compete &bull; Grow Together
            </p>

            {{-- Collapsible Demo Accounts --}}
            <details class="text-[11px] inline-block group" style="color: var(--text-muted);">
                <summary class="cursor-pointer hover:text-emerald-600 transition list-none underline decoration-dotted underline-offset-4">
                    Info akun uji coba
                </summary>
                <div class="mt-2 rounded-2xl neu-card px-4 py-2.5 text-left space-y-0.5 text-[11px]" style="color: var(--text-sub);">
                    <p>Admin: <code class="font-bold text-emerald-600 dark:text-emerald-400">admin</code> / <code class="font-bold text-emerald-600 dark:text-emerald-400">admin123</code></p>
                    <p>Anggota: <code class="font-bold text-emerald-600 dark:text-emerald-400">234110601001</code> / <code class="font-bold text-emerald-600 dark:text-emerald-400">anggota123</code></p>
                </div>
            </details>
        </div>
    </main>

    {{-- Subtle Corner Caption --}}
    <div class="hidden sm:block fixed bottom-6 right-7 z-10 text-[10px] font-semibold tracking-[0.2em] uppercase leading-relaxed text-right" style="color: var(--text-muted);">
        More<br>Than<br>A Game
        <span class="block w-4 h-[2px] bg-emerald-500/60 ml-auto mt-1 rounded-full"></span>
    </div>

    {{-- Forgot Password Modal --}}
    <div id="forgotModal" class="hidden fixed inset-0 z-50 bg-slate-950/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="neu-card rounded-3xl max-w-sm w-full p-6 text-center" style="background: var(--surface-solid);">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold mb-1.5" style="color: var(--text-main);">Lupa Password?</h3>
            <p class="text-sm leading-relaxed mb-5" style="color: var(--text-sub);">
                Silakan hubungi <strong>Pengurus UKM Futsal</strong> untuk melakukan reset password akun anggota Anda.
            </p>
            <button
                type="button"
                onclick="document.getElementById('forgotModal').classList.add('hidden')"
                class="btn-green-gloss w-full rounded-full py-2.5 text-sm font-semibold text-white cursor-pointer"
            >
                Mengerti
            </button>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeOff = document.getElementById('eyeOff');
        const eyeOn = document.getElementById('eyeOn');

        togglePassword.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            eyeOff.classList.toggle('hidden', isHidden);
            eyeOn.classList.toggle('hidden', !isHidden);
        });

        // Theme Toggle (Light / Dark)
        const html = document.documentElement;
        const themeBtn = document.getElementById('themeToggle');
        const iconMoon = document.getElementById('iconMoon');
        const iconSun = document.getElementById('iconSun');

        function applyTheme(dark) {
            html.classList.toggle('dark', dark);
            iconMoon.classList.toggle('hidden', dark);
            iconSun.classList.toggle('hidden', !dark);
        }

        const saved = localStorage.getItem('ukm_futsal_theme');
        applyTheme(saved === 'dark');

        themeBtn.addEventListener('click', () => {
            const nextDark = !html.classList.contains('dark');
            localStorage.setItem('ukm_futsal_theme', nextDark ? 'dark' : 'light');
            applyTheme(nextDark);
        });
    </script>
</body>
</html>
