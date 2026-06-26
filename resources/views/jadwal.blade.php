@extends('layouts.app')

@section('title', 'Manajemen Armada & Petugas')
@section('meta_description', 'Database armada pengangkutan sampah logistik, driver, dan review Proof of Service')

@section('content')
<div class="space-y-6 w-full flex flex-col justify-start">
    
    {{-- Search Header --}}
    <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors select-none">
        <div>
            <h2 class="text-xl font-black text-forest-primary dark:text-forest-mint">
                Manajemen Armada & Petugas Kolektor
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Database of waste collection transport logistics, driver communications and proof of services review Desk
            </p>
        </div>
        <button onclick="openCreateModal()" class="bg-forest-accent hover:bg-forest-primary text-white font-extrabold text-xs px-4 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-1 select-none border-none outline-none">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Register New Truck</span>
        </button>
    </header>

    {{-- Main Grid Workspace --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 w-full">
        
        {{-- Column 1: Fleet Table (7 cols) --}}
        <div class="xl:col-span-7 space-y-6 w-full">
            
            {{-- Fleet Table --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800/80 overflow-hidden transition-colors">
                <div class="p-4 border-b border-slate-200 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50 flex justify-between items-center select-none">
                    <span class="text-xs font-black text-forest-primary dark:text-forest-mint uppercase tracking-wider">
                        Fleet Log Registry
                    </span>
                    <span class="text-[10px] text-slate-400 font-extrabold flex items-center gap-1">
                        <i data-lucide="smartphone" class="w-3.5 h-3.5 text-forest-accent"></i>
                        <span>Integrated Collectors App Online</span>
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left font-sans text-xs">
                        <thead class="bg-slate-50/50 dark:bg-slate-850/50 border-b border-slate-200 dark:border-slate-800/80 select-none">
                            <tr>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">ID / Type</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Driver</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Companion</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Assigned Zone</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Efficacy (km/L)</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="p-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/40 font-semibold text-slate-650 dark:text-slate-350">
                            @foreach($trucks as $truck)
                                <tr onclick="window.location.href='?selected_id={{ $truck->id }}'" 
                                    class="hover:bg-slate-50/50 dark:hover:bg-slate-800/10 cursor-pointer transition-colors {{ $selectedId === $truck->id ? 'bg-forest-accent/5 dark:bg-forest-mint/5 border-l-4 border-forest-accent dark:border-forest-mint' : '' }}">
                                    <td class="p-4">
                                        <div class="flex items-center gap-2">
                                            <span class="text-lg">🚚</span>
                                            <div>
                                                <p class="font-extrabold text-slate-850 dark:text-white">{{ $truck->id }}</p>
                                                <p class="text-[9px] text-slate-400 font-extrabold mt-0.5">{{ $truck->type }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 font-extrabold text-slate-850 dark:text-slate-100">{{ $truck->driver }}</td>
                                    <td class="p-4 text-slate-600 dark:text-slate-400">{{ $truck->collector }}</td>
                                    <td class="p-4 tracking-tight font-medium text-slate-500">{{ $truck->zone }}</td>
                                    <td class="p-4 font-mono font-bold text-slate-500">{{ $truck->fuelEfficiency }}</td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{
                                            $truck->status === 'En Route'
                                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-200/50'
                                                : ($truck->status === 'Idle'
                                                ? 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'
                                                : 'bg-red-50 text-red-650 dark:bg-red-950/20 dark:text-red-400 border-red-200 animate-pulse')
                                        }}">
                                            {{ $truck->status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right" onclick="event.stopPropagation();">
                                        <div class="flex justify-end gap-1.5">
                                            <button onclick="openEditModal({{ json_encode($truck) }})" class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400 hover:text-forest-accent transition-colors cursor-pointer border-none outline-none">
                                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                            </button>
                                            <form action="{{ route('trucks.destroy', $truck->id) }}" method="POST" onsubmit="return confirm('Revoke license for truck {{ $truck->id }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-350 hover:text-red-650 transition-colors cursor-pointer border-none outline-none">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Proof of Service verification inbox --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors">
                <div class="mb-4">
                    <h4 class="font-extrabold text-forest-primary dark:text-[--color-forest-mint] text-sm select-none">
                        Proof of Service Inbox (Task Verification desk)
                    </h4>
                    <p class="text-xs text-slate-450 dark:text-slate-400">
                        Incoming daily collection reports submitted by field collectors with live-captured photos
                    </p>
                </div>

                <div class="space-y-4">
                    {{-- Proof 1 (TRK-204 -> BIN-402) --}}
                    @php
                        $posSensor1 = collect($sensors)->firstWhere('id', 'BIN-402') ?? (object)['id' => 'BIN-402', 'fillLevel' => 102];
                    @endphp
                    @if($posSensor1 && $posSensor1->fillLevel > 10)
                        <div class="bg-slate-50 dark:bg-slate-850/50 p-4 border border-slate-100 dark:border-slate-800/80 rounded-xl flex flex-col md:flex-row gap-4 items-start md:items-center transition-colors">
                            <div class="w-20 h-20 bg-slate-200 dark:bg-slate-700 rounded-xl overflow-hidden shrink-0 outline outline-slate-100 dark:outline-slate-700 select-none relative group">
                                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDviLv7ntTNf8swTosBlO7lO7lXU_IMYeDvQiAbheHOfKRKE_toJ4yUj2KVJ2HgzEdqXxwjEOT5m7SBYgB_X4yLl-CaZTsfJB__euduRf1Gnw6vSsJBHuuPkTnbaT8lb-bMpddmgIcDH74Lsim9uI-mEuVi6wVXcCQoQqT-1NDmQWDKK0ngChI8uTUAWa7RaAg5_HnLCVhu7UhYfhmGc8N5li97vPRt5LKlVML1h90QwyhYRddogwszXU5KnUa6X6wum3zlMpJ_8as"
                                     alt="Clean bin proof"
                                     class="w-full h-full object-cover grayscale brightness-120 hover:scale-110 transition-transform duration-300"
                                     referrerpolicy="no-referrer" />
                                <div class="absolute inset-0 bg-forest-primary/30 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                    <i data-lucide="image" class="w-4 h-4 text-white"></i>
                                </div>
                            </div>

                            <div class="flex-1 space-y-1 text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] bg-slate-200 dark:bg-slate-700 font-extrabold text-slate-750 dark:text-slate-350 px-2.5 py-0.5 rounded">
                                        BIN-402 Verification
                                    </span>
                                    <span class="text-[9px] text-slate-450 font-semibold">Truk TRK-204</span>
                                </div>
                                <h5 class="font-extrabold text-slate-800 dark:text-white leading-tight">
                                    Homeowner Elena Sudirman Unit cleared successfully.
                                </h5>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 italic">
                                    "Live Photo captured at Slipi SCBD Hub area 10:48 AM by collector Bambang Hermawan."
                                </p>
                            </div>

                            <form action="{{ route('trucks.approve-proof') }}" method="POST" class="w-full md:w-auto shrink-0">
                                @csrf
                                <input type="hidden" name="truck_id" value="TRK-204" />
                                <input type="hidden" name="sensor_id" value="BIN-402" />
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-3.5 py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-1.5 cursor-pointer border-none outline-none shrink-0">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                    <span>Approve & Close</span>
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- Proof 2 (TRK-109 -> BIN-042) --}}
                    @php
                        $posSensor2 = collect($sensors)->firstWhere('id', 'BIN-042') ?? (object)['id' => 'BIN-042', 'fillLevel' => 89];
                    @endphp
                    @if($posSensor2 && $posSensor2->fillLevel > 10)
                        <div class="bg-slate-50 dark:bg-slate-850/50 p-4 border border-slate-100 dark:border-slate-800/80 rounded-xl flex flex-col md:flex-row gap-4 items-start md:items-center transition-colors">
                            <div class="w-20 h-20 bg-slate-200 dark:bg-slate-700 rounded-xl overflow-hidden shrink-0 outline outline-slate-100 dark:outline-slate-700 select-none relative group">
                                <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDviLv7ntTNf8swTosBlO7lO7lXU_IMYeDvQiAbheHOfKRKE_toJ4yUj2KVJ2HgzEdqXxwjEOT5m7SBYgB_X4yLl-CaZTsfJB__euduRf1Gnw6vSsJBHuuPkTnbaT8lb-bMpddmgIcDH74Lsim9uI-mEuVi6wVXcCQoQqT-1NDmQWDKK0ngChI8uTUAWa7RaAg5_HnLCVhu7UhYfhmGc8N5li97vPRt5LKlVML1h90QwyhYRddogwszXU5KnUa6X6wum3zlMpJ_8as"
                                     alt="Clean bin proof 2"
                                     class="w-full h-full object-cover brightness-105"
                                     referrerpolicy="no-referrer" />
                                <div class="absolute inset-0 bg-forest-primary/30 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                    <i data-lucide="image" class="w-4 h-4 text-white"></i>
                                </div>
                            </div>

                            <div class="flex-1 space-y-1 text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] bg-slate-200 dark:bg-slate-700 font-extrabold text-slate-750 dark:text-slate-350 px-2.5 py-0.5 rounded">
                                        BIN-042 Verification
                                    </span>
                                    <span class="text-[9px] text-slate-450 font-semibold">Truk TRK-109</span>
                                </div>
                                <h5 class="font-extrabold text-slate-800 dark:text-white leading-tight">
                                    Gatot Subroto Unit cleared, recycled bags categorized.
                                </h5>
                                <p class="text-[10px] text-slate-405 dark:text-slate-500 italic">
                                    "Live Photo verified at Slipi sector 2. Cleaned bin status at 09:30 AM."
                                </p>
                            </div>

                            <form action="{{ route('trucks.approve-proof') }}" method="POST" class="w-full md:w-auto shrink-0">
                                @csrf
                                <input type="hidden" name="truck_id" value="TRK-109" />
                                <input type="hidden" name="sensor_id" value="BIN-042" />
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-3.5 py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-1.5 cursor-pointer border-none outline-none shrink-0">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                    <span>Approve & Close</span>
                                </button>
                            </form>
                        </div>
                    @endif
                    
                    @if($posSensor1->fillLevel <= 10 && $posSensor2->fillLevel <= 10)
                        <p class="p-6 text-center text-slate-400 font-bold select-none text-xs">All field collection service reports verified and approved.</p>
                    @endif
                </div>
            </div>

        </div>

        {{-- Column 2: Logistics Controls, delays & dispatches (5 columns) --}}
        <aside class="xl:col-span-5 space-y-6 w-full">
            
            {{-- Active Workload details --}}
            @if($selectedTruck)
                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors shadow-sm space-y-4">
                    <div class="flex items-center gap-2 select-none">
                        <i data-lucide="compass" class="w-4.5 h-4.5 text-forest-accent animate-spin" style="animation-duration: 8s;"></i>
                        <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                            Active Dispatch Workload ({{ $selectedTruck->id }})
                        </h4>
                    </div>

                    <div class="space-y-2 select-none text-xs">
                        <div class="flex justify-between font-bold text-slate-500">
                            <span>Assigned Zone Delivery</span>
                            <span class="text-slate-850 dark:text-white">{{ $selectedTruck->zone }}</span>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-850 p-3.5 rounded-xl border border-slate-100 dark:border-slate-800/50 shadow-sm transition-colors">
                            <div class="flex justify-between text-[11px] mb-1.5 font-bold text-slate-550">
                                <span>Route progress</span>
                                <span>{{ $selectedTruck->routeProgress }}% COMPLETE</span>
                            </div>
                            <div class="h-2 w-full bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-forest-accent rounded-full transition-all duration-500" style="width: {{ $selectedTruck->routeProgress }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-xs select-none">
                        <div class="bg-slate-50 dark:bg-slate-850 p-3 rounded-xl border border-slate-100 dark:border-slate-800/50 flex flex-col justify-between h-16 transition-colors">
                            <span class="text-[9px] text-slate-400 font-extrabold uppercase">Driver Name</span>
                            <span class="font-extrabold text-slate-800 dark:text-white">{{ $selectedTruck->driver }}</span>
                        </div>
                        <div class="bg-slate-50 dark:bg-slate-850 p-3 rounded-xl border border-slate-100 dark:border-slate-800/50 flex flex-col justify-between h-16 transition-colors">
                            <span class="text-[9px] text-slate-400 font-extrabold uppercase">Staff Companion</span>
                            <span class="font-extrabold text-slate-800 dark:text-white">{{ $selectedTruck->collector }}</span>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 dark:border-slate-800 pt-4 space-y-3">
                        <span class="block text-xs uppercase font-extrabold text-slate-400 select-none">IoT Dispatch Actions</span>
                        <button onclick="fireAutomatedDispatches()" class="w-full bg-forest-primary text-forest-mint font-bold text-xs py-3 rounded-xl border border-forest-mint-light/20 flex items-center justify-center gap-1.5 cursor-pointer shadow hover:opacity-90 active:scale-95 transition-all text-center select-none outline-none">
                            <i data-lucide="send" class="w-3.5 h-3.5"></i>
                            <span>Fire Automated Dispatch Logs</span>
                        </button>
                    </div>
                </div>
            @endif

            {{-- Delay Warnings Dispatch Form --}}
            <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors shadow-sm space-y-4">
                <div class="flex items-center gap-2 select-none">
                    <i data-lucide="shield-alert" class="w-4.5 h-4.5 text-red-650 animate-bounce"></i>
                    <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                        Manual Late Arrival warnings
                    </h4>
                </div>

                <p class="text-xs text-slate-400 leading-relaxed">
                    Manually ping a collector's phone with urgent route warnings if satellite geolocation tracking identifies an unusual route delay.
                </p>

                <form action="{{ route('trucks.delay-warning') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5 select-none">
                        <label class="block text-[10px] font-black uppercase text-slate-400">Target Driver/Collector</label>
                        <select name="truck_id" class="w-full bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 p-2.5 text-xs font-bold rounded-xl text-slate-800 dark:text-slate-150 transition-colors" required>
                            <option value="">-- Pilih Truk Logistik --</option>
                            @foreach($trucks as $t)
                                <option value="{{ $t->id }}" {{ $selectedId === $t->id ? 'selected' : '' }}>
                                    {{ $t->id }} - Driver {{ $t->driver }} ({{ $t->zone }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5 select-none">
                        <label class="block text-[10px] font-black uppercase text-slate-400">Delay Alert Warning message</label>
                        <textarea name="message" class="w-full bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 p-3 text-xs font-semibold rounded-xl text-slate-800 dark:text-slate-150 min-h-[80px] transition-colors" required>Peringatan: Posisi armada terdeteksi berhenti di luar rute operasional lebih dari 10 menit.</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl shadow active:scale-95 transition-all text-center cursor-pointer flex items-center justify-center gap-1 border-none outline-none select-none">
                        <i data-lucide="shield-alert" class="w-4 h-4"></i>
                        <span>PING LATE WARNING ALERT</span>
                    </button>
                </form>
            </div>

        </aside>

    </div>

    {{-- Create Modal --}}
    <div id="createModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center hidden animate-fade-in">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 rounded-2xl w-full max-w-md shadow-2xl space-y-4 animate-scale-up">
            <header class="pb-3 border-b border-slate-100 dark:border-slate-800">
                <h3 class="text-base font-extrabold text-forest-primary dark:text-forest-mint">Register New Truck Asset</h3>
                <p class="text-xs text-slate-400">Assigned drivers and companions to municipal transit grids.</p>
            </header>

            <form action="{{ route('trucks.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Truck ID Code</label>
                        <input type="text" name="id" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" placeholder="e.g. TRK-250" required />
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Asset Type</label>
                        <select name="type" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-850 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <option value="Heavy Duty">Heavy Duty</option>
                            <option value="Compact">Compact</option>
                            <option value="Medical">Medical (Biohazard)</option>
                        </select>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Driver Full Name</label>
                        <input type="text" name="driver" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" placeholder="Nama Supir" required />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Companion Collector</label>
                        <input type="text" name="collector" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" placeholder="Nama Petugas Lapangan" required />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Assigned Operational Zone</label>
                        <input type="text" name="zone" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" placeholder="e.g. Slipi, SCBD, Kuningan" required />
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Transit Efficacy (km/L)</label>
                        <input type="number" step="0.1" name="fuelEfficiency" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" placeholder="e.g. 4.2" required />
                    </div>

                    <div>
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Operational Status</label>
                        <select name="status" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <option value="Idle">Idle</option>
                            <option value="En Route">En Route</option>
                            <option value="Delayed">Delayed</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-slate-800 select-none">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-500 rounded-xl text-xs font-bold cursor-pointer bg-transparent">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-forest-accent hover:bg-forest-primary text-white rounded-xl text-xs font-bold cursor-pointer border-none outline-none">Apply transit Asset</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="editModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center hidden animate-fade-in">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 rounded-2xl w-full max-w-md shadow-2xl space-y-4">
            <header class="pb-3 border-b border-slate-100 dark:border-slate-800 select-none">
                <h3 class="text-base font-extrabold text-forest-primary dark:text-[--color-forest-mint]">Edit Truck Parameters</h3>
                <p class="text-xs text-slate-400">Modify driver, companions, and active operations.</p>
            </header>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Driver Full Name</label>
                        <input type="text" name="driver" id="editDriver" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" required />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Companion Collector</label>
                        <input type="text" name="collector" id="editCollector" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" required />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Assigned Operational Zone</label>
                        <input type="text" name="zone" id="editZone" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" required />
                    </div>

                    <div class="col-span-2">
                        <label class="block text-[10px] uppercase font-black text-slate-400 tracking-wider mb-1 select-none">Operational Status</label>
                        <select name="status" id="editStatus" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-805 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <option value="Idle">Idle</option>
                            <option value="En Route">En Route</option>
                            <option value="Delayed">Delayed</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-slate-800 select-none">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-500 rounded-xl text-xs font-bold cursor-pointer bg-transparent">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-forest-accent hover:bg-forest-primary text-white rounded-xl text-xs font-bold cursor-pointer border-none outline-none">Update parameters</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Create Modal triggers
    const openCreateModal = () => {
        document.getElementById('createModal').classList.remove('hidden');
    };
    const closeCreateModal = () => {
        document.getElementById('createModal').classList.add('hidden');
    };

    // Edit Modal triggers
    const openEditModal = (truck) => {
        const form = document.getElementById('editForm');
        form.action = `/trucks/${truck.id}`;
        
        document.getElementById('editDriver').value = truck.driver;
        document.getElementById('editCollector').value = truck.collector;
        document.getElementById('editZone').value = truck.zone;
        document.getElementById('editStatus').value = truck.status;

        document.getElementById('editModal').classList.remove('hidden');
    };
    const closeEditModal = () => {
        document.getElementById('editModal').classList.add('hidden');
    };

    // Simulated dispatches trigger
    const fireAutomatedDispatches = () => {
        alert("SENT DISPATCH NOTIFICATION: Fired automated WhatsApp dispatches and mobile alerts. Notify collectors of full smart bins!");
    };
</script>
@endpush
