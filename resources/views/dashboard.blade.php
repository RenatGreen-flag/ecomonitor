@extends('layouts.app')

@section('title', 'Pusat Monitoring Sampah')
@section('meta_description', 'Pusat Komando utama - Sistem Monitoring Sampah Cerdas')

@section('content')
<div class="space-y-6 w-full">
    
    {{-- Header Banner --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors">
        <div>
            <h2 class="text-2xl font-black text-forest-primary dark:text-forest-mint">
                Pusat Monitoring Sampah
            </h2>
            <p class="text-slate-500 text-sm mt-1">
                Jaringan Komando Kota Cerdas Eco-Tech • Area Metro SCBD
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-3 py-1.5 rounded-full font-bold flex items-center gap-1.5 select-none animate-pulse">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Server Komando Aktif
            </span>
            <button onclick="window.location.reload();" class="p-2 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer text-slate-650 dark:text-slate-400 flex items-center justify-center">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
            </button>
        </div>
    </header>

    {{-- Dangerous Warning Alert row --}}
    @if(count($warnings) > 0)
        @php
            $criticalWarn = $warnings->firstWhere('severity', 'critical') ?? $warnings->first();
        @endphp
        <section class="bg-red-50 dark:bg-red-950/20 text-red-900 dark:text-red-350 p-5 rounded-2xl border border-red-200 dark:border-red-900/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 animate-fade-in relative z-20">
            <div class="flex items-start gap-3.5">
                <div class="bg-red-600 text-white p-2.5 rounded-xl shrink-0 animate-bounce shadow-md">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-slate-900 dark:text-white leading-tight">
                        {{ $criticalWarn->title }}
                    </h4>
                    <p class="text-xs text-slate-500 dark:text-slate-405 mt-1">
                        {{ $criticalWarn->description }}
                    </p>
                </div>
            </div>
            <div class="flex gap-2 w-full md:w-auto self-stretch md:self-auto shrink-0">
                <form action="{{ route('sensors.acknowledge-warning', $criticalWarn->id) }}" method="POST" class="flex-1 md:flex-none">
                    @csrf
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-extrabold text-xs px-4 py-2.5 rounded-xl shadow-md transition-all cursor-pointer text-center border-none outline-none">
                        KONFIRMASI ALARM
                    </button>
                </form>
                <a href="{{ route('trucks.index') }}" class="bg-white hover:bg-red-50 text-red-600 border border-red-200 font-extrabold text-xs px-4 py-2.5 rounded-xl transition-all cursor-pointer flex-1 md:flex-none text-center flex items-center justify-center">
                    KIRIM KENDARAAN PERBAIKAN
                </a>
            </div>
        </section>
    @endif

    {{-- Grid Layout --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 w-full">
        
        {{-- Column 1: Interactive GIS Digital Map & Volume charts --}}
        <div class="xl:col-span-8 flex flex-col gap-6 w-full">
            
            {{-- GIS Map Widget --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800/80 overflow-hidden transition-colors flex flex-col h-[520px] w-full">
                <div class="p-5 border-b border-slate-200 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50 flex justify-between items-center select-none">
                    <div>
                        <h3 class="font-extrabold text-forest-primary dark:text-forest-mint text-base">
                            Mesin Rute Interaktif GIS
                        </h3>
                        <p class="text-xs text-slate-500">
                            Pelacakan koordinat tempat sampah warga secara langsung & pemetaan jalur armada
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button id="optimizeBtn" class="bg-forest-accent hover:bg-forest-primary text-white font-extrabold text-xs px-4 py-2.5 rounded-xl shadow-sm hover:shadow active:scale-95 transition-all flex items-center gap-1.5 cursor-pointer">
                            <i data-lucide="zap" class="w-3.5 h-3.5" id="optimizeIcon"></i>
                            <span id="optimizeText">Optimasi Rute</span>
                        </button>
                        <button id="clearPathBtn" class="text-xs text-red-650 hover:text-red-700 bg-red-50 hover:bg-red-100 font-extrabold px-3 py-2.5 rounded-xl transition-all cursor-pointer hidden">
                            Hapus Jalur
                        </button>
                    </div>
                </div>

                {{-- Map Canvas --}}
                <div class="flex-1 relative bg-slate-950 overflow-hidden select-none">
                    {{-- Grid matrix --}}
                    <div class="absolute inset-0 bg-[radial-gradient(#14532d_1px,transparent_1px)] [background-size:16px_16px] opacity-15"></div>
                    
                    {{-- City map overlay --}}
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDviLv7ntTNf8swTosBlO7lO7lXU_IMYeDvQiAbheHOfKRKE_toJ4yUj2KVJ2HgzEdqXxwjEOT5m7SBYgB_X4yLl-CaZTsfJB__euduRf1Gnw6vSsJBHuuPkTnbaT8lb-bMpddmgIcDH74Lsim9uI-mEuVi6wVXcCQoQqT-1NDmQWDKK0ngChI8uTUAWa7RaAg5_HnLCVhu7UhYfhmGc8N5li97vPRt5LKlVML1h90QwyhYRddogwszXU5KnUa6X6wum3zlMpJ_8as" 
                         alt="City Map Grid" 
                         id="mapImage"
                         class="absolute inset-0 w-full h-full object-cover opacity-20 grayscale brightness-150 transition-transform duration-500"
                         style="transform: scale(1.0);"
                         referrerpolicy="no-referrer" />

                    {{-- SVG Paths --}}
                    <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 600 380">
                        {{-- Glowing optimized route paths (shown on optimize click) --}}
                        <path id="optimizedPath" d="M 120 260 L 340 310 L 250 140 L 480 100" fill="none" stroke="#ef4444" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="8 8" class="hidden" style="filter: drop-shadow(0 0 8px rgba(239, 68, 68, 0.8));" />
                        <path id="optimizedPathGlow" d="M 120 260 L 340 310 L 250 140 L 480 100" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" class="hidden" opacity="0.5" />
                        
                        {{-- Normal en-route lines --}}
                        <path d="M 40 200 Q 180 180 340 310" fill="none" stroke="#10b981" stroke-width="1.5" opacity="0.3" stroke-dasharray="4 4" />
                        <path d="M 250 140 Q 360 40 480 100" fill="none" stroke="#10b981" stroke-width="1.5" opacity="0.3" stroke-dasharray="4 4" />
                        
                        {{-- Animated truck nodes --}}
                        <circle cx="160" cy="190" r="5" fill="#10b981" class="animate-pulse" />
                        <circle cx="410" cy="85" r="4" fill="#ef4444" class="animate-pulse" />
                    </svg>

                    {{-- Coordinates pins --}}
                    @php
                        // Set representative coordinate pins matching WebMonitorIOT mock locations
                        $pinCoords = [
                            'BIN-402' => ['x' => 120, 'y' => 260, 'name' => 'SCBD Unit 12'],
                            'BIN-108' => ['x' => 250, 'y' => 140, 'name' => 'Plaza Indonesia South'],
                            'BIN-215' => ['x' => 400, 'y' => 210, 'name' => 'Kuningan Park'],
                            'BIN-118' => ['x' => 480, 'y' => 100, 'name' => 'Central Park Entrance'],
                            'BIN-042' => ['x' => 340, 'y' => 310, 'name' => 'Jl. Gatot Subroto 34'],
                        ];
                    @endphp

                    @foreach($sensors as $s)
                        @if(isset($pinCoords[$s->id]))
                            @php
                                $coord = $pinCoords[$s->id];
                                $x = ($coord['x'] / 600) * 100;
                                $y = ($coord['y'] / 380) * 100;
                                
                                $isTempAlert = ($s->id === 'BIN-118');
                                
                                $colorClass = 'bg-emerald-500';
                                $borderClass = 'ring-emerald-500/40';
                                if ($isTempAlert) {
                                    $colorClass = 'bg-amber-500';
                                    $borderClass = 'ring-amber-500/40';
                                } elseif ($s->fillLevel >= 90) {
                                    $colorClass = 'bg-red-500 animate-pulse';
                                    $borderClass = 'ring-red-500/60';
                                } elseif ($s->fillLevel >= 80) {
                                    $colorClass = 'bg-amber-600 animate-pulse';
                                    $borderClass = 'ring-amber-600/40';
                                } elseif ($s->fillLevel >= 50) {
                                    $colorClass = 'bg-yellow-500';
                                    $borderClass = 'ring-yellow-500/40';
                                }
                            @endphp
                            <div class="absolute -translate-x-1/2 -translate-y-1/2 group cursor-pointer" style="left: {{ $x }}%; top: {{ $y }}%;">
                                @if($s->fillLevel >= 80)
                                    <span class="absolute inline-flex h-8 w-8 rounded-full opacity-75 animate-ping -left-2.5 -top-2.5 {{ $s->fillLevel >= 90 ? 'bg-red-500' : 'bg-amber-500' }}"></span>
                                @endif
                                <div class="w-3.5 h-3.5 {{ $colorClass }} rounded-full ring-4 {{ $borderClass }} relative z-10 transition-transform duration-300 group-hover:scale-130"></div>
                                
                                <div class="absolute text-white text-[9px] bg-slate-900 border border-slate-700/50 px-2 py-1 rounded-md bottom-5 left-1/2 -translate-x-1/2 select-none opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-30 pointer-events-none shadow-xl">
                                    <p class="font-extrabold text-forest-mint">{{ $s->id }}</p>
                                    <p class="opacity-95">{{ $coord['name'] }}</p>
                                    <p class="font-bold text-center mt-0.5">{{ $isTempAlert ? 'TEMP Alert (48°C)' : 'Fill: ' . $s->fillLevel . '%' }}</p>
                                </div>
                            </div>
                        @endif
                    @endforeach

                    {{-- Map Legends --}}
                    <div class="absolute bottom-4 right-4 bg-slate-900/90 backdrop-blur-md p-3.5 rounded-xl border border-slate-800 text-[10px] space-y-1.5 text-white shadow-xl max-w-[150px]">
                        <p class="font-extrabold uppercase tracking-widest text-slate-400 mb-1 select-none">Legenda Live</p>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span class="opacity-80">Kosong (&lt;50%)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 shrink-0"></span>
                            <span class="opacity-80">Sedang (50-80%)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500 shrink-0"></span>
                            <span class="opacity-80">Kritis/Penuh (&gt;80%)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-0.5 border-t border-red-500 border-dashed shrink-0"></span>
                            <span class="opacity-80">Rute Teroptimasi</span>
                        </div>
                    </div>

                    {{-- Zoom Controls --}}
                    <div class="absolute bottom-4 left-4 flex flex-col gap-1 z-20">
                        <button id="zoomIn" class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 text-white font-black hover:bg-slate-800 transition-colors flex items-center justify-center cursor-pointer select-none">+</button>
                        <button id="zoomOut" class="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 text-white font-black hover:bg-slate-800 transition-colors flex items-center justify-center cursor-pointer select-none">-</button>
                    </div>
                </div>

                {{-- Map Footer banner --}}
                <div class="bg-slate-50 dark:bg-slate-900 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800 px-5 py-3 select-none flex items-center justify-between text-xs transition-colors">
                    <span class="font-bold flex items-center gap-1 text-slate-500">
                        <i data-lucide="navigation" class="w-3.5 h-3.5 text-forest-accent animate-pulse"></i>
                        Telemetri Terbaru:
                    </span>
                    <p id="liveMessageFeed" class="flex-1 ml-4 italic text-slate-500 line-clamp-1 truncate max-w-lg">
                        {{ count($alertLogs) > 0 ? $alertLogs[0] : "Semua tempat sampah pintar metropolitan mengirimkan sinyal nirkabel dengan normal." }}
                    </p>
                    <span id="updateTimerLabel" class="text-slate-400 text-[10px] font-semibold">Baru saja</span>
                </div>
            </div>

            {{-- Daily Trend and Leaderboard --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full">
                
                {{-- Volume analytics Weekly trend --}}
                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors flex flex-col h-[280px]">
                    <div class="flex justify-between items-center mb-4 select-none">
                        <div>
                            <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                                Analisis Volume Sampah
                            </h4>
                            <p class="text-[11px] text-slate-450 dark:text-slate-400">Total metrik yang dihasilkan pada perubahan tren harian</p>
                        </div>
                        <div class="flex gap-1.5 p-1 bg-slate-100 dark:bg-slate-850 rounded-lg text-[10px] font-bold">
                            <span class="px-2.5 py-1 rounded-md bg-white dark:bg-slate-700 dark:text-white shadow-sm text-slate-800 select-none">Minggu</span>
                            <span class="px-2.5 py-1 rounded-md text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 cursor-pointer select-none">Bulan</span>
                        </div>
                    </div>
                    <div class="flex-grow relative mt-2 flex flex-col justify-between">
                        <div class="absolute inset-x-0 top-0 border-t border-slate-100 dark:border-slate-800/80 opacity-60"></div>
                        <div class="absolute inset-x-0 top-1/3 border-t border-slate-100 dark:border-slate-800/80 opacity-60"></div>
                        <div class="absolute inset-x-0 top-2/3 border-t border-slate-100 dark:border-slate-800/80 opacity-60"></div>
                        
                        <div class="flex-grow h-32 relative">
                            <svg class="absolute inset-0 w-full h-full" viewBox="0 0 320 120" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="curveGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#0e6c4a" stop-opacity="0.3" />
                                        <stop offset="100%" stop-color="#0e6c4a" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                                <path d="M 10 100 Q 50 85 90 95 T 170 50 T 250 30 T 310 15 L 310 120 L 10 120 Z" fill="url(#curveGrad)" />
                                <path d="M 10 100 Q 50 85 90 95 T 170 50 T 250 30 T 310 15" fill="none" stroke="#0e6c4a" stroke-width="3" stroke-linecap="round" />
                                <circle cx="250" cy="30" r="5" fill="#012d1d" stroke="#a0f4c8" stroke-width="2" class="animate-pulse" />
                                <circle cx="310" cy="15" r="5" fill="#ba1a1a" stroke="#fff" stroke-width="2" />
                            </svg>
                        </div>
                        
                        <div class="flex justify-between text-[10px] text-slate-400 select-none font-bold pt-2 border-t border-slate-100 dark:border-slate-800/80">
                            <span>Sen</span>
                            <span>Sel</span>
                            <span>Rab</span>
                            <span>Kam</span>
                            <span>Jum</span>
                            <span class="text-slate-650 dark:text-slate-300 font-extrabold">Sab (Puncak)</span>
                            <span class="text-red-500 font-extrabold">Min</span>
                        </div>
                    </div>
                </div>

                {{-- Leaderboard list --}}
                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors flex flex-col h-[280px]">
                    <div>
                        <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm select-none">
                            Peringkat Lokasi Kepadatan Tinggi
                        </h4>
                        <p class="text-[11px] text-slate-450 dark:text-slate-400">Kategori klaster lingkungan berdasarkan tingkat penghasil sampah tercepat</p>
                    </div>
                    <div class="flex-grow mt-4 space-y-3.5 justify-center flex flex-col">
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs select-none">
                                <span class="font-bold text-slate-700 dark:text-slate-350">1. SCBD Business District Zona 1</span>
                                <span class="text-red-650 font-extrabold">8.4 jam penuh</span>
                            </div>
                            <div class="h-2.5 w-full bg-slate-100 dark:bg-slate-850 rounded-full overflow-hidden">
                                <div class="h-full bg-red-600 rounded-full" style="width: 95%"></div>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <div class="flex justify-between text-xs select-none">
                                <span class="font-bold text-slate-700 dark:text-slate-355">2. Kuningan Park Residences</span>
                                <span class="text-amber-600 font-extrabold">12.2 jam penuh</span>
                            </div>
                            <div class="h-2.5 w-full bg-slate-100 dark:bg-slate-850 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-500 rounded-full" style="width: 75%"></div>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <div class="flex justify-between text-xs select-none">
                                <span class="font-bold text-slate-700 dark:text-slate-350">3. Plaza Indonesia South Hub</span>
                                <span class="text-emerald-700 dark:text-emerald-400 font-extrabold">18.5 jam penuh</span>
                            </div>
                            <div class="h-2.5 w-full bg-slate-100 dark:bg-slate-850 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-600 rounded-full" style="width: 50%"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        {{-- Column 2: Quick Summary KPI lists --}}
        <div class="xl:col-span-4 flex flex-col gap-6 w-full">
            
            {{-- Donut Chart capacity distribution --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors flex flex-col justify-between select-none">
                <div class="mb-4">
                    <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                        Distribusi Kapasitas Aset & Tempat Sampah
                    </h4>
                    <p class="text-[11px] text-slate-400">Rincian visual batas kapasitas tempat sampah pintar kotamadya</p>
                </div>
                
                @php
                    $emptyCount = count($emptyBins);
                    $medCount = count($mediumBins);
                    $fullCount = count($fullBins);
                    
                    // Simple percentages for donut stroke
                    $total = max($totalBinsCount, 1);
                    $emptyOffset = 251.2 * (1 - $emptyCount / $total);
                    $medOffset = 251.2 * (1 - $medCount / $total);
                    $fullOffset = 251.2 * (1 - $fullCount / $total);
                @endphp
                <div class="flex items-center justify-around gap-2 my-2">
                    <div class="relative w-28 h-28 flex items-center justify-center shrink-0">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                            {{-- Green track representing empty --}}
                            <circle cx="50" cy="50" r="40" fill="transparent" stroke="#0e6c4a" stroke-width="8" stroke-dasharray="251.2" stroke-dashoffset="{{ $emptyOffset }}" class="transition-all duration-500" />
                            {{-- Yellow track --}}
                            <circle cx="50" cy="50" r="40" fill="transparent" stroke="#fbbf24" stroke-width="8" stroke-dasharray="251.2" stroke-dashoffset="{{ $medOffset }}" class="transition-all duration-500" />
                            {{-- Red track --}}
                            <circle cx="50" cy="50" r="40" fill="transparent" stroke="#ef4444" stroke-width="8" stroke-dasharray="251.2" stroke-dashoffset="{{ $fullOffset }}" class="transition-all duration-500" />
                        </svg>
                        <div class="absolute text-center">
                            <span class="block text-xl font-black text-slate-850 dark:text-white leading-none">{{ $totalBinsCount }}</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest leading-none mt-1">Total Bak</span>
                        </div>
                    </div>

                    <div class="text-xs space-y-2 flex-grow max-w-[140px]">
                        <div class="flex items-center justify-between">
                            <p class="flex items-center gap-1.5 font-bold text-slate-650 dark:text-slate-350">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span>
                                <span>Kosong (&lt;50%)</span>
                            </p>
                            <span class="font-extrabold text-slate-800 dark:text-white">{{ $emptyCount }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="flex items-center gap-1.5 font-bold text-slate-650 dark:text-slate-350">
                                <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 shrink-0"></span>
                                <span>Sedang (50-80%)</span>
                            </p>
                            <span class="font-extrabold text-slate-800 dark:text-white">{{ $medCount }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="flex items-center gap-1.5 font-bold text-slate-650 dark:text-slate-350">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500 shrink-0"></span>
                                <span>Penuh (&gt;80%)</span>
                            </p>
                            <span class="font-extrabold text-red-500 dark:text-red-400">{{ $fullCount }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sensor battery lifespan tracker --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors flex flex-col justify-between">
                <div class="mb-4">
                    <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                        Pelacak Umur Baterai Sensor
                    </h4>
                    <p class="text-[11px] text-slate-400">Memantau status siaran nirkabel perangkat</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-100 dark:border-emerald-900/50 rounded-xl flex items-start gap-2.5 select-none">
                        <div class="text-emerald-700 dark:text-emerald-400 mt-0.5">
                            <i data-lucide="battery" class="w-5 h-5 fill-emerald-500"></i>
                        </div>
                        <div>
                            <span class="block text-[9px] font-extrabold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Kondisi Sehat</span>
                            <span class="block text-2xl font-black text-slate-850 dark:text-white mt-0.5">{{ $batteryHealthy }}</span>
                            <span class="block text-[9px] text-slate-400 font-semibold mt-1">Ops Optimal</span>
                        </div>
                    </div>

                    <div class="p-4 bg-red-50/50 dark:bg-red-950/20 border border-red-100 dark:border-red-900/50 rounded-xl flex items-start gap-2.5 select-none">
                        <div class="text-red-650 dark:text-red-400 mt-0.5">
                            <i data-lucide="battery-warning" class="w-5 h-5 text-red-500 animate-pulse"></i>
                        </div>
                        <div>
                            <span class="block text-[9px] font-extrabold text-red-650 dark:text-red-400 uppercase tracking-wider">Perlu Diisi</span>
                            <span class="block text-2xl font-black text-slate-850 dark:text-white mt-0.5">{{ $batteryWeak }}</span>
                            <span class="block text-[9px] text-red-500 font-extrabold mt-1">Tegangan Lemah</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fleet progress status --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors flex flex-col justify-between">
                <div class="mb-4">
                    <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                        Status Progres Aktivitas Armada
                    </h4>
                    <p class="text-[11px] text-slate-400">Metrik langsung truk yang menyelesaikan tugas pengumpulan hari ini</p>
                </div>
                <div class="space-y-4">
                    <div class="flex justify-between items-end select-none text-xs">
                        <p class="font-bold text-slate-500">Progres Pengumpulan</p>
                        <p class="text-slate-850 dark:text-white font-extrabold">
                            <span class="text-sm font-black text-forest-accent dark:text-forest-mint">{{ $completedTasks }}</span>
                            <span class="text-slate-400 font-semibold"> / {{ $totalTasks }} Tugas Selesai</span>
                        </p>
                    </div>
                    <div class="h-3 w-full bg-slate-100 dark:bg-slate-850 rounded-full overflow-hidden relative">
                        @php
                            $progressPct = ($completedTasks / max($totalTasks, 1)) * 100;
                        @endphp
                        <div class="h-full bg-gradient-to-r from-forest-accent to-emerald-500 rounded-full transition-all duration-700" style="width: {{ $progressPct }}%"></div>
                    </div>
                    <div class="flex justify-between text-[11px] font-semibold text-slate-400 border-t border-slate-100 dark:border-slate-800 pt-3 select-none">
                        <p class="flex items-center gap-1.5">
                            <i data-lucide="truck" class="w-3.5 h-3.5 text-forest-accent shrink-0"></i>
                            <span>{{ $activeTrucks }} Truk Aktif</span>
                        </p>
                        <p class="text-slate-550 dark:text-slate-500">{{ $idleTrucks }} Unit Siaga</p>
                    </div>
                </div>
            </div>

            {{-- Urgent Full Bin Dispatch lists --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors flex flex-col justify-between">
                <div class="mb-3 select-none">
                    <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                        Penugasan Bak Penuh Mendesak
                    </h4>
                    <p class="text-[11px] text-white">Tindakan segera diperlukan untuk kontainer aktif</p>
                </div>
                <div class="space-y-3.5 max-h-[220px] overflow-y-auto hide-scrollbar">
                    @forelse(array_filter($sensors, fn($s) => $s->fillLevel >= 80) as $bin)
                        <div class="flex justify-between items-center bg-slate-50 dark:bg-slate-850/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800/80 group transition-colors">
                            <div class="flex items-center gap-2">
                                <span class="text-lg shrink-0">🗑️</span>
                                <div>
                                    <p class="text-xs  text-black font-black text-slate-850 leading-none">{{ $bin->id }}</p>
                                    <p class="text-[9px] text-black  truncate mt-1 max-w-[130px]">{{ $bin->location }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-right">
                                <span class="bg-red-50 text-red-650 dark:bg-red-950/20 dark:text-red-400 text-[10px] font-black px-2.5 py-1 rounded-lg border border-red-100/50 dark:border-red-950/30">
                                    {{ $bin->fillLevel }}%
                                </span>
                                <a href="{{ route('trucks.index', ['selected_id' => 'TRK-204']) }}" class="text-[9px] font-extrabold text-white bg-forest-accent hover:bg-forest-primary px-2.5 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-all cursor-pointer shadow-sm select-none border-none outline-none">
                                    Tugaskan
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 font-bold text-center py-4 select-none">Tidak ada bak penuh terdeteksi saat ini.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    // Audio alerts synthesizer (iFrame protected context check)
    const playAlertSynth = (frequency, type) => {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = type;
            osc.frequency.setValueAtTime(frequency, ctx.currentTime);
            gain.gain.setValueAtTime(0.08, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 1.2);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 1.2);
        } catch (e) {
            console.warn('Audio Context failed (blocked by browser autoplay rules):', e);
        }
    };

    // Simulated telemetry logs updater
    const alertLogs = [
        "BIN-402 (SCBD) tingkat kapasitas meningkat ke 102%. Penugasan sangat disarankan.",
        "BIN-118 panas (48°C) - sensor memantau pendinginan termal...",
        "Truk TRK-204 melaporkan efisiensi pemadatan tinggi di Zona SCBD.",
        "Peringatan sensor proksimitas TRK-055 muncul di Pintu Masuk Central Park."
    ];
    let alertIdx = 0;
    setInterval(() => {
        const liveFeed = document.getElementById('liveMessageFeed');
        const timerLabel = document.getElementById('updateTimerLabel');
        if (liveFeed) {
            alertIdx = (alertIdx + 1) % alertLogs.length;
            liveFeed.innerText = alertLogs[alertIdx];
            if (timerLabel) {
                timerLabel.innerText = "Baru saja";
            }
            playAlertSynth(440, 'triangle');
        }
    }, 12000);

    // Zoom controls simulation
    let currentZoom = 1.0;
    const mapImage = document.getElementById('mapImage');
    document.getElementById('zoomIn').addEventListener('click', () => {
        currentZoom = Math.min(currentZoom + 0.2, 2.0);
        if (mapImage) mapImage.style.transform = `scale(${currentZoom})`;
    });
    document.getElementById('zoomOut').addEventListener('click', () => {
        currentZoom = Math.max(currentZoom - 0.2, 1.0);
        if (mapImage) mapImage.style.transform = `scale(${currentZoom})`;
    });

    // Optimize Route simulation
    const optimizeBtn = document.getElementById('optimizeBtn');
    const clearPathBtn = document.getElementById('clearPathBtn');
    const optPath = document.getElementById('optimizedPath');
    const optPathGlow = document.getElementById('optimizedPathGlow');
    const optText = document.getElementById('optimizeText');

    optimizeBtn.addEventListener('click', () => {
        optText.innerText = "Menghitung rute optimal...";
        optimizeBtn.disabled = true;
        playAlertSynth(587.33, 'sine');
        
        setTimeout(() => {
            optText.innerText = "Optimasi Rute";
            optimizeBtn.disabled = false;
            optimizeBtn.classList.add('hidden');
            clearPathBtn.classList.remove('hidden');
            optPath.classList.remove('hidden');
            optPathGlow.classList.remove('hidden');
            
            const liveFeed = document.getElementById('liveMessageFeed');
            if (liveFeed) {
                liveFeed.innerText = "Mesin Rute Optimal: Rute tercepat dihitung menghubungkan semua bak MERAH aktif. Waktu hemat: 24 menit.";
            }
        }, 1500);
    });

    clearPathBtn.addEventListener('click', () => {
        clearPathBtn.classList.add('hidden');
        optimizeBtn.classList.remove('hidden');
        optPath.classList.add('hidden');
        optPathGlow.classList.add('hidden');
        playAlertSynth(220, 'sine');
    });
</script>
@endpush
