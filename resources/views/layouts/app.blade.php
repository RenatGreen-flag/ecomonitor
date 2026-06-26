<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Eco Monitor') | Pusat Komando</title>
    <meta name="description" content="@yield('meta_description', 'EcoMonitor - Sistem Pengelolaan Sampah Cerdas untuk Kota yang Lebih Bersih')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    {{-- Google Fonts: Plus Jakarta Sans & JetBrains Mono --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet" />
    
    {{-- Lucide Icons CDN --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- Tailwind Config --}}
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "forest-primary": "#012d1d",
                        "forest-accent": "#0e6c4a",
                        "forest-mint": "#a0f4c8",
                        "forest-mint-dark": "#19724f",
                        "forest-mint-light": "#c1ecd4",
                        "forest-bg-light": "#f8faf9",
                        "forest-bg-dark": "#081c15",
                        
                        // Keep legacy colors for compatibility
                        "tertiary": "#6a5f0e",
                        "on-primary-container": "#ffffff",
                        "on-secondary": "#ffffff",
                        "surface-bright": "#f8f9fa",
                        "surface-container-highest": "#e1e3e4",
                        "background": "#f8f9fa",
                        "surface-tint": "#2e6b1c",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#484000",
                        "error": "#ba1a1a",
                        "primary-fixed-dim": "#94d87b",
                        "tertiary-container": "#baac56",
                        "inverse-on-surface": "#f0f1f2",
                        "primary-container": "#468432",
                        "on-error-container": "#93000a",
                        "secondary-container": "#b4f48a",
                        "on-secondary-fixed-variant": "#215100",
                        "surface-container-high": "#e7e8e9",
                        "inverse-primary": "#94d87b",
                        "surface-variant": "#e1e3e4",
                        "primary-fixed": "#aff594",
                        "primary": "#2d6a1b",
                        "on-secondary-fixed": "#092100",
                        "surface": "#f8f9fa",
                        "secondary": "#356b10",
                        "on-tertiary-fixed": "#201c00",
                        "inverse-surface": "#2e3132",
                        "on-error": "#ffffff",
                        "surface-container-low": "#f3f4f5",
                        "on-surface": "#191c1d",
                        "on-background": "#191c1d",
                        "on-tertiary-fixed-variant": "#504700",
                        "on-primary-fixed-variant": "#145202",
                        "tertiary-fixed": "#f4e487",
                        "outline": "#717a6b",
                        "surface-container": "#edeeef",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed": "#042100",
                        "secondary-fixed": "#b4f48a",
                        "on-surface-variant": "#41493c",
                        "error-container": "#ffdad6",
                        "on-primary": "#ffffff",
                        "tertiary-fixed-dim": "#d6c86e",
                        "outline-variant": "#c1c9b8",
                        "surface-dim": "#d9dadb",
                        "secondary-fixed-dim": "#99d771",
                        "on-secondary-container": "#3a7117"
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "3xl": "1.5rem",
                        "full": "9999px"
                    },
                    fontFamily: {
                        "sans": ["Plus Jakarta Sans", "sans-serif"],
                        "mono": ["JetBrains Mono", "monospace"],
                    }
                },
            },
        }
    </script>

    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .dark .glass-panel {
            background: rgba(13, 27, 22, 0.85);
            border-color: rgba(65, 100, 80, 0.2);
        }
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .soft-shadow {
            box-shadow: 0 4px 20px -2px rgba(14, 108, 74, 0.08);
        }
        .dark .soft-shadow {
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.4);
        }
        .marker-pulse { animation: pulse 2s infinite; }
        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
    @stack('styles')
    
    <script>
        // Inline theme helper to avoid FOUC
        if (localStorage.getItem('eco_trash_dark_mode') === 'true' || 
            (!('eco_trash_dark_mode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-[#f8faf9] dark:bg-[#081c15] text-slate-800 dark:text-slate-100 font-sans min-h-screen transition-colors duration-300 flex">

    {{-- Sidebar Backdrop for Mobile --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden transition-opacity duration-300 opacity-0"></div>

    {{-- Sidebar Navigation --}}
    <aside id="main-sidebar" class="fixed left-0 top-0 h-screen w-64 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col py-6 px-4 z-40 transition-all duration-300 -translate-x-full lg:translate-x-0">
        {{-- Brand & Heading --}}
        <div class="mb-8 px-2 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <span class="text-2xl">🍃</span>
                <div>
                    <h1 class="text-lg font-extrabold text-forest-primary dark:text-forest-mint tracking-tight leading-none">
                        Eco Monitor
                    </h1>
                    <p class="text-[9px] text-slate-400 dark:text-slate-500 font-extrabold tracking-widest mt-1.5 uppercase select-none">
                        Pusat Komando
                    </p>
                </div>
            </div>
            <button id="sidebar-close" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full lg:hidden text-slate-500 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        {{-- Primary Links --}}
        <nav class="flex-grow space-y-1.5 overflow-y-auto hide-scrollbar">
            <a href="{{ route('dashboard') }}" class="w-full flex items-center gap-3.5 px-4 py-3 rounded-xl font-bold transition-all text-sm select-none {{ request()->routeIs('dashboard') ? 'text-forest-accent dark:text-forest-mint border-r-4 border-forest-accent dark:border-forest-mint bg-forest-accent/10 dark:bg-forest-mint/10' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="w-4.5 h-4.5"></i>
                <span>Dasbor</span>
            </a>
            
            <a href="{{ route('citizens.index') }}" class="w-full flex items-center gap-3.5 px-4 py-3 rounded-xl font-bold transition-all text-sm select-none {{ request()->routeIs('citizens.index') ? 'text-forest-accent dark:text-forest-mint border-r-4 border-forest-accent dark:border-forest-mint bg-forest-accent/10 dark:bg-forest-mint/10' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                <i data-lucide="users" class="w-4.5 h-4.5"></i>
                <span>Pengguna</span>
            </a>
            
            <a href="{{ route('trucks.index') }}" class="w-full flex items-center gap-3.5 px-4 py-3 rounded-xl font-bold transition-all text-sm select-none {{ request()->routeIs('trucks.index') || request()->routeIs('jadwal') ? 'text-forest-accent dark:text-forest-mint border-r-4 border-forest-accent dark:border-forest-mint bg-forest-accent/10 dark:bg-forest-mint/10' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                <i data-lucide="truck" class="w-4.5 h-4.5"></i>
                <span>Truk</span>
            </a>
            
            <a href="{{ route('sensors.index') }}" class="w-full flex items-center gap-3.5 px-4 py-3 rounded-xl font-bold transition-all text-sm select-none {{ request()->routeIs('sensors.index') || request()->routeIs('statistik') ? 'text-forest-accent dark:text-forest-mint border-r-4 border-forest-accent dark:border-forest-mint bg-forest-accent/10 dark:bg-forest-mint/10' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                <i data-lucide="cpu" class="w-4.5 h-4.5"></i>
                <span>Sensor</span>
            </a>
            
            <a href="{{ route('settings.index') }}" class="w-full flex items-center gap-3.5 px-4 py-3 rounded-xl font-bold transition-all text-sm select-none {{ request()->routeIs('settings.index') ? 'text-forest-accent dark:text-forest-mint border-r-4 border-forest-accent dark:border-forest-mint bg-forest-accent/10 dark:bg-forest-mint/10' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                <i data-lucide="settings" class="w-4.5 h-4.5"></i>
                <span>Pengaturan</span>
            </a>
        </nav>

        {{-- Sidebar Footer --}}
        <div class="mt-auto space-y-4 pt-4 border-t border-slate-100 dark:border-slate-800">
            <a href="{{ route('peta-lokasi') }}" class="w-full py-3.5 px-4 rounded-xl font-extrabold shadow-sm flex items-center justify-center gap-2 active:scale-95 transition-all text-xs tracking-wider select-none border border-forest-accent bg-forest-accent hover:bg-forest-primary text-white">
                <i data-lucide="map" class="w-4 h-4"></i>
                <span>PETA GIS LANGSUNG</span>
            </a>

            <div class="space-y-1">
                <a href="{{ route('complaints.index') }}" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-550 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition-colors select-none">
                    <i data-lucide="help-circle" class="w-4.5 h-4.5"></i>
                    <span>Portal Pengaduan</span>
                </a>
                
                <a href="#" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-red-500 hover:bg-red-50 dark:hover:bg-red-950/20 text-xs font-bold transition-colors select-none">
                    <i data-lucide="log-out" class="w-4.5 h-4.5"></i>
                    <span>Keluar Akun</span>
                </a>
            </div>
        </div>
    </aside>

    {{-- Main Content Window --}}
    <main class="flex-1 lg:pl-64 min-h-screen relative flex flex-col w-full overflow-x-hidden">
        {{-- Floating Ambient Blur Lights --}}
        <div class="absolute top-[10%] right-[5%] w-[450px] h-[450px] bg-emerald-500/5 dark:bg-emerald-500/5 blur-[120px] rounded-full pointer-events-none select-none z-0"></div>
        <div class="absolute bottom-[10%] left-[5%] w-[400px] h-[400px] bg-forest-mint/5 dark:bg-forest-mint/5 blur-[100px] rounded-full pointer-events-none select-none z-0"></div>

        {{-- Top Float Header --}}
        <header class="sticky top-0 bg-white/70 dark:bg-slate-900/40 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 px-6 py-4 flex justify-between items-center z-30 transition-colors">
            <div class="flex items-center gap-3 select-none">
                <button id="sidebar-toggle" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full lg:hidden text-slate-650 dark:text-slate-300 flex items-center justify-center shrink-0 cursor-pointer">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="flex items-center gap-2">
                    <span class="text-xl">🏛️</span>
                    <span class="font-extrabold text-xs text-slate-500 dark:text-slate-400 hidden sm:inline">
                        Pusat Koordinasi Kota Satu JKT • Sektor Slipi
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                {{-- Theme Switch Button --}}
                <button id="theme-toggle" class="p-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl transition-all shadow-sm cursor-pointer flex items-center justify-center">
                    <i data-lucide="moon" class="w-4 h-4 dark:hidden"></i>
                    <i data-lucide="sun" class="w-4 h-4 hidden dark:block text-amber-400"></i>
                </button>

                {{-- User Profile Card --}}
                @php
                    $adminName = \App\Models\User::first()?->name ?? 'Admin Utama';
                @endphp
                <div class="flex items-center gap-2.5 select-none">
                    <div class="w-9 h-9 bg-forest-primary text-forest-mint rounded-full ring-2 ring-forest-mint-light/40 flex items-center justify-center font-extrabold text-sm border-none shadow uppercase">
                        {{ substr($adminName, 0, 2) }}
                    </div>
                    <div class="text-left leading-none hidden sm:block">
                        <span class="block text-xs font-black text-slate-900 dark:text-white">
                            {{ $adminName }}
                        </span>
                        <span class="text-[10px] text-slate-400 font-extrabold mt-1">Komando Admin</span>
                    </div>
                </div>
            </div>
        </header>

        {{-- Dynamic Blade Content --}}
        <div class="flex-grow p-6 lg:p-8 relative z-10 w-full max-w-7xl mx-auto flex flex-col justify-start">
            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/50 p-4 rounded-xl text-xs font-bold flex items-center gap-2.5 animate-pulse shadow-sm">
                    <i data-lucide="shield-check" class="w-4.5 h-4.5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </div>

        {{-- Footer --}}
        <footer class="mt-auto p-6 border-t border-slate-200 dark:border-slate-800/80 bg-white/40 dark:bg-slate-900/10 text-center relative z-10 select-none">
            <p class="text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider">&copy; {{ date('Y') }} Sistem Eco Monitor &bull; Manajemen Sampah Presisi untuk Kota yang Lebih Cerdas</p>
        </footer>
    </main>

    {{-- Live Updates Pill --}}
    <div class="fixed bottom-4 right-4 flex items-center gap-2 bg-slate-900 dark:bg-slate-800 text-white dark:text-forest-mint px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-wider shadow-2xl z-40 select-none border border-slate-850 dark:border-slate-700/60">
        <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-ping"></span>
        <span>Pembaruan Langsung Aktif</span>
    </div>

    {{-- Layout Scripts --}}
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Dark Mode Logic
        const themeToggle = document.getElementById('theme-toggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                const isDark = document.documentElement.classList.contains('dark');
                if (isDark) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('eco_trash_dark_mode', 'false');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('eco_trash_dark_mode', 'true');
                }
            });
        }

        // Sidebar Toggle Script for Mobile
        const sidebar = document.getElementById('main-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const toggleBtn = document.getElementById('sidebar-toggle');
        const closeBtn = document.getElementById('sidebar-close');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            setTimeout(() => {
                backdrop.classList.add('opacity-100');
            }, 10);
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0');
            setTimeout(() => {
                backdrop.classList.add('hidden');
                backdrop.classList.remove('opacity-0');
            }, 300);
        }

        if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (backdrop) backdrop.addEventListener('click', closeSidebar);

        // Click micro-animations on buttons
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('mousedown', () => { el.style.transform = 'scale(0.97)'; });
            el.addEventListener('mouseup', () => { el.style.transform = 'scale(1)'; });
            el.addEventListener('mouseleave', () => { el.style.transform = 'scale(1)'; });
        });
    </script>
    @stack('scripts')
</body>
</html>
