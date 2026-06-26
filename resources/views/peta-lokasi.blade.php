@extends('layouts.app')

@section('title', 'Immersive GIS Coordination Panel')
@section('meta_description', 'Real-time geospatial vector routing of connected smart city IoT bin terminals')

@section('content')
<div class="space-y-6 w-full flex flex-col justify-start">
    
    {{-- Header Controls --}}
    <header class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors flex flex-col md:flex-row justify-between items-start md:items-center gap-4 select-none">
        <div>
            <h2 class="text-xl font-black text-forest-primary dark:text-forest-mint flex items-center gap-2">
                <i data-lucide="map" class="w-5 h-5 text-forest-accent animate-pulse"></i>
                <span>Immersive GIS Coordination Panel</span>
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Real-time geospatial vector routing of connected smart city IoT bin terminals
            </p>
        </div>

        {{-- Filters & Toggle Buttons --}}
        <div class="flex flex-wrap gap-2 items-center">
            <a href="{{ route('peta-lokasi', ['filter' => 'all']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-colors {{ $filter === 'all' ? 'bg-forest-accent border-forest-accent text-white' : 'bg-white dark:bg-slate-850 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-500 border-slate-250 dark:border-slate-800' }}">
                All Bins
            </a>
            <a href="{{ route('peta-lokasi', ['filter' => 'penuh']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-colors {{ $filter === 'penuh' ? 'bg-red-650 border-red-650 text-white' : 'bg-white dark:bg-slate-850 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-500 border-slate-250 dark:border-slate-800' }}">
                Critical (>=80%)
            </a>
            <a href="{{ route('peta-lokasi', ['filter' => 'hampir_penuh']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-colors {{ $filter === 'hampir_penuh' ? 'bg-amber-600 border-amber-600 text-white' : 'bg-white dark:bg-slate-850 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-500 border-slate-250 dark:border-slate-800' }}">
                Medium (50-80%)
            </a>
            
            <span class="w-[1.5px] h-6 bg-slate-200 dark:bg-slate-800 mx-1 hidden md:block"></span>
            
            <button id="toggleTransitBtn" class="px-3 py-1.5 rounded-lg text-xs font-bold border cursor-pointer transition-all flex items-center gap-1.5 bg-forest-accent border-forest-accent text-white shadow-sm">
                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                <span>Transit path: ON</span>
            </button>
        </div>
    </header>

    {{-- Main split grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 w-full">
        
        {{-- Column 1: Vectors Canvas (8 cols) --}}
        <div class="xl:col-span-8 bg-slate-950 rounded-3xl border border-slate-900 overflow-hidden relative min-h-[500px] flex flex-col justify-between select-none">
            {{-- Grid Matrix --}}
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#14532d_1px,transparent_1px),linear-gradient(to_bottom,#14532d_1px,transparent_1px)] [background-size:24px_24px] opacity-10"></div>
            
            <span class="absolute top-8 left-12 text-[10px] font-black uppercase text-slate-550 tracking-widest opacity-40">District 01 Metro SCBD</span>
            <span class="absolute bottom-16 right-16 text-[10px] font-black uppercase text-slate-550 tracking-widest opacity-40">District Corridor Slipi</span>

            {{-- SVG roads vectors --}}
            <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 600 380">
                <path d="M 50 140 Q 250 140 550 140" fill="none" stroke="#ffffff" stroke-width="0.8" opacity="0.15" />
                <path d="M 120 40 L 120 340" fill="none" stroke="#ffffff" stroke-width="0.8" opacity="0.15" />
                <path d="M 400 60 L 400 320" fill="none" stroke="#ffffff" stroke-width="0.8" opacity="0.15" />
                <path d="M 340 310 Q 250 140 480 100" fill="none" stroke="#ffffff" stroke-width="0.5" opacity="0.1" />

                {{-- Transit paths (draw connecting lines) --}}
                <path id="transitLinePath" d="M 120 260 L 340 310 L 250 140 L 480 100" fill="none" stroke="#10b981" stroke-width="3.5" stroke-linecap="round" class="animate-pulse" style="filter: drop-shadow(0 0 6px rgb(16, 185, 129));" />
                <path id="transitLineDashed" d="M 120 260 L 340 310 L 250 140 L 480 100" fill="none" stroke="#ffffff" stroke-width="1" stroke-dasharray="6 6" />
            </svg>

            {{-- Coordinates calculation --}}
            @php
                $latitudes = $wasteBins->pluck('latitude')->map(fn($val) => (float)$val)->toArray();
                $longitudes = $wasteBins->pluck('longitude')->map(fn($val) => (float)$val)->toArray();
                
                $minLat = count($latitudes) > 0 ? min($latitudes) : -6.265;
                $maxLat = count($latitudes) > 0 ? max($latitudes) : -6.180;
                $minLng = count($longitudes) > 0 ? min($longitudes) : 106.800;
                $maxLng = count($longitudes) > 0 ? max($longitudes) : 106.910;
                
                $latSpan = max($maxLat - $minLat, 0.001);
                $lngSpan = max($maxLng - $minLng, 0.001);
            @endphp

            {{-- Dynamic Coordinate Pins --}}
            @foreach($wasteBins as $bin)
                @php
                    $x = (($bin->longitude - $minLng) / $lngSpan) * 80 + 10;
                    $y = (1 - (($bin->latitude - $minLat) / $latSpan)) * 80 + 10;
                    
                    $x = max(5, min(95, $x));
                    $y = max(5, min(95, $y));
                    
                    $colorClass = 'bg-emerald-500';
                    if ($bin->current_fill_level >= 80) {
                        $colorClass = 'bg-red-500 animate-pulse';
                    } elseif ($bin->current_fill_level >= 50) {
                        $colorClass = 'bg-yellow-500';
                    }
                @endphp
                <div class="absolute -translate-x-1/2 -translate-y-1/2 cursor-pointer group z-20"
                     style="left: {{ $x }}%; top: {{ $y }}%;"
                     onclick="selectGisPin({{ json_encode([
                        'id' => $bin->bin_code,
                        'name' => $bin->address,
                        'fill' => (int)$bin->current_fill_level,
                        'district' => $bin->zone->name ?? 'SCBD Area',
                        'x' => round($x),
                        'y' => round($y),
                     ]) }})">
                    
                    @if($bin->current_fill_level >= 80)
                        <span class="absolute -inset-2.5 rounded-full opacity-60 animate-ping bg-red-500"></span>
                    @endif
                    
                    <div class="w-4 h-4 rounded-full border-2 border-white dark:border-slate-900 {{ $colorClass }} shadow-lg group-hover:scale-120 transition-transform"></div>
                    
                    <span class="absolute top-5 left-1/2 -translate-x-1/2 text-[9px] font-extrabold text-slate-300 bg-slate-900/80 px-1.5 py-0.5 rounded backdrop-blur-sm shadow select-none whitespace-nowrap">
                        {{ $bin->bin_code }} ({{ (int)$bin->current_fill_level }}%)
                    </span>
                </div>
            @endforeach

            {{-- Dynamic Pin Details Card (Absolute inside canvas) --}}
            <div id="gisDetailsCard" class="absolute top-4 right-4 bg-slate-900/90 backdrop-blur-md p-4 rounded-2xl border border-slate-800 text-xs text-white shadow-2xl max-w-xs z-30 hidden animate-fade-in">
                <div class="space-y-3">
                    <header class="flex justify-between items-center border-b border-slate-800 pb-2">
                        <span class="text-xs font-black text-forest-mint" id="cardBinId">BIN-XXXX</span>
                        <button onclick="closeGisCard()" class="text-slate-500 hover:text-white font-bold select-none cursor-pointer">×</button>
                    </header>
                    <div class="space-y-1 font-semibold">
                        <p class="text-slate-400 text-[10px] uppercase font-bold">Location name</p>
                        <p class="text-slate-100" id="cardBinName">-</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-[10px]">
                        <div class="bg-slate-800/50 p-2 rounded-lg">
                            <span class="text-slate-400 block font-bold">Capacity fill</span>
                            <span class="text-xs font-black block mt-0.5" id="cardBinFill">0%</span>
                        </div>
                        <div class="bg-slate-800/50 p-2 rounded-lg">
                            <span class="text-slate-400 block font-bold">District cluster</span>
                            <span class="text-xs font-extrabold block mt-0.5 truncate" id="cardBinDistrict">-</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fallback prompt when no pin clicked --}}
            <div id="gisCardPrompt" class="absolute top-4 right-4 bg-slate-900/80 backdrop-blur-md px-3.5 py-1.5 rounded-xl border border-slate-800/60 text-[10px] text-slate-350 shadow-lg select-none">
                Pilih pin IoT untuk detail telemetri
            </div>

            {{-- Footer metrics --}}
            <div class="relative z-10 p-5 bg-gradient-to-t from-slate-950 to-transparent flex justify-between items-end">
                <div class="flex gap-4 text-xs font-bold text-slate-400">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 bg-red-500 rounded-full animate-ping"></span>
                        <span>Active critical overflow markers: {{ count($wasteBins->filter(fn($b) => $b->current_fill_level >= 80)) }}</span>
                    </span>
                </div>
                <span class="text-[10px] font-mono text-slate-550">GIS Engine v1.8 • Localized Node Matrix</span>
            </div>
        </div>

        {{-- Column 2: Turn-by-Turn Collection Logs (4 cols) --}}
        <aside class="xl:col-span-4 bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 flex flex-col h-[500px] justify-between transition-colors shadow-sm w-full">
            <div class="space-y-4">
                <h3 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm select-none border-b border-slate-100 dark:border-slate-800 pb-2.5 flex items-center gap-1.5">
                    <i data-lucide="compass" class="w-4 h-4 text-forest-accent animate-spin" style="animation-duration: 6s;"></i>
                    <span>Turn-by-Turn Collection Logs</span>
                </h3>

                {{-- Steps timeline --}}
                <div class="font-sans space-y-4 text-xs">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-forest-primary text-forest-mint flex items-center justify-center font-extrabold text-xs shrink-0 select-none">
                            1
                        </div>
                        <div>
                            <p class="font-extrabold text-slate-850 dark:text-white leading-tight">Mulai Rute Pengosongan</p>
                            <p class="text-[10px] text-slate-400 font-bold mt-1">Sektor Slipi Kav.34 • BIN-042</p>
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">Status armada TRK-204 bergerak ke arah titik pertama tumpukan sampah.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-forest-primary text-forest-mint flex items-center justify-center font-extrabold text-xs shrink-0 select-none">
                            2
                        </div>
                        <div>
                            <p class="font-extrabold text-slate-850 dark:text-white leading-tight">Optimasi Jalur Sudirman</p>
                            <p class="text-[10px] text-slate-400 font-bold mt-1">GOSEN SCBD Unit 12 • BIN-402</p>
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">Menghindari macet jalur utama Sudirman dengan bypass jalan belakang SCBD.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 border border-slate-200/50 dark:border-slate-700/50 flex items-center justify-center font-bold text-xs shrink-0 select-none">
                            3
                        </div>
                        <div>
                            <p class="font-bold text-slate-400 leading-tight">Titik Akhir Plaza Indonesia Hub</p>
                            <p class="text-[10px] text-slate-400/80 font-semibold mt-1">Pending Transit Gate • BIN-108</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-[10px] text-slate-400 dark:text-slate-500 select-none leading-relaxed italic border-t border-slate-100 dark:border-slate-800 pt-3.5">
                *Optimized logistics paths calculate shortest-path tree solutions using Dijkstra matrices on local server.
            </p>
        </aside>

    </div>

