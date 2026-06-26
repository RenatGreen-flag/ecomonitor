<?php

namespace App\Http\Controllers;

use App\Models\WasteStatistic;
use App\Models\WasteCollection;
use App\Models\Truck;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'monthly');

        // Weekly chart data
        $weeklyData = WasteStatistic::whereDate('date', '>=', now()->subDays(7))
            ->orderBy('date')
            ->get();

        // Recycling percentage
        $totalRecycled = WasteStatistic::whereMonth('date', now()->month)->sum('recycled_tons');
        $totalLandfill = WasteStatistic::whereMonth('date', now()->month)->sum('landfill_tons');
        $totalWaste = $totalRecycled + $totalLandfill;
        $recyclingPct = $totalWaste > 0 ? round(($totalRecycled / $totalWaste) * 100) : 0;

        // Monthly comparison
        $monthlyStats = WasteStatistic::selectRaw(
            'YEAR(date) as year, MONTH(date) as month, 
             SUM(total_volume_tons) as total_volume,
             AVG(efficiency_percentage) as avg_efficiency,
             SUM(operational_cost) as total_cost')
            ->groupByRaw('YEAR(date), MONTH(date)')
            ->orderByRaw('YEAR(date) DESC, MONTH(date) DESC')
            ->take(6)
            ->get();

        // Active equipment
        $activeEquipment = Truck::where('status', 'active')->count();
        $totalEquipment = Truck::count();

        // Target reduksi
        $targetReduction = WasteStatistic::whereMonth('date', now()->month)
            ->sum('recycled_tons');

        return view('statistik', compact(
            'weeklyData', 'recyclingPct', 'totalRecycled', 'totalLandfill',
            'monthlyStats', 'activeEquipment', 'totalEquipment',
            'targetReduction', 'period'
        ));
    }
}
