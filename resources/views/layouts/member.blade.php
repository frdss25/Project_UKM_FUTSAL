<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Anggota') — UKM Futsal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['"Barlow Condensed"', 'ui-sans-serif', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script>
        if (localStorage.getItem('ukm_futsal_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    <style>
        body {
            background-color: #f4f4f1;
            color: #111312;
        }
        html.dark body {
            background-color: #0e110f;
            color: #f1f3f1;
        }
        .panel {
            background-color: #ffffff;
            border: 1px solid #e0e0da;
        }
        html.dark .panel {
            background-color: #151a17;
            border-color: #252d28;
        }
        .divider {
            border-color: #e0e0da;
        }
        html.dark .divider {
            border-color: #252d28;
        }
        .club-card {
            background-color: #111312;
            color: #f4f4f1;
            border-top: 4px solid #15803d;
        }
        html.dark .club-card {
            background-color: #151c18;
            border-top: 4px solid #22c55e;
            border-right: 1px solid #252d28;
            border-bottom: 1px solid #252d28;
            border-left: 1px solid #252d28;
        }
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="font-sans min-h-screen flex flex-col pb-16 md:pb-10 antialiased">
    {{-- Crisp Flat Top Bar --}}
    <header class="sticky top-0 z-30 bg-[#ffffff] dark:bg-[#151a17] border-b divider">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
            <a href="{{ route('member.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-7 h-7 shrink-0">
                    @if (file_exists(public_path('images/logo-ukm-futsal.png')))
                        <img src="{{ asset('images/logo-ukm-futsal.png') }}" alt="UKM Futsal" class="w-full h-full object-contain">
                    @else
                        <img src="{{ asset('images/logo-ukm-futsal.svg') }}" alt="UKM Futsal" class="w-full h-full object-contain">
                    @endif
                </div>
                <span class="font-display text-xl font-extrabold uppercase tracking-wide leading-none">UKM Futsal</span>
            </a>

            {{-- Desktop Tabs (FotMob style underline tabs) --}}
            <nav class="hidden md:flex items-center h-full gap-6 text-[13px] font-semibold">
                <a href="{{ route('member.dashboard') }}"
                   class="h-full flex items-center border-b-2 transition {{ request()->routeIs('member.dashboard') ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
                    Beranda
                </a>
                <a href="{{ route('member.scan') }}"
                   class="h-full flex items-center border-b-2 transition {{ request()->routeIs('member.scan') ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
                    Scan QR
                </a>
                <a href="{{ route('member.attendances') }}"
                   class="h-full flex items-center border-b-2 transition {{ request()->routeIs('member.attendances') ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
                    Riwayat
                </a>
                <a href="{{ route('member.ranking') }}"
                   class="h-full flex items-center border-b-2 transition {{ request()->routeIs('member.ranking') ? 'border-[#15803d] text-[#111312] dark:text-white' : 'border-transparent text-[#636661] hover:text-[#111312] dark:hover:text-white' }}">
                    Nilai
                </a>
            </nav>

            <div class="flex items-center gap-2">
                <button type="button" id="themeToggle" aria-label="Ganti Tema"
                        class="w-8 h-8 rounded-md border divider flex items-center justify-center hover:border-[#15803d] transition cursor-pointer">
                    <svg id="iconMoon" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                    </svg>
                    <svg id="iconSun" class="w-4 h-4 hidden text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M4.22 4.22l1.06 1.06M18.72 18.72l1.06 1.06M3 12h1.5M19.5 12H21M4.22 19.78l1.06-1.06M18.72 5.28l1.06-1.06M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                    </svg>
                </button>
                <a href="{{ route('password.edit') }}" class="hidden md:inline-flex items-center h-8 px-3 rounded-md border divider text-xs font-semibold text-[#4b4f4a] dark:text-[#c7cec9] hover:border-[#15803d] transition">
                    Password
                </a>
                <form action="{{ route('logout') }}" method="POST" class="hidden md:block">
                    @csrf
                    <button type="submit" class="h-8 px-3 rounded-md border divider text-xs font-semibold text-[#4b4f4a] dark:text-[#c7cec9] hover:border-red-600 hover:text-red-700 dark:hover:text-red-400 transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Main Container --}}
    <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 pt-5 sm:pt-7">
        @if (auth()->check() && auth()->user()->must_change_password && ! request()->routeIs('password.*'))
            <div class="mb-4 border-l-4 border-amber-500 bg-amber-50 dark:bg-amber-950/35 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs sm:text-sm text-amber-900 dark:text-amber-200">
                <span>
                    <strong>Keamanan Akun:</strong> Anda masih memakai password default (NIM). Segera perbarui password Anda.
                </span>
                <a href="{{ route('password.edit') }}"
                   class="inline-block px-3 py-1.5 rounded-sm bg-[#111312] text-white text-xs font-bold uppercase tracking-wider whitespace-nowrap w-fit">
                    Ubah Password
                </a>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 border-l-4 border-[#15803d] bg-[#f0f7f2] dark:bg-[#14261b] px-4 py-3 text-sm font-medium text-[#14532d] dark:text-[#86efac]">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 border-l-4 border-red-600 bg-red-50 dark:bg-red-950/40 px-4 py-3 text-sm font-medium text-red-800 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Flat Native-Style Bottom Tab Bar (Mobile Only) --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-30 h-14 bg-[#ffffff] dark:bg-[#151a17] border-t divider grid grid-cols-5 text-[10px] font-semibold">
        <a href="{{ route('member.dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 border-t-2 {{ request()->routeIs('member.dashboard') ? 'border-[#15803d] text-[#15803d] dark:text-[#4ade80]' : 'border-transparent text-[#636661] dark:text-[#9ea8a1]' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3"/>
            </svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('member.scan') }}" class="flex flex-col items-center justify-center gap-0.5 border-t-2 {{ request()->routeIs('member.scan') ? 'border-[#15803d] text-[#15803d] dark:text-[#4ade80]' : 'border-transparent text-[#636661] dark:text-[#9ea8a1]' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
            </svg>
            <span>QR</span>
        </a>
        <a href="{{ route('member.attendances') }}" class="flex flex-col items-center justify-center gap-0.5 border-t-2 {{ request()->routeIs('member.attendances') ? 'border-[#15803d] text-[#15803d] dark:text-[#4ade80]' : 'border-transparent text-[#636661] dark:text-[#9ea8a1]' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Riwayat</span>
        </a>
        <a href="{{ route('member.ranking') }}" class="flex flex-col items-center justify-center gap-0.5 border-t-2 {{ request()->routeIs('member.ranking') ? 'border-[#15803d] text-[#15803d] dark:text-[#4ade80]' : 'border-transparent text-[#636661] dark:text-[#9ea8a1]' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span>Nilai</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" class="flex items-center justify-center border-t-2 border-transparent">
            @csrf
            <button type="submit" class="flex flex-col items-center justify-center gap-0.5 text-[#636661] dark:text-[#9ea8a1] cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </nav>

    <script>
        const htmlEl = document.documentElement;
        const iconMoon = document.getElementById('iconMoon');
        const iconSun = document.getElementById('iconSun');
        function syncIcons() {
            const isDark = htmlEl.classList.contains('dark');
            iconMoon.classList.toggle('hidden', isDark);
            iconSun.classList.toggle('hidden', !isDark);
        }
        syncIcons();
        document.getElementById('themeToggle').addEventListener('click', () => {
            const next = !htmlEl.classList.contains('dark');
            htmlEl.classList.toggle('dark', next);
            localStorage.setItem('ukm_futsal_theme', next ? 'dark' : 'light');
            syncIcons();
        });
    </script>
</body>
</html>