</div>
@endsection

@push('scripts')
<script>
    // Selected pin logic
    const selectGisPin = (data) => {
        const card = document.getElementById('gisDetailsCard');
        const prompt = document.getElementById('gisCardPrompt');
        
        document.getElementById('cardBinId').innerText = data.id;
        document.getElementById('cardBinName').innerText = data.name;
        document.getElementById('cardBinFill').innerText = data.fill + '%';
        document.getElementById('cardBinDistrict').innerText = data.district;
        
        const fillSpan = document.getElementById('cardBinFill');
        if (data.fill >= 80) {
            fillSpan.className = "text-xs font-black block mt-0.5 text-red-500 animate-pulse";
        } else {
            fillSpan.className = "text-xs font-black block mt-0.5 text-emerald-400";
        }
        
        prompt.classList.add('hidden');
        card.classList.remove('hidden');
    };

    const closeGisCard = () => {
        document.getElementById('gisDetailsCard').classList.add('hidden');
        document.getElementById('gisCardPrompt').classList.remove('hidden');
    };

    // Toggle transit path paths
    const toggleTransitBtn = document.getElementById('toggleTransitBtn');
    const pathLine = document.getElementById('transitLinePath');
    const pathDashed = document.getElementById('transitLineDashed');
    let transitOn = true;

    toggleTransitBtn.addEventListener('click', () => {
        transitOn = !transitOn;
        if (transitOn) {
            pathLine.classList.remove('hidden');
            pathDashed.classList.remove('hidden');
            toggleTransitBtn.innerHTML = '<i data-lucide="eye" class="w-3.5 h-3.5"></i><span>Transit path: ON</span>';
            toggleTransitBtn.className = "px-3 py-1.5 rounded-lg text-xs font-bold border cursor-pointer transition-all flex items-center gap-1.5 bg-forest-accent border-forest-accent text-white shadow-sm";
        } else {
            pathLine.classList.add('hidden');
            pathDashed.classList.add('hidden');
            toggleTransitBtn.innerHTML = '<i data-lucide="eye-off" class="w-3.5 h-3.5"></i><span>Transit path: OFF</span>';
            toggleTransitBtn.className = "px-3 py-1.5 rounded-lg text-xs font-bold border cursor-pointer transition-all flex items-center gap-1.5 bg-white dark:bg-slate-850 text-slate-500 border-slate-200 dark:border-slate-800";
        }
        lucide.createIcons();
    });
</script>
@endpush
