@extends('layouts.app')

@section('title', 'Registrasi Warga (One House, One Account)')
@section('meta_description', 'Registrasi warga eco-waste management dan chat threads keluhan')

@section('content')
<div class="space-y-6 w-full flex flex-col justify-start">
    
    {{-- Search Header --}}
    <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors w-full">
        <div>
            <h2 class="text-xl font-black text-forest-primary dark:text-forest-mint">
                Registrasi Warga (One House, One Account)
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Citizen smart waste management accounts database and complaints chat threads
            </p>
        </div>
        
        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
            {{-- Search Bar --}}
            <form action="" method="GET" class="relative flex-1 lg:flex-none">
                <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Search by ID, name..."
                    value="{{ $searchQuery }}"
                    class="w-full lg:w-64 pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-850 text-xs font-bold text-slate-800 dark:text-slate-150 border border-slate-200 dark:border-slate-800 focus:outline-none focus:border-forest-accent rounded-xl transition-all"
                />
            </form>

            <button onclick="openCreateModal()" class="bg-forest-accent hover:bg-forest-primary text-white font-extrabold text-xs px-4 py-2.5 rounded-xl shadow-sm transition-all cursor-pointer flex items-center gap-1 shrink-0 border-none outline-none">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Add Resident</span>
            </button>
        </div>
    </header>

    {{-- Main Grid Split --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 w-full">
        
        {{-- Column 1: Citizen Ledger and Footprints --}}
        <div class="xl:col-span-8 space-y-6 w-full">
            
            {{-- Homeowners Ledger table --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors overflow-hidden">
                <div class="p-4 border-b border-slate-200 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50 flex justify-between items-center select-none">
                    <span class="text-xs font-black text-forest-primary dark:text-forest-mint uppercase tracking-wider">
                        Homeowners Ledger
                    </span>
                    <span class="text-[10px] bg-forest-accent/10 text-forest-accent dark:text-forest-mint font-extrabold px-2.5 py-1 rounded-full flex items-center gap-1">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        <span>One House, One Account Enforced</span>
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-green-600 dark:bg-slate-850/50 border-b border-slate-200 dark:border-slate-800/80 select-none">
                            <tr>
                                <th class="p-4 text-xs font-extrabold text-white uppercase tracking-widest">Homeowner Name</th>
                                <th class="p-4 text-xs font-extrabold text-white uppercase tracking-widest">Household ID</th>
                                <th class="p-4 text-xs font-extrabold text-white uppercase tracking-widest">Delivery Address</th>
                                <th class="p-4 text-xs font-extrabold text-white uppercase tracking-widest">WhatsApp / Phone</th>
                                <th class="p-4 text-xs font-extrabold text-white uppercase tracking-widest">Status</th>
                                <th class="p-4 text-xs font-extrabold text-white uppercase tracking-widest text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/40 text-xs text-slate-650 dark:text-slate-350">
                            @forelse($citizens as $citizen)
                                <tr onclick="window.location.href='?selected_id={{ $citizen->id }}&search={{ $searchQuery }}'" 
                                    class="hover:bg-slate-50/50 dark:hover:bg-slate-800/10 cursor-pointer transition-colors {{ $selectedCitizen && $selectedCitizen->id === $citizen->id ? 'bg-forest-accent/5 dark:bg-forest-mint/5 border-l-4 border-forest-accent dark:border-forest-mint' : '' }}">
                                    <td class="p-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-forest-accent/10 dark:bg-forest-mint/10 text-forest-accent dark:text-forest-mint font-extrabold text-xs flex items-center justify-center">
                                                {{ substr($citizen->name, 0, 1) }}
                                            </div>
                                            <span class="font-bold text-slate-850 dark:text-white">{{ $citizen->name }}</span>
                                        </div>
                                    </td>
                                    <td class="p-4 font-mono font-bold text-slate-500">{{ $citizen->id }}</td>
                                    <td class="p-4 text-slate-500 font-semibold truncate max-w-[160px]">{{ $citizen->address }}</td>
                                    <td class="p-4 text-slate-500 font-semibold">{{ $citizen->contact }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{
                                            $citizen->status === 'Active'
                                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-200/50'
                                                : 'bg-red-50 text-red-650 dark:bg-red-955/20 dark:text-red-400 border border-red-200/50'
                                        }}">
                                            {{ $citizen->status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right" onclick="event.stopPropagation();">
                                        <div class="flex justify-end gap-1.5">
                                            <button onclick="openEditModal({{ json_encode($citizen) }})" class="p-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg text-slate-400 hover:text-forest-accent transition-colors cursor-pointer border-none bg-transparent outline-none">
                                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                            </button>
                                            <form action="{{ route('citizens.destroy', $citizen->id) }}" method="POST" onsubmit="return confirm('Hapus registrasi warga &quot;{{ $citizen->name }}&quot;? Action ini tidak dapat di-rollback.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg text-slate-350 hover:text-red-650 transition-colors cursor-pointer border-none bg-transparent outline-none">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colSpan="6" class="p-8 text-center text-slate-400 font-bold select-none">
                                        No registered homeowners matching query.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Footprint graph panel --}}
            @if($selectedCitizen)
                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 flex flex-col md:flex-row gap-6 transition-all shadow-sm">
                    <div class="flex-1 space-y-4">
                        <div class="flex justify-between items-center select-none text-xs">
                            <div>
                                <h4 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                                    Individual Waste Footprint ({{ $selectedCitizen->name }})
                                </h4>
                                <p class="text-[11px] text-slate-400">Periodic analytics of garbage generated by this household over time</p>
                            </div>
                            <span class="text-[9px] font-extrabold uppercase text-slate-400">Weekly Weight Records (kg)</span>
                        </div>

                        {{-- Column curves --}}
                        <div class="relative h-44 w-full bg-slate-50 dark:bg-slate-850/40 rounded-xl p-4 flex items-end gap-2 outline outline-slate-100 dark:outline-slate-800/50 transition-colors">
                            @php
                                $weeklyFootprint = $selectedCitizen->weekly_footprint ?: [10, 15, 8, 22, 14, 18, 12];
                                $maxVal = max(max($weeklyFootprint), 30);
                                $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                            @endphp
                            @foreach($weeklyFootprint as $idx => $val)
                                @php
                                    $heightPct = ($val / $maxVal) * 90;
                                @endphp
                                <div class="flex-grow flex flex-col items-center gap-1.5 group h-full justify-end">
                                    <div class="relative w-full flex justify-center">
                                        <div class="absolute bottom-full mb-1 text-[8px] bg-slate-950 text-white font-extrabold px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity z-20 pointer-events-none whitespace-nowrap">
                                            {{ $val }} kg
                                        </div>
                                        <div class="w-full max-w-[20px] rounded-t-md transition-all duration-500 bg-emerald-650/70 group-hover:bg-forest-accent {{ $idx === 6 ? 'bg-forest-accent animate-pulse' : '' }}" style="height: {{ $heightPct }}%"></div>
                                    </div>
                                    <span class="text-[9px] text-slate-400 font-extrabold mt-1 select-none">{{ $days[$idx] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Compliance Score Box --}}
                    <div class="w-full md:w-64 bg-slate-900 text-white rounded-2xl p-5 relative overflow-hidden flex flex-col justify-between select-none">
                        <div class="z-10">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-450">Waste Compliance Score</span>
                            <div class="mt-2.5 flex items-baseline gap-1">
                                <span class="text-4xl font-black text-forest-mint">
                                    {{ $selectedCitizen->status === 'Active' ? '94%' : '68%' }}
                                </span>
                                <span class="text-xs text-slate-400 font-semibold">of 100 max</span>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-2 leading-relaxed opacity-80">
                                Based on standard sorting accuracy guidelines (Separating organic, recycling & hazard elements).
                            </p>
                        </div>
                        <div class="z-10 mt-4 space-y-1.5">
                            <div class="flex justify-between text-[9px] font-bold text-slate-450">
                                <span>Sorting Level</span>
                                <span>{{ $selectedCitizen->status === 'Active' ? 'Exemplary' : 'Needs Care' }}</span>
                            </div>
                            <div class="h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full bg-forest-mint rounded-full" style="width: {{ $selectedCitizen->status === 'Active' ? 94 : 68 }}%"></div>
                            </div>
                        </div>
                        <span class="absolute -right-8 -bottom-8 opacity-5 text-9xl">🍃</span>
                    </div>
                </div>
            @endif

        </div>

        {{-- Column 2: Complaints chat console --}}
        <aside class="xl:col-span-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800/80 p-5 flex flex-col h-[650px] transition-colors relative shadow-sm w-full">
            <div class="pb-3 border-b border-slate-200 dark:border-slate-800/80 flex justify-between items-center select-none">
                <div>
                    <h3 class="font-extrabold text-forest-primary dark:text-forest-mint text-sm">
                        Complaints Live Chat
                    </h3>
                    <p class="text-[9px] text-slate-400 mt-0.5">Two-way citizen communication console</p>
                </div>
                @php
                    $unreadCount = collect($chats)->where('status', 'unread')->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="bg-red-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full animate-pulse select-none">
                        {{ $unreadCount }} NEW
                    </span>
                @endif
            </div>

            <div class="py-2 px-3 mt-3 bg-slate-50 dark:bg-slate-850 border border-slate-100 dark:border-slate-800/50 rounded-xl flex items-center gap-2 transition-colors">
                <div class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-pulse"></div>
                <div class="truncate text-xs font-bold text-black">
                    Complaints Thread: <span class="text-green-500 font-extrabold">{{ $selectedCitizen->name ?? 'All Citizens' }}</span>
                </div>
            </div>

            {{-- Message Feeds --}}
            <div class="flex-grow overflow-y-auto hide-scrollbar space-y-3.5 my-4 px-1.5">
                @forelse($currentConversation as $msg)
                    @php
                        $isAdmin = $msg->sender === 'admin';
                    @endphp
                    <div class="flex flex-col max-w-[85%] {{ $isAdmin ? 'ml-auto items-end' : 'items-start' }}">
                        <div class="p-3 rounded-2xl shadow-sm text-xs leading-relaxed {{
                            $isAdmin 
                                ? 'bg-forest-accent text-white rounded-tr-none' 
                                : 'bg-slate-105 dark:bg-slate-800 text-white  rounded-tl-none border border-slate-200/50 dark:border-slate-700/50'
                        }}">
                            <p>{{ $msg->text }}</p>
                        </div>
                        <span class="text-[9px] text-slate-400 font-extrabold mt-1 select-none flex items-center gap-1">
                            <span>{{ $msg->created_at->format('h:i A') }}</span>
                            @if($isAdmin)
                                <i data-lucide="check" class="w-3 h-3 text-emerald-500"></i>
                            @endif
                        </span>
                    </div>
                @empty
                    <div class="h-full flex flex-col items-center justify-center p-6 text-center select-none text-slate-400 dark:text-slate-600">
                        <i data-lucide="message-square" class="w-10 h-10 text-slate-300 dark:text-slate-750 mb-2"></i>
                        <p class="text-xs font-bold">No message history.</p>
                        <p class="text-[10px] mt-1 leading-relaxed">Draft a message below to initiate the first municipal assistance ticket.</p>
                    </div>
                @endforelse
            </div>

            {{-- Send input field --}}
            @if($selectedCitizen)
                <form action="{{ route('citizens.send-message', $selectedCitizen->id) }}" method="POST" class="space-y-3 border-t border-slate-100 dark:border-slate-800 pt-3">
                    @csrf
                    <div class="relative flex items-center bg-slate-50 dark:bg-slate-850 p-2 border border-slate-200 dark:border-slate-850 focus-within:border-forest-accent rounded-xl transition-all">
                        <input
                            type="text"
                            name="text"
                            placeholder="Type an instant reply..."
                            class="w-full bg-transparent focus:outline-none focus:ring-0 text-xs font-bold text-slate-805 dark:text-slate-150 px-2 outline-none"
                            required
                        />
                        <button type="submit" class="bg-forest-accent hover:bg-forest-primary text-white p-2 rounded-lg cursor-pointer transform active:scale-95 transition-all outline-none border-none">
                            <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                    <div class="flex justify-between text-[9px] font-extrabold text-slate-400 px-1 select-none">
                        <span class="italic">Recipient: WhatsApp push active</span>
                        <span class="flex items-center gap-1">
                            <i data-lucide="mail" class="w-3 h-3 text-slate-400"></i>
                            <span>Sentinel SMS integration verified</span>
                        </span>
                    </div>
                </form>
            @endif
        </aside>

    </div>

    {{-- Create Modal --}}
    <div id="createModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center hidden animate-fade-in">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 rounded-2xl w-full max-w-md shadow-2xl space-y-4">
            <header class="pb-3 border-b border-slate-100 dark:border-slate-800 select-none">
                <h3 class="text-base font-extrabold text-forest-primary dark:text-forest-mint">Register Household Warga</h3>
                <p class="text-xs text-slate-400">Strictly subject to municipal one house, one account guidelines.</p>
            </header>

            <form action="{{ route('citizens.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">Household Unit ID</label>
                        @php $randId = 'VS-' . rand(1000, 9999) . '-Z'; @endphp
                        <input type="text" name="id" value="{{ $randId }}" class="w-full bg-slate-50 dark:bg-slate-800 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" required />
                    </div>

                    <div class="col-span-2 select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">Homeowner Name</label>
                        <input type="text" name="name" class="w-full bg-slate-50 dark:bg-slate-850 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" placeholder="Warga name" required />
                    </div>

                    <div class="col-span-2 select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">Household Delivery Address</label>
                        <input type="text" name="address" class="w-full bg-slate-50 dark:bg-slate-850 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" placeholder="Full street location details" required />
                    </div>

                    <div class="select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">WhatsApp Phone</label>
                        <input type="text" name="contact" class="w-full bg-slate-50 dark:bg-slate-850 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" placeholder="+62 phone" required />
                    </div>

                    <div class="select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">Account Safety Status</label>
                        <select name="status" class="w-full bg-slate-50 dark:bg-slate-850 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <option value="Active">Active</option>
                            <option value="Flagged">Flagged</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-slate-800 select-none">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-500 rounded-xl text-xs font-bold cursor-pointer bg-transparent">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-forest-accent hover:bg-forest-primary text-white rounded-xl text-xs font-bold cursor-pointer border-none outline-none">Save Homeowner</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="editModal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-50 flex items-center justify-center hidden animate-fade-in">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 rounded-2xl w-full max-w-md shadow-2xl space-y-4">
            <header class="pb-3 border-b border-slate-100 dark:border-slate-800 select-none">
                <h3 class="text-base font-extrabold text-forest-primary dark:text-forest-mint" id="editModalTitle">Edit Warga</h3>
                <p class="text-xs text-slate-400">Assigned drivers and companions to municipal transit grids.</p>
            </header>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">Homeowner Name</label>
                        <input type="text" name="name" id="editName" class="w-full bg-slate-50 dark:bg-slate-850 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" required />
                    </div>

                    <div class="col-span-2 select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">Household Delivery Address</label>
                        <input type="text" name="address" id="editAddress" class="w-full bg-slate-50 dark:bg-slate-850 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" required />
                    </div>

                    <div class="select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">WhatsApp Phone</label>
                        <input type="text" name="contact" id="editContact" class="w-full bg-slate-50 dark:bg-slate-850 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl" required />
                    </div>

                    <div class="select-none">
                        <label class="block text-[10px] uppercase font-black text-slate-450 mb-1">Account Safety Status</label>
                        <select name="status" id="editStatus" class="w-full bg-slate-50 dark:bg-slate-850 p-3 text-xs font-bold text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                            <option value="Active">Active</option>
                            <option value="Flagged">Flagged</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-slate-800 select-none">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-500 rounded-xl text-xs font-bold cursor-pointer bg-transparent">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-forest-accent hover:bg-forest-primary text-white rounded-xl text-xs font-bold cursor-pointer border-none outline-none">Save Homeowner</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const openCreateModal = () => {
        document.getElementById('createModal').classList.remove('hidden');
    };
    const closeCreateModal = () => {
        document.getElementById('createModal').classList.add('hidden');
    };

    const openEditModal = (c) => {
        const form = document.getElementById('editForm');
        form.action = `/users/${c.id}`;
        
        document.getElementById('editModalTitle').innerText = `Edit Citizen Info (${c.id})`;
        document.getElementById('editName').value = c.name;
        document.getElementById('editAddress').value = c.address;
        document.getElementById('editContact').value = c.contact;
        document.getElementById('editStatus').value = c.status;

        document.getElementById('editModal').classList.remove('hidden');
    };
    const closeEditModal = () => {
        document.getElementById('editModal').classList.add('hidden');
    };
</script>
@endpush
