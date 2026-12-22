<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — UKM Futsal</title>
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
        .field-input {
            background-color: #fafaf8;
            border: 1px solid #d4d4cc;
            color: #111312;
        }
        .field-input:focus {
            outline: none;
            border-color: #15803d;
            background-color: #ffffff;
        }
        html.dark .field-input {
            background-color: #0e1210;
            border-color: #2e3832;
            color: #f1f3f1;
        }
        html.dark .field-input:focus {
            border-color: #22c55e;
        }
        .btn-pitch {
            background-color: #15803d;
            color: #ffffff;
        }
        .btn-pitch:hover {
            background-color: #166534;
        }
        .btn-ink {
            background-color: #111312;
            color: #ffffff;
        }
        .btn-ink:hover {
            background-color: #262b28;
        }
        html.dark .btn-ink {
            background-color: #f1f3f1;
            color: #111312;
        }
        html.dark .btn-ink:hover {
            background-color: #d9dfd9;
        }
        .nav-active {
            background-color: #f0f5f1;
            color: #14532d;
            border-left: 3px solid #15803d;
        }
        html.dark .nav-active {
            background-color: #1c2620;
            color: #4ade80;
            border-left: 3px solid #22c55e;
        }
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="font-sans min-h-screen flex flex-col lg:flex-row antialiased">
    {{-- Mobile Backdrop --}}
    <div id="sidebarOverlay" onclick="closeAdminSidebar()" class="hidden fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

    {{-- Left Navigation Rail --}}
    <aside id="sidebar" class="panel border-y-0 border-l-0 fixed lg:sticky lg:top-0 inset-y-0 left-0 z-40 w-60 h-screen flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-150 shrink-0">
        {{-- Club Header --}}
        <div class="h-16 px-5 border-b divider flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="w-8 h-8 shrink-0">
                    @if (file_exists(public_path('images/logo-ukm-futsal.png')))
                        <img src="{{ asset('images/logo-ukm-futsal.png') }}" alt="UKM Futsal" class="w-full h-full object-contain">
                    @else
                        <img src="{{ asset('images/logo-ukm-futsal.svg') }}" alt="UKM Futsal" class="w-full h-full object-contain">
                    @endif
                </div>
                <div class="leading-none">
                    <div class="font-display text-lg font-extrabold tracking-wide uppercase">UKM Futsal</div>
                    <div class="text-[10px] font-semibold uppercase tracking-[0.12em] text-[#636661] dark:text-[#8c968f] mt-0.5">Pengurus</div>
                </div>
            </a>
            <button type="button" onclick="closeAdminSidebar()" class="lg:hidden p-1 text-[#636661] hover:text-black dark:hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Menu Links --}}
        <nav class="flex-1 py-4 overflow-y-auto text-[13px]">
            <p class="px-5 pb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-[#7c807a]">Menu Utama</p>
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-5 py-2.5 font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'nav-active' : 'border-l-[3px] border-transparent text-[#4b4f4a] dark:text-[#aeb6b0] hover:bg-[#f6f6f3] dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3"/>
                </svg>
                <span>Ringkasan</span>
            </a>

            <p class="px-5 pt-5 pb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-[#7c807a]">Data Master</p>
            <a href="{{ route('admin.periods.index') }}"
               class="flex items-center gap-3 px-5 py-2.5 font-semibold transition {{ request()->routeIs('admin.periods.*') ? 'nav-active' : 'border-l-[3px] border-transparent text-[#4b4f4a] dark:text-[#aeb6b0] hover:bg-[#f6f6f3] dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Periode</span>
            </a>
            <a href="{{ route('admin.members.index') }}"
               class="flex items-center gap-3 px-5 py-2.5 font-semibold transition {{ request()->routeIs('admin.members.*') ? 'nav-active' : 'border-l-[3px] border-transparent text-[#4b4f4a] dark:text-[#aeb6b0] hover:bg-[#f6f6f3] dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Anggota</span>
            </a>
            <a href="{{ route('admin.criteria.index') }}"
               class="flex items-center gap-3 px-5 py-2.5 font-semibold transition {{ request()->routeIs('admin.criteria.*') ? 'nav-active' : 'border-l-[3px] border-transparent text-[#4b4f4a] dark:text-[#aeb6b0] hover:bg-[#f6f6f3] dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
                <span>Kriteria & Bobot</span>
            </a>

            <p class="px-5 pt-5 pb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-[#7c807a]">Operasional</p>
            <a href="{{ route('admin.sessions.index') }}"
               class="flex items-center gap-3 px-5 py-2.5 font-semibold transition {{ request()->routeIs('admin.sessions.*') ? 'nav-active' : 'border-l-[3px] border-transparent text-[#4b4f4a] dark:text-[#aeb6b0] hover:bg-[#f6f6f3] dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
                <span>Sesi & QR</span>
            </a>
            <a href="{{ route('admin.assessments.index') }}"
               class="flex items-center gap-3 px-5 py-2.5 font-semibold transition {{ request()->routeIs('admin.assessments.*') ? 'nav-active' : 'border-l-[3px] border-transparent text-[#4b4f4a] dark:text-[#aeb6b0] hover:bg-[#f6f6f3] dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <span>Input Nilai</span>
            </a>
            <a href="{{ route('admin.saw.index') }}"
               class="flex items-center gap-3 px-5 py-2.5 font-semibold transition {{ request()->routeIs('admin.saw.*') ? 'nav-active' : 'border-l-[3px] border-transparent text-[#4b4f4a] dark:text-[#aeb6b0] hover:bg-[#f6f6f3] dark:hover:bg-white/5' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span>Klasemen & PDF</span>
            </a>
        </nav>

        {{-- Account Footer --}}
        <div class="p-4 border-t divider">
            <div class="text-xs font-bold truncate">{{ auth()->user()->name }}</div>
            <div class="text-[11px] text-[#636661] dark:text-[#8c968f] font-mono mb-3">{{ auth()->user()->username }}</div>
            <a href="{{ route('password.edit') }}" class="block w-full text-center py-2 px-3 mb-2 rounded-md border divider text-xs font-semibold text-[#4b4f4a] dark:text-[#c7cec9] hover:border-[#15803d] transition">
                Ubah Password
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-md border divider text-xs font-semibold text-[#4b4f4a] dark:text-[#c7cec9] hover:border-red-600 hover:text-red-700 dark:hover:text-red-400 transition cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Area --}}
    <div class="flex-1 min-w-0 flex flex-col">
        {{-- Top Bar --}}
        <header class="h-16 sticky top-0 z-20 px-4 sm:px-8 bg-[#f4f4f1]/95 dark:bg-[#0e110f]/95 backdrop-blur-sm border-b divider flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="openAdminSidebar()" class="lg:hidden p-1.5 rounded-md panel cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h1 class="font-display text-2xl sm:text-[26px] font-extrabold tracking-tight uppercase leading-none truncate">
                        @yield('page-title', 'Ringkasan')
                    </h1>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <button type="button" id="themeToggle" aria-label="Ganti Tema"
                        class="panel w-9 h-9 rounded-md flex items-center justify-center hover:border-[#15803d] transition cursor-pointer">
                    <svg id="iconMoon" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                    </svg>
                    <svg id="iconSun" class="w-4 h-4 hidden text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M4.22 4.22l1.06 1.06M18.72 18.72l1.06 1.06M3 12h1.5M19.5 12H21M4.22 19.78l1.06-1.06M18.72 5.28l1.06-1.06M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                    </svg>
                </button>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 px-4 sm:px-8 py-6">
            <div class="max-w-6xl mx-auto">
                @hasSection('page-subtitle')
                    <p class="text-sm text-[#636661] dark:text-[#8c968f] mb-5">@yield('page-subtitle')</p>
                @endif

                @if (auth()->check() && auth()->user()->must_change_password && ! request()->routeIs('password.*'))
                    <div class="mb-5 border-l-4 border-amber-500 bg-amber-50 dark:bg-amber-950/35 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm text-amber-900 dark:text-amber-200">
                        <span><strong>Keamanan Akun:</strong> Anda masih memakai password default. Segera ganti password Anda.</span>
                        <a href="{{ route('password.edit') }}" class="px-3 py-1.5 rounded-sm bg-[#111312] text-white text-xs font-bold uppercase tracking-wider w-fit">Ubah Password</a>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-5 border-l-4 border-[#15803d] bg-[#f0f7f2] dark:bg-[#14261b] px-4 py-3 text-sm font-medium text-[#14532d] dark:text-[#86efac]">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 border-l-4 border-red-600 bg-red-50 dark:bg-red-950/40 px-4 py-3 text-sm font-medium text-red-800 dark:text-red-300">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 border-l-4 border-red-600 bg-red-50 dark:bg-red-950/40 px-4 py-3 text-sm text-red-800 dark:text-red-300">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function openAdminSidebar() {
            document.getElementById('sidebar').classList.remove('-translate-x-full');
            document.getElementById('sidebarOverlay').classList.remove('hidden');
        }
        function closeAdminSidebar() {
            document.getElementById('sidebar').classList.add('-translate-x-full');
            document.getElementById('sidebarOverlay').classList.add('hidden');
        }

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
