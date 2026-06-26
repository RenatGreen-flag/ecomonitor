<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Route as RouteModel;
use App\Models\Truck;
use App\Models\Driver;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['route.zone', 'truck', 'driver'])
            ->orderBy('scheduled_date', 'desc')
            ->get();

        $activeRoutes = Schedule::with(['route', 'truck', 'driver'])
            ->whereDate('scheduled_date', today())
            ->whereIn('status', ['in_progress', 'completed', 'delayed'])
            ->get();

        $totalRoutes = RouteModel::count();

        $todayAssignments = Schedule::with(['route.zone', 'truck', 'driver'])
            ->whereDate('scheduled_date', today())
            ->get();

        $efficiency = Schedule::whereDate('scheduled_date', today())
            ->where('status', 'completed')
            ->count();
        $totalToday = Schedule::whereDate('scheduled_date', today())->count();
        $efficiencyPct = $totalToday > 0 ? round(($efficiency / $totalToday) * 100) : 0;

        return view('jadwal', compact(
            'schedules', 'activeRoutes', 'totalRoutes',
            'todayAssignments', 'efficiencyPct'
        ));
    }
}
