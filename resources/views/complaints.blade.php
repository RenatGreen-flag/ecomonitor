@extends('layouts.app')

@section('title', 'Complaints & Hardware Tickets Portal')
@section('meta_description', 'Review, analyze, and resolve homeowner hardware malfunctions and routing complaints')

@section('content')
<div class="space-y-6 w-full flex flex-col justify-start">
    
    {{-- Header --}}
    <header class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors select-none w-full animate-fade-in">
        <h2 class="text-xl font-black text-forest-primary dark:text-forest-mint flex items-center gap-2">
            <i data-lucide="message-square" class="text-forest-accent"></i>
            <span>Complaints & Hardware Tickets Portal</span>
        </h2>
        <p class="text-xs text-slate-400 mt-1">
            Review, analyze, and resolve homeowner hardware malfunctions and routing complaints
        </p>
    </header>

    {{-- Split Layout Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 w-full">
        
        {{-- Column 1: Tickets Ledger (7 cols) --}}
        <div class="xl:col-span-7 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800/80 overflow-hidden transition-colors flex flex-col justify-between w-full shadow-sm">
            <div>
                <div class="p-4 border-b border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 select-none">
                    <span class="text-xs font-black text-forest-primary dark:text-forest-mint uppercase tracking-wider">Citizen Assistance Queue</span>
                </div>

                <div class="divide-y divide-slate-100 dark:divide-slate-800/40 text-xs text-slate-650 dark:text-slate-350">
                    @forelse($tickets as $ticket)
                        <div class="p-5 hover:bg-slate-50/50 dark:hover:bg-slate-850/10 transition-colors flex justify-between items-start gap-4">
                            <div class="space-y-1.5 flex-1 select-none text-xs">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[9px] bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded font-black text-slate-500">{{ $ticket->id }}</span>
                                    <span class="text-[9px] uppercase font-black px-2 py-0.5 rounded-full {{
                                        $ticket->status === 'resolved'
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20'
                                            : 'bg-amber-50 text-amber-600 dark:bg-amber-950/20 animate-pulse border border-amber-200/50'
                                    }}">
                                        {{ $ticket->status }}
                                    </span>
                                    <h4 class="font-extrabold text-slate-850 dark:text-white">{{ $ticket->title }}</h4>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-405 leading-relaxed">
                                    "{{ $ticket->message }}"
                                </p>
                                <div class="flex items-center gap-3 text-[10px] font-semibold text-slate-400">
                                    <span>Initiated by: {{ $ticket->citizen_name }}</span>
                                    <span>•</span>
                                    <span>Created: {{ $ticket->created_at->format('Y-m-d') }}</span>
                                </div>
                            </div>

                            @if($ticket->status === 'pending')
                                <form action="{{ route('complaints.resolve', $ticket->id) }}" method="POST" class="shrink-0 select-none">
                                    @csrf
                                    <button type="submit" class="bg-forest-accent hover:bg-forest-primary text-white font-extrabold text-[9px] px-3.5 py-2.5 rounded-xl transition-all shadow-sm border-none outline-none cursor-pointer">
                                        Approve & Close
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-slate-400 font-bold select-none">
                            No active homeowner complaints or hardware tickets recorded. Excellent city compliance!
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- SLA parameters --}}
            <div class="p-4 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-205 dark:border-slate-800 text-[10px] font-semibold text-slate-400 select-none flex justify-between items-center transition-colors">
                <span class="flex items-center gap-1">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                    <span>SLA Response threshold: Under 12 minutes verified</span>
                </span>
                <span class="flex items-center gap-1">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span>Direct WhatsApp communication sync active</span>
                </span>
            </div>
        </div>

        {{-- Column 2: Create ticket form (5 cols) --}}
        <aside class="xl:col-span-5 bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-200 dark:border-slate-800/80 transition-colors shadow-sm space-y-4 w-full">
            <h3 class="text-sm font-extrabold text-forest-primary dark:text-forest-mint select-none border-b border-slate-100 dark:border-slate-800 pb-2.5 flex items-center gap-1.5">
                <i data-lucide="sparkles" class="w-4.5 h-4.5 text-forest-accent"></i>
                <span>Generate Citizen Help Ticket Manual</span>
            </h3>

            <p class="text-xs text-slate-400 leading-relaxed">
                Log dynamic, physical complaints manually received via phone calls or face-to-face counter briefings. Subject to standard city help rules.
            </p>

            <form action="{{ route('complaints.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1 select-none">
                    <label class="block text-[10px] font-black uppercase text-slate-400">Citizen Reporter Name</label>
                    <input
                        type="text"
                        name="citizen_name"
                        placeholder="e.g. Julian Waters"
                        class="w-full bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 p-2.5 text-xs font-bold rounded-xl text-slate-850 dark:text-slate-100 placeholder-slate-400 transition-colors outline-none"
                        required
                    />
                </div>

                <div class="space-y-1 select-none">
                    <label class="block text-[10px] font-black uppercase text-slate-400">Ticket Category Title</label>
                    <input
                        type="text"
                        name="title"
                        placeholder="e.g. Broken physical casing lock"
                        class="w-full bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 p-2.5 text-xs font-bold rounded-xl text-slate-850 dark:text-slate-100 placeholder-slate-400 transition-colors outline-none"
                        required
                    />
                </div>

                <div class="space-y-1 select-none">
                    <label class="block text-[10px] font-black uppercase text-slate-400">Citizen Message Details</label>
                    <textarea
                        name="message"
                        placeholder="Detail complaint information here..."
                        class="w-full bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 p-3 text-xs font-semibold rounded-xl text-slate-850 dark:text-slate-100 min-h-[90px] placeholder-slate-400 transition-colors outline-none"
                        required
                    ></textarea>
                </div>

                <button
                    type="submit"
                    class="w-full bg-forest-accent hover:bg-forest-primary text-white font-extrabold text-xs py-3 rounded-xl shadow cursor-pointer text-center select-none border-none outline-none"
                >
                    GENERATE CITIZEN COMPLAINT
                </button>
            </form>
        </aside>

    </div>

</div>
@endsection
