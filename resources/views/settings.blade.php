@extends('layouts.app')

@section('title', 'Pengaturan Sistem & Personalisasi')
@section('meta_description', 'Customize physical dashboard behaviors, toggle light mode forest templates and simulate active IoT sensor events')

@section('content')
<div class="space-y-6 w-full flex flex-col justify-start">
    
    {{-- Header --}}
    <header class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors select-none w-full animate-fade-in">
        <h2 class="text-xl font-black text-forest-primary dark:text-forest-mint flex items-center gap-2">
            <i data-lucide="settings" class="w-5 h-5 text-forest-accent animate-spin" style="animation-duration: 8s;"></i>
            <span>Pengaturan Sistem & Personalisasi</span>
        </h2>
        <p class="text-xs text-slate-400 mt-1">
            Customize physical dashboard behaviors, toggle light mode forest templates and simulate active IoT sensor events
        </p>
    </header>

    {{-- Grid Split Layout --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
        
        {{-- Column 1: Appearance & Personal Profile --}}
        <div class="space-y-6 w-full">
            
            {{-- Theme customization widget --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors space-y-4 select-none shadow-sm">
                <h3 class="text-sm font-extrabold text-forest-primary dark:text-forest-mint flex items-center gap-2 border-b border-slate-100 dark:border-slate-800 pb-2.5">
                    <i data-lucide="sun" class="w-4 h-4"></i>
                    <span>Tema Dashboard Visual</span>
                </h3>

                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                    Ubah palette dasar. Forest Green merupakan template dasar light mode, dan Midnight Forest merupakan palette dasar adaptif dark mode yang ramah mata.
                </p>

                <div class="grid grid-cols-2 gap-4 pt-1">
                    {{-- Light Mode --}}
                    <button onclick="setDashboardTheme(false)" id="themeBtnLight" class="p-4 rounded-xl border text-left cursor-pointer transition-all flex flex-col gap-2 select-none bg-transparent outline-none">
                        <div class="flex justify-between items-center w-full">
                            <i data-lucide="sun" class="text-amber-500 w-5 h-5"></i>
                            <span id="indicatorLight" class="w-2 h-2 rounded-full bg-forest-accent hidden"></span>
                        </div>
                        <div>
                            <span class="block text-xs font-black text-slate-800 dark:text-slate-205 leading-none">Green Forest</span>
                            <span class="block text-[9px] text-slate-400 font-bold mt-1.5">Suhu terang, asri</span>
                        </div>
                    </button>

                    {{-- Dark Mode --}}
                    <button onclick="setDashboardTheme(true)" id="themeBtnDark" class="p-4 rounded-xl border text-left cursor-pointer transition-all flex flex-col gap-2 select-none bg-transparent outline-none">
                        <div class="flex justify-between items-center w-full">
                            <i data-lucide="moon" class="text-forest-mint w-5 h-5"></i>
                            <span id="indicatorDark" class="w-2 h-2 rounded-full bg-forest-mint hidden"></span>
                        </div>
                        <div>
                            <span class="block text-xs font-black text-slate-800 dark:text-slate-205 leading-none">Midnight Forest</span>
                            <span class="block text-[9px] text-slate-400 font-bold mt-1.5">Eye-safe, hemat daya</span>
                        </div>
                    </button>
                </div>
            </div>

            {{-- Admin profile setting --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors space-y-4 shadow-sm">
                <h3 class="text-sm font-extrabold text-forest-primary dark:text-forest-mint flex items-center gap-2 select-none border-b border-slate-105 dark:border-slate-800 pb-2.5">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    <span>Profil Administrator Utama</span>
                </h3>

                <form action="{{ route('settings.profile') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5 select-none text-xs">
                        <label class="block text-[9px] font-black uppercase text-slate-400">Panggil Nama Admin</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ $adminName }}"
                            class="w-full bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 p-2.5 rounded-xl text-xs font-bold text-slate-850 dark:text-slate-100 transition-colors outline-none"
                            required
                        />
                    </div>

                    <div class="space-y-1.5 select-none text-xs">
                        <label class="block text-[9px] font-black uppercase text-slate-400">Email Akun Pendidik / Operator</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ $adminEmail }}"
                            class="w-full bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 p-2.5 rounded-xl text-xs font-bold text-slate-850 dark:text-slate-100 transition-colors outline-none"
                            required
                        />
                    </div>

                    <button
                        type="submit"
                        class="bg-forest-accent hover:bg-forest-primary text-white font-extrabold text-xs px-5 py-2.5 rounded-xl transition-all border-none outline-none cursor-pointer"
                    >
                        Perbarui Informasi Profil
                    </button>
                </form>
            </div>

        </div>

        {{-- Column 2: IoT Sensor & Alert Event Simulators --}}
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors space-y-4 w-full shadow-sm">
            <h3 class="text-sm font-extrabold text-forest-primary dark:text-forest-mint flex items-center gap-2 select-none border-b border-slate-100 dark:border-slate-800 pb-2.5">
                <i data-lucide="zap" class="w-4 h-4 text-forest-accent"></i>
                <span>Smart City IoT Event Simulators</span>
            </h3>

            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                Gunakan penguji simulasi di bawah ini untuk mendorong anomali telemetri secara instan ke server CommandCenter. Ini memicu visual penanda koordinat merah dan notifikasi audio sensor.
            </p>

            <div class="space-y-3 pt-2">
                
                {{-- Alarm Overflow --}}
                <div class="p-4 bg-red-50/50 dark:bg-red-950/10 border border-red-100 dark:border-red-900/50 rounded-xl flex items-center justify-between gap-4 transition-colors">
                    <div class="flex items-center gap-3 text-xs">
                        <div class="p-2.5 bg-red-650 text-white rounded-lg shrink-0">
                            <i data-lucide="flame" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <span class="block text-xs font-black text-slate-800 dark:text-white">Push Full-Bin Overflow (102%)</span>
                            <span class="block text-[10px] text-slate-400 font-bold mt-1">Triggers instant SCBD BIN-402 alarm</span>
                        </div>
                    </div>
                    <form action="{{ route('settings.simulate') }}" method="POST" class="shrink-0 select-none">
                        @csrf
                        <input type="hidden" name="type" value="overflow" />
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-extrabold text-[10px] px-3.5 py-2.5 rounded-xl transition-all shadow-sm shrink-0 uppercase tracking-wider cursor-pointer border-none outline-none select-none text-center">
                            FIRE ALARM
                        </button>
                    </form>
                </div>

                {{-- Alarm Heat Spike --}}
                <div class="p-4 bg-amber-50/50 dark:bg-amber-955/10 border border-amber-100 dark:border-amber-900/50 rounded-xl flex items-center justify-between gap-4 transition-colors">
                    <div class="flex items-center gap-3 text-xs select-none">
                        <div class="p-2.5 bg-amber-500 text-white rounded-lg shrink-0">
                            <i data-lucide="flame" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <span class="block text-xs font-black text-slate-800 dark:text-white">Push Thermal Spill (48°C)</span>
                            <span class="block text-[10px] text-slate-400 font-bold mt-1">Triggers heating temperature anomaly</span>
                        </div>
                    </div>
                    <form action="{{ route('settings.simulate') }}" method="POST" class="shrink-0 select-none">
                        @csrf
                        <input type="hidden" name="type" value="thermal" />
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-[10px] px-3.5 py-2.5 rounded-xl transition-all shadow-sm shrink-0 uppercase tracking-wider cursor-pointer border-none outline-none select-none text-center">
                            FIRE ALARM
                        </button>
                    </form>
                </div>

                {{-- Alarm Battery --}}
                <div class="p-4 bg-slate-55/50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 rounded-xl flex items-center justify-between gap-4 transition-colors">
                    <div class="flex items-center gap-3 text-xs select-none">
                        <div class="p-2.5 bg-slate-200 dark:bg-slate-750 text-slate-650 dark:text-slate-100 rounded-lg shrink-0">
                            <i data-lucide="battery" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <span class="block text-xs font-black text-slate-800 dark:text-white">Push Low Volts Battery (3.1V)</span>
                            <span class="block text-[10px] text-slate-400 font-bold mt-1">Trigger weak modules battery pings</span>
                        </div>
                    </div>
                    <form action="{{ route('settings.simulate') }}" method="POST" class="shrink-0 select-none">
                        @csrf
                        <input type="hidden" name="type" value="battery" />
                        <button type="submit" class="bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white font-extrabold text-[10px] px-3.5 py-2.5 rounded-xl transition-all shadow-sm shrink-0 uppercase tracking-wider cursor-pointer border-none outline-none select-none text-center">
                            FIRE ALARM
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    // Theme UI settings
    const setDashboardTheme = (isDark) => {
        const root = document.documentElement;
        
        if (isDark) {
            root.classList.add('dark');
            localStorage.setItem('eco_trash_dark_mode', 'true');
        } else {
            root.classList.remove('dark');
            localStorage.setItem('eco_trash_dark_mode', 'false');
        }
        updateThemeUI(isDark);
        
        // Match header toggle button icon
        const moonIcon = document.querySelector('#theme-toggle .moon-icon');
        const sunIcon = document.querySelector('#theme-toggle .sun-icon');
        // Actually header script re-evaluates Lucide, we can just trigger a header toggle click or reload, but let's refresh page variables for simplicity!
        window.location.reload();
    };

    const updateThemeUI = (isDark) => {
        const btnLight = document.getElementById('themeBtnLight');
        const btnDark = document.getElementById('themeBtnDark');
        const indLight = document.getElementById('indicatorLight');
        const indDark = document.getElementById('indicatorDark');

        if (isDark) {
            btnDark.className = "p-4 rounded-xl border text-left cursor-pointer transition-all flex flex-col gap-2 select-none border-forest-mint bg-forest-mint/5 ring-4 ring-forest-mint/10 w-full";
            btnLight.className = "p-4 rounded-xl border text-left cursor-pointer transition-all flex flex-col gap-2 select-none border-slate-250 dark:border-slate-800 bg-slate-50 dark:bg-slate-850 hover:bg-slate-100/50 w-full";
            indDark.classList.remove('hidden');
            indLight.classList.add('hidden');
        } else {
            btnLight.className = "p-4 rounded-xl border text-left cursor-pointer transition-all flex flex-col gap-2 select-none border-forest-accent bg-forest-accent/5 ring-4 ring-forest-mint/30 w-full";
            btnDark.className = "p-4 rounded-xl border text-left cursor-pointer transition-all flex flex-col gap-2 select-none border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-850 hover:bg-slate-100/50 w-full";
            indLight.classList.remove('hidden');
            indDark.classList.add('hidden');
        }
    };

    // Initialize UI on load
    const isDark = document.documentElement.classList.contains('dark');
    updateThemeUI(isDark);
</script>
@endpush
