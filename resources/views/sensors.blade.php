@extends('layouts.app')

@section('title', 'Ekosistem Grid Sensor IoT Telemetri')
@section('meta_description', 'Detail komprehensif smart bin sensor IoT telemetri')

@section('content')
<div class="space-y-6 w-full flex flex-col justify-start">
    
    {{-- Search Header --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors select-none">
        <div>
            <h2 class="text-xl font-black text-forest-primary dark:text-forest-mint">
                Ekosistem Grid Sensor IoT Telemetri
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Comprehensive details on deployed smart bin modules, remaining batteries, RSSI signals and maintenance complaints
            </p>
        </div>
        <div class="flex items-center gap-2 select-none">
            <span class="text-xs bg-emerald-50 dark:bg-emerald-950/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-3 py-1 rounded-full font-bold">
                Total Deployed IoT Nodes: {{ count($sensors) }}
            </span>
        </div>
    </header>

    {{-- Device Health KPI Row --}}
    @php
        $totalSensors = count($sensors) ?: 1;
        $totalVolts = 0;
        $totalRSSI = 0;
        foreach($sensors as $s) {
            $totalVolts += $s->batteryVoltage;
            $totalRSSI += $s->signalStrength;
        }
        $avgBattery = number_format($totalVolts / $totalSensors, 2);
        $avgRSSI = round($totalRSSI / $totalSensors);
        $activeHwWarnings = $warnings->filter(fn($w) => $w->type === 'hardware')->count();
    @endphp
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">
        
        <div class="bg-white dark:bg-slate-900 p-4.5 rounded-xl border border-slate-200 dark:border-slate-800/80 flex items-center gap-3.5 select-none text-slate-800 dark:text-white transition-colors">
            <div class="p-3 bg-forest-accent/10 text-forest-accent rounded-xl">
                <i data-lucide="battery" class="w-5 h-5 fill-forest-accent/20"></i>
            </div>
            <div>
                <span class="block text-[9px] uppercase font-black tracking-widest text-slate-400">Avg Voltage</span>
                <span class="block text-xl font-black text-slate-805 dark:text-white mt-0.5">{{ $avgBattery }}V</span>
                <p class="text-[9px] text-emerald-600 font-bold mt-0.5">Healthy Broadcast limits</p>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-4.5 rounded-xl border border-slate-200 dark:border-slate-800/80 flex items-center gap-3.5 select-none text-slate-800 dark:text-white transition-colors">
            <div class="p-3 bg-emerald-50 dark:bg-emerald-900/15 text-emerald-650 rounded-xl">
                <i data-lucide="radio" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="block text-[9px] uppercase font-black tracking-widest text-slate-400">Signal (RSSI)</span>
                <span class="block text-xl font-black text-slate-805 dark:text-white mt-0.5">{{ $avgRSSI }} dBM</span>
                <p class="text-[9px] text-emerald-600 font-bold mt-0.5">Optimal Mesh connection</p>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-4.5 rounded-xl border border-slate-200 dark:border-slate-800/80 flex items-center gap-3.5 select-none text-slate-800 dark:text-white transition-colors">
            <div class="p-3 bg-emerald-50 dark:bg-emerald-900/15 text-emerald-650 rounded-xl">
                <i data-lucide="activity" class="w-5 h-5 text-emerald-500 animate-pulse"></i>
            </div>
            <div>
                <span class="block text-[9px] uppercase font-black tracking-widest text-slate-400">Mesh Uptime</span>
                <span class="block text-xl font-black text-slate-805 dark:text-white mt-0.5">99.8%</span>
                <p class="text-[9px] text-slate-400 font-bold mt-0.5">System status online</p>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-4.5 rounded-xl border border-slate-200 dark:border-slate-800/80 flex items-center gap-3.5 select-none text-slate-800 dark:text-white transition-colors">
            <div class="p-3 bg-red-50 dark:bg-red-950/20 text-red-650 rounded-xl">
                <i data-lucide="shield-alert" class="w-5 h-5 text-red-500 animate-bounce"></i>
            </div>
            <div>
                <span class="block text-[9px] uppercase font-black tracking-widest text-slate-400">Active Errors</span>
                <span class="block text-xl font-black text-red-600 dark:text-red-400 mt-0.5">{{ $activeHwWarnings }} HW Alerts</span>
                <p class="text-[9px] text-red-500 font-semibold mt-0.5">Needs dispatch action</p>
            </div>
        </div>

    </section>

    {{-- Critical Alarm Warn row --}}
    @php
        $hwWarning = $warnings->firstWhere('type', 'hardware');
    @endphp
    @if($hwWarning)
        <section class="bg-red-50 dark:bg-red-950/20 text-red-900 dark:text-red-350 p-5 rounded-2xl border border-red-200 dark:border-red-900/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 relative z-20">
            <div class="flex items-start gap-3.5 text-xs">
                <div class="bg-red-600 text-white p-2.5 rounded-xl shrink-0 animate-pulse shadow-md">
                    <i data-lucide="power" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-slate-900 dark:text-white leading-none">
                        CRITICAL: Hardware Failure Detected ({{ $hwWarning->sensor_id }})
                    </h4>
                    <p class="text-xs text-slate-500 dark:text-slate-405 mt-2">
                        {{ $hwWarning->description }}
                    </p>
                </div>
            </div>
            <div class="flex gap-2 w-full md:w-auto shrink-0 self-stretch md:self-auto">
                <form action="{{ route('sensors.reboot', $hwWarning->sensor_id) }}" method="POST" class="flex-1 md:flex-none" onsubmit="showRebooting('{{ $hwWarning->sensor_id }}')">
                    @csrf
                    <button type="submit" id="btn-reboot-{{ $hwWarning->sensor_id }}" class="w-full bg-red-600 hover:bg-red-700 text-white font-extrabold text-xs px-4 py-2.5 rounded-xl transition-all cursor-pointer text-center outline-none border-none shadow">
                        INSTANT REBOOT
                    </button>
                </form>
                <form action="{{ route('sensors.acknowledge-warning', $hwWarning->id) }}" method="POST" class="flex-1 md:flex-none">
                    @csrf
                    <button type="submit" class="w-full bg-white hover:bg-red-50 text-red-650 border border-red-150 font-extrabold text-xs px-4 py-2.5 rounded-xl transition-all cursor-pointer text-center select-none">
                        DISMISS TRIGGER
                    </button>
                </form>
            </div>
        </section>
    @endif

    {{-- Split Layout Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 w-full">
        
        {{-- Column 1: Sensors list & tickets --}}
        <div class="xl:col-span-8 space-y-6 w-full">
            
            {{-- Sensors Table --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800/80 overflow-hidden transition-colors">
                <div class="p-4 border-b border-slate-200 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50 flex justify-between items-center select-none">
                    <span class="text-xs font-black text-forest-primary dark:text-forest-mint uppercase tracking-wider">
                        Comprehensive Sensor Registry
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left font-sans text-xs">
                        <thead class="bg-slate-50/50 dark:bg-slate-850/50 border-b border-slate-200 dark:border-slate-800/80 select-none">
                            <tr>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Sensor ID</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Household Unit Address</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Fill capacity</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Battery voltage</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Signal (RSSI)</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Active Status</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/40 text-slate-650 dark:text-slate-350 font-semibold">
                            @foreach($sensors as $s)
                                <tr onclick="window.location.href='?selected_id={{ $s->id }}'" 
                                    class="hover:bg-slate-50/50 dark:hover:bg-slate-800/10 cursor-pointer transition-colors {{ $selectedId === $s->id ? 'bg-forest-accent/5 dark:bg-forest-mint/5 border-l-4 border-forest-accent dark:border-forest-mint' : '' }}">
                                    <td class="p-4 flex items-center gap-2">
                                        <i data-lucide="cpu" class="w-3.5 h-3.5 text-forest-accent"></i>
                                        <span class="font-extrabold text-slate-850 dark:text-white">{{ $s->id }}</span>
                                    </td>
                                    <td class="p-4 font-semibold text-slate-500 dark:text-slate-400 truncate max-w-[150px]">{{ $s->location }}</td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-1.5 font-bold select-none">
                                            <span class="{{ $s->fillLevel >= 85 ? 'text-red-500' : 'text-slate-700 dark:text-slate-100' }}">{{ $s->fillLevel }}%</span>
                                            <div class="w-14 h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                                <div class="h-full {{ $s->fillLevel >= 85 ? 'bg-red-500 animate-pulse' : 'bg-emerald-600' }}" style="width: {{ min($s->fillLevel, 100) }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 font-bold font-mono {{ $s->batteryVoltage < 3.4 ? 'text-red-500 dark:text-red-400 animate-pulse' : 'text-slate-500' }}">
                                        {{ number_format($s->batteryVoltage, 1) }}V
                                    </td>
                                    <td class="p-4 font-semibold font-mono text-slate-500">{{ $s->signalStrength }} dBm</td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{
                                            $s->status === 'Active'
                                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-200/50'
                                                : ($s->status === 'Full'
                                                ? 'bg-red-50 text-red-650 dark:bg-red-950/20 dark:text-red-400 border border-red-200'
                                                : 'bg-slate-100 text-slate-400 border dark:bg-slate-800 dark:border-slate-700')
                                        }}">
                                            {{ $s->status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right" onclick="event.stopPropagation();">
                                        <form action="{{ route('sensors.reboot', $s->id) }}" method="POST" onsubmit="showRebooting('{{ $s->id }}')">
                                            @csrf
                                            <button type="submit" id="btn-reboot-{{ $s->id }}" class="px-2.5 py-1.5 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl text-[10px] font-black text-forest-accent dark:text-forest-mint flex items-center gap-1 cursor-pointer border-none bg-transparent outline-none select-none ml-auto">
                                                <i data-lucide="power" class="w-3.5 h-3.5"></i>
                                                <span>Reboot</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Hardware Complaints list --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors">
                <div class="p-4 border-b border-slate-200 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50 select-none">
                    <h4 class="font-extrabold text-forest-primary dark:text-[--color-forest-mint] text-sm">
                        Hardware Complaints Inbox
                    </h4>
                    <p class="text-[11px] text-slate-400">Citizen reported hardware technical tickets via phone console</p>
                </div>

                <div class="divide-y divide-slate-100 dark:divide-slate-800/40 text-xs">
                    @forelse($tickets as $ticket)
                        <div class="p-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 hover:bg-slate-50/50 dark:hover:bg-slate-850/10 transition-colors">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] bg-slate-150 dark:bg-slate-800 px-2.5 py-0.5 rounded-md font-black text-slate-500 select-none">{{ $ticket->id }}</span>
                                    <h5 class="font-extrabold text-slate-800 dark:text-white leading-tight">{{ $ticket->title }}</h5>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-405 leading-relaxed">
                                    "{{ $ticket->message }}"
                                </p>
                                <div class="flex items-center gap-3 text-[10px] font-semibold text-slate-400 select-none">
                                    <span>Reported by: {{ $ticket->citizen_name }}</span>
                                    <span>•</span>
                                    <span>Time: {{ $ticket->created_at->format('h:i A') }}</span>
                                </div>
                            </div>

                            <form action="{{ route('sensors.resolve-ticket', $ticket->id) }}" method="POST" class="w-full md:w-auto shrink-0">
                                @csrf
                                <button type="submit" class="bg-forest-accent hover:bg-forest-primary text-white font-extrabold text-[10px] px-3.5 py-2.5 rounded-xl transition-all shadow-sm shrink-0 uppercase tracking-wider cursor-pointer border-none outline-none select-none text-center w-full md:w-auto">
                                    Schedule Maintenance
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="p-6 text-center text-slate-400 font-bold select-none">
                            All citizen hardware malfunction reports successfully solved. No outstanding tickets.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Column 2: Timelines & Heat maps --}}
        <aside class="xl:col-span-4 space-y-6 w-full">
            
            {{-- Heat map density widget --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors shadow-sm select-none">
                <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm mb-3">
                    Cluster Density Mapping
                </h4>

                <div class="relative w-full h-40 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-800/80 mb-4 bg-slate-950">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDviLv7ntTNf8swTosBlO7lO7lXU_IMYeDvQiAbheHOfKRKE_toJ4yUj2KVJ2HgzEdqXxwjEOT5m7SBYgB_X4yLl-CaZTsfJB__euduRf1Gnw6vSsJBHuuPkTnbaT8lb-bMpddmgIcDH74Lsim9uI-mEuVi6wVXcCQoQqT-1NDmQWDKK0ngChI8uTUAWa7RaAg5_HnLCVhu7UhYfhmGc8N5li97vPRt5LKlVML1h90QwyhYRddogwszXU5KnUa6X6wum3zlMpJ_8as"
                         alt="Heat Map Grid"
                         class="w-full h-full object-cover opacity-15 grayscale brightness-120"
                         referrerpolicy="no-referrer" />
                    
                    <div class="absolute top-[20%] left-[30%] w-10 h-10 bg-red-500/20 rounded-full animate-ping border border-red-500/50"></div>
                    <div class="absolute top-[60%] left-[55%] w-8 h-8 bg-emerald-500/20 rounded-full animate-pulse border border-emerald-500/50"></div>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="p-3 bg-slate-50 dark:bg-slate-850 border border-slate-100 dark:border-slate-800/50 rounded-xl flex justify-between items-center shadow-sm transition-colors">
                        <div>
                            <p class="font-extrabold text-slate-800 dark:text-white">District 01: Central SCBD</p>
                            <p class="text-[10px] text-slate-400 font-semibold mt-0.5">412 Sensors Deployed</p>
                        </div>
                        <span class="bg-red-50 text-red-650 dark:bg-red-955/20 dark:text-red-400 text-[8px] font-black uppercase tracking-widest px-2 py-1 rounded">High Density</span>
                    </div>

                    <div class="p-3 bg-slate-50 dark:bg-slate-850 border border-slate-100 dark:border-slate-800/50 rounded-xl flex justify-between items-center shadow-sm transition-colors">
                        <div>
                            <p class="font-extrabold text-slate-800 dark:text-white">District 04: Industrial Hub</p>
                            <p class="text-[10px] text-slate-400 font-semibold mt-0.5">188 Sensors Deployed</p>
                        </div>
                        <span class="bg-slate-200/50 text-slate-500 dark:bg-slate-800 dark:text-slate-450 text-[8px] font-black uppercase tracking-widest px-2 py-1 rounded">Med Density</span>
                    </div>
                </div>
            </div>

            {{-- Timeline Events --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors shadow-sm flex-grow w-full">
                <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm select-none mb-3">
                    Health Timeline Events
                </h4>

                <div class="font-sans space-y-4 relative select-none">
                    <div class="absolute left-[11px] top-1 bottom-1 w-[1.5px] bg-slate-150 dark:bg-slate-800" />
                    
                    <div class="flex gap-3 relative">
                        <div class="w-5.5 h-5.5 rounded-full bg-red-600 border-4 border-white dark:border-slate-900 flex items-center justify-center shrink-0 z-10"></div>
                        <div>
                            <p class="text-xs font-black text-slate-800 dark:text-white leading-none">Signal Loss anomaly</p>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-bold mt-1">SN-00441-C • SCBD Slot 10:24 AM</p>
                        </div>
                    </div>

                    <div class="flex gap-3 relative">
                        <div class="w-5.5 h-5.5 rounded-full bg-emerald-600 border-4 border-white dark:border-slate-900 flex items-center justify-center shrink-0 z-10 animate-pulse"></div>
                        <div>
                            <p class="text-xs font-black text-emerald-700 dark:text-emerald-400 leading-none">Remote Reboot Signal Sent</p>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-bold mt-1">SN-00402-C • Plaza Res 08:30 AM</p>
                        </div>
                    </div>

                    <div class="flex gap-3 relative">
                        <div class="w-5.5 h-5.5 rounded-full bg-forest-mint-light dark:bg-forest-mint-dark border-4 border-white dark:border-slate-900 flex items-center justify-center shrink-0 z-10"></div>
                        <div>
                            <p class="text-xs font-black text-slate-700 dark:text-slate-350 leading-none">Wireless mesh optimized</p>
                            <p class="text-[9px] text-slate-400 dark:text-slate-500 font-bold mt-1">Auto Recovery Protocol • Yesterday</p>
                        </div>
                    </div>
                </div>
            </div>

        </aside>

    </div>

</div>
@endsection

@push('scripts')
<script>
    // Show reboot status loaders
    const showRebooting = (id) => {
        const btn = document.getElementById(`btn-reboot-${id}`);
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<span class="flex items-center gap-1"><i data-lucide="loader" class="w-3.5 h-3.5 animate-spin"></i>Powering...</span>`;
            lucide.createIcons();
        }
    };
</script>
@endpush
