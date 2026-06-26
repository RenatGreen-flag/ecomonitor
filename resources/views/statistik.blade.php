@extends('layouts.app')

@section('title', 'Laporan Statistik')
@section('meta_description', 'Analisis data pengelolaan sampah terintegrasi periode ini')
@section('search_placeholder', 'Cari data statistik...')

@section('content')
<div class="p-container-padding space-y-card-gap">
    {{-- Page Header & Filters --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h2 class="text-headline-lg text-on-surface">Laporan Statistik</h2>
            <p class="text-body-md text-on-surface-variant">Analisis data pengelolaan sampah terintegrasi periode ini.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <div class="bg-surface border border-outline-variant rounded-lg p-1 flex">
                <a href="{{ route('statistik', ['period' => 'daily']) }}" class="px-4 py-1.5 rounded-md text-label-lg transition-colors {{ $period === 'daily' ? 'bg-primary text-on-primary shadow-sm' : 'hover:bg-surface-container-low' }}">Daily</a>
                <a href="{{ route('statistik', ['period' => 'weekly']) }}" class="px-4 py-1.5 rounded-md text-label-lg transition-colors {{ $period === 'weekly' ? 'bg-primary text-on-primary shadow-sm' : 'hover:bg-surface-container-low' }}">Weekly</a>
                <a href="{{ route('statistik', ['period' => 'monthly']) }}" class="px-4 py-1.5 rounded-md text-label-lg transition-colors {{ $period === 'monthly' ? 'bg-primary text-on-primary shadow-sm' : 'hover:bg-surface-container-low' }}">Monthly</a>
            </div>
            <div class="flex gap-2">
                <button class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[20px]">download</span> Export PDF
                </button>
                <button class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-label-lg text-on-surface-variant hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[20px]">table_chart</span> Excel
                </button>
            </div>
        </div>
    </div>

    {{-- Bento Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-card-gap">
        {{-- Main Chart: Volume per Kategori --}}
        <div class="md:col-span-8 bg-surface border border-outline-variant rounded-xl p-6 card-shadow">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-title-lg">Volume Sampah per Kategori</h3>
                <div class="flex gap-4">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-primary"></span>
                        <span class="text-label-sm text-on-surface-variant">Organik</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-secondary"></span>
                        <span class="text-label-sm text-on-surface-variant">Anorganik</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-error"></span>
                        <span class="text-label-sm text-on-surface-variant">B3</span>
                    </div>
                </div>
            </div>
            <div class="flex items-end justify-between h-[280px] px-4 gap-6">
                @php
                    $chartDays = ['Sen', 'Sel', 'Rab', 'Kam', 'Hari ini', 'Sab', 'Min'];
                    $organicH = [60, 70, 55, 85, 95, 65, 40];
                    $inorganicH = [40, 35, 45, 30, 50, 42, 25];
                    $b3H = [10, 15, 8, 12, 20, 14, 5];
                    $opacities = [20, 40, 60, 80, 100, 40, 30];
                @endphp
                @foreach($chartDays as $i => $day)
                <div class="flex-1 flex flex-col items-center gap-3 h-full justify-end">
                    <div class="w-full flex items-end gap-1 h-full">
                        <div class="bg-primary{{ $opacities[$i] < 100 ? '/' . $opacities[$i] : '' }} w-1/3 rounded-t-sm {{ $day === 'Hari ini' ? 'shadow-sm' : '' }}" style="height: {{ $organicH[$i] }}%"></div>
                        <div class="bg-secondary{{ $opacities[$i] < 100 ? '/' . $opacities[$i] : '' }} w-1/3 rounded-t-sm {{ $day === 'Hari ini' ? 'shadow-sm' : '' }}" style="height: {{ $inorganicH[$i] }}%"></div>
                        <div class="bg-error{{ $opacities[$i] < 100 ? '/' . $opacities[$i] : '' }} w-1/3 rounded-t-sm {{ $day === 'Hari ini' ? 'shadow-sm' : '' }}" style="height: {{ $b3H[$i] }}%"></div>
                    </div>
                    <span class="text-label-sm {{ $day === 'Hari ini' ? 'font-bold text-primary' : '' }}">{{ $day }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Pie Chart: Metode Pembuangan --}}
        <div class="md:col-span-4 bg-surface border border-outline-variant rounded-xl p-6 card-shadow flex flex-col">
            <h3 class="text-title-lg mb-6">Metode Pembuangan</h3>
            <div class="flex-1 flex items-center justify-center relative">
                <div class="w-48 h-48 rounded-full flex items-center justify-center relative">
                    {{-- SVG Donut Chart --}}
                    <svg class="w-48 h-48 transform -rotate-90" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#e1e3e4" stroke-width="12"/>
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#356b10" stroke-width="12"
                            stroke-dasharray="{{ $recyclingPct * 2.51 }} {{ (100 - $recyclingPct) * 2.51 }}"
                            stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-headline-md font-bold text-secondary">{{ $recyclingPct }}%</span>
                        <span class="text-label-sm text-on-surface-variant">Daur Ulang</span>
                    </div>
                </div>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-sm bg-secondary"></div>
                        <span class="text-body-md">Daur Ulang</span>
                    </div>
                    <span class="text-label-lg">{{ number_format($totalRecycled, 1) }} Tons</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-sm bg-surface-container-highest"></div>
                        <span class="text-body-md">TPA (Landfill)</span>
                    </div>
                    <span class="text-label-lg">{{ number_format($totalLandfill, 1) }} Tons</span>
                </div>
            </div>
        </div>

        {{-- Monthly Comparison Table --}}
        <div class="md:col-span-12 bg-surface border border-outline-variant rounded-xl overflow-hidden card-shadow">
            <div class="px-6 py-4 border-b border-outline-variant flex items-center justify-between">
                <h3 class="text-title-lg">Perbandingan Bulanan</h3>
                <button class="text-primary text-label-lg flex items-center gap-1 hover:underline">
                    Lihat Semua Data <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </button>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="bg-surface-container-low">
                            <th class="px-6 py-4 text-label-lg text-on-surface-variant uppercase tracking-wider border-b border-outline-variant">Bulan</th>
                            <th class="px-6 py-4 text-label-lg text-on-surface-variant uppercase tracking-wider border-b border-outline-variant">Total Volume (Ton)</th>
                            <th class="px-6 py-4 text-label-lg text-on-surface-variant uppercase tracking-wider border-b border-outline-variant">Efisiensi</th>
                            <th class="px-6 py-4 text-label-lg text-on-surface-variant uppercase tracking-wider border-b border-outline-variant">Biaya Operasional</th>
                            <th class="px-6 py-4 text-label-lg text-on-surface-variant uppercase tracking-wider border-b border-outline-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse($monthlyStats as $stat)
                        @php
                            $monthName = \Carbon\Carbon::create($stat->year, $stat->month)->translatedFormat('F Y');
                            $efficiency = $stat->avg_efficiency ?? 0;
                            $isPositive = $efficiency > 0;
                        @endphp
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4 text-label-lg">{{ $monthName }}</td>
                            <td class="px-6 py-4 text-body-md">{{ number_format($stat->total_volume, 1) }}</td>
                            <td class="px-6 py-4 text-body-md">
                                <div class="flex items-center gap-2 {{ $isPositive ? 'text-primary' : 'text-error' }}">
                                    <span class="material-symbols-outlined text-[18px]">{{ $isPositive ? 'trending_up' : 'trending_down' }}</span>
                                    {{ $isPositive ? '+' : '' }}{{ number_format($efficiency, 1) }}%
                                </div>
                            </td>
                            <td class="px-6 py-4 text-body-md">Rp {{ number_format($stat->total_cost, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($efficiency > 3)
                                <span class="px-3 py-1 bg-primary-fixed-dim/20 text-on-primary-fixed-variant rounded-full text-label-sm font-semibold">Tercapai</span>
                                @elseif($efficiency > 0)
                                <span class="px-3 py-1 bg-tertiary-container/20 text-on-tertiary-container rounded-full text-label-sm font-semibold">Mendekati</span>
                                @else
                                <span class="px-3 py-1 bg-error-container/20 text-on-error-container rounded-full text-label-sm font-semibold">Belum Tercapai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-body-md text-on-surface-variant">Belum ada data statistik</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Bottom Metric Cards --}}
        {{-- Target Reduksi --}}
        <div class="md:col-span-4 bg-primary-container rounded-xl p-6 text-on-primary-container card-shadow">
            <div class="flex justify-between items-start mb-4">
                <span class="p-2 bg-on-primary-container/20 rounded-lg">
                    <span class="material-symbols-outlined">eco</span>
                </span>
                <span class="text-label-sm bg-on-primary-container/10 px-2 py-1 rounded">+12% vs last month</span>
            </div>
            <p class="text-label-lg opacity-80 uppercase tracking-widest">Target Reduksi</p>
            <p class="text-display-lg font-bold">{{ number_format($targetReduction, 1) }}t</p>
            <div class="mt-4 w-full bg-on-primary-container/20 h-2 rounded-full overflow-hidden">
                <div class="bg-on-primary-container h-full rounded-full" style="width: 75%"></div>
            </div>
        </div>

        {{-- Peralatan Aktif --}}
        <div class="md:col-span-4 bg-surface border border-outline-variant rounded-xl p-6 card-shadow">
            <p class="text-label-lg text-on-surface-variant mb-2">Peralatan Aktif</p>
            <div class="flex items-center gap-4">
                <div class="flex -space-x-3 overflow-hidden">
                    <div class="inline-block h-10 w-10 rounded-full ring-2 ring-surface bg-primary-container flex items-center justify-center text-on-primary-container">
                        <span class="material-symbols-outlined text-[18px]">local_shipping</span>
                    </div>
                    <div class="inline-block h-10 w-10 rounded-full ring-2 ring-surface bg-secondary-container flex items-center justify-center text-on-secondary-container">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </div>
                    <div class="inline-block h-10 w-10 rounded-full ring-2 ring-surface bg-tertiary-container flex items-center justify-center text-on-tertiary-container">
                        <span class="material-symbols-outlined text-[18px]">precision_manufacturing</span>
                    </div>
                </div>
                <div>
                    <p class="text-headline-md font-bold">{{ $activeEquipment }} / {{ $totalEquipment }}</p>
                    <p class="text-label-sm text-on-surface-variant">Unit Beroperasi</p>
                </div>
            </div>
        </div>

        {{-- Skor Keberlanjutan --}}
        <div class="md:col-span-4 bg-surface border border-outline-variant rounded-xl p-6 card-shadow flex flex-col justify-between">
            <div class="flex justify-between">
                <h4 class="text-label-lg text-on-surface-variant">Skor Keberlanjutan</h4>
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1">verified</span>
            </div>
            <div class="text-center py-2">
                <p class="text-display-lg font-bold text-primary">A+</p>
                <p class="text-label-sm text-on-surface-variant">Predikat Unggul Nasional</p>
            </div>
        </div>
    </div>
</div>
@endsection
