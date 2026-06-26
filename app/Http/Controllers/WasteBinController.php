<?php

namespace App\Http\Controllers;

use App\Models\WasteBin;
use App\Models\Truck;
use App\Models\Schedule;
use App\Models\EarlyWarning;
use App\Models\Zone;
use Illuminate\Http\Request;

class WasteBinController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');

        $query = WasteBin::with('zone');

        if ($filter === 'penuh') {
            $query->where('current_fill_level', '>=', 80);
        } elseif ($filter === 'hampir_penuh') {
            $query->whereBetween('current_fill_level', [50, 79.99]);
        }

        $wasteBins = $query->get();
        $zones = Zone::all();

        // Get trucks and today's status
        $trucksList = Truck::all();
        $trucks = [];
        foreach ($trucksList as $truck) {
            $schedule = Schedule::where('truck_id', $truck->id)
                ->whereDate('scheduled_date', today())
                ->first();

            $status = 'Idle';
            $progress = 0;
            if ($schedule) {
                if ($schedule->status === 'in_progress') {
                    $status = 'En Route';
                } elseif ($schedule->status === 'completed') {
                    $status = 'Idle';
                } elseif ($schedule->status === 'delayed') {
                    $status = 'Delayed';
                }
                $progress = $schedule->progress_percentage;
            }

            $trucks[] = (object) [
                'id' => $truck->truck_code,
                'status' => $status,
                'progress' => $progress,
            ];
        }

        $warnings = EarlyWarning::where('acknowledged', false)->get();

        return view('peta-lokasi', compact('wasteBins', 'zones', 'filter', 'trucks', 'warnings'));
    }

    public function show(WasteBin $wasteBin)
    {
        $wasteBin->load(['zone', 'sensorReadings' => function ($q) {
            $q->latest()->take(10);
        }]);

        return response()->json($wasteBin);
    }
}
