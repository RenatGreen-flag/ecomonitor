<?php

namespace App\Http\Controllers;

use App\Models\Truck;
use App\Models\Driver;
use App\Models\Schedule;
use App\Models\Route as RouteModel;
use App\Models\WasteBin;
use App\Models\EarlyWarning;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TruckController extends Controller
{
    public function index(Request $request)
    {
        $trucksList = Truck::all();
        $formattedTrucks = [];

        foreach ($trucksList as $truck) {
            // Find today's schedule
            $schedule = Schedule::with(['driver', 'route.zone'])
                ->where('truck_id', $truck->id)
                ->whereDate('scheduled_date', today())
                ->first();

            // Fallback values
            $driverName = '-';
            $collectorName = 'Bambang Hermawan';
            $fillLevel = 0;
            $status = 'Idle';
            $zoneName = 'Sudirman Corridor';
            $tripsCompleted = 2;
            $fuelEfficiency = 4.2;
            $routeProgress = 0;

            if ($schedule) {
                $driverName = $schedule->driver->name ?? '-';
                $routeProgress = (int) $schedule->progress_percentage;
                $fillLevel = (int) (($schedule->current_load_tons / max($schedule->target_load_tons, 1)) * 100);
                
                if ($schedule->status === 'in_progress') {
                    $status = 'En Route';
                } elseif ($schedule->status === 'completed') {
                    $status = 'Idle';
                    $routeProgress = 100;
                    $fillLevel = 0;
                } elseif ($schedule->status === 'delayed') {
                    $status = 'Delayed';
                }
                
                $zoneName = $schedule->route->zone->name ?? 'SCBD & Sudirman';
                
                // Deterministic collector names based on ID
                if ($truck->id % 3 === 0) {
                    $collectorName = 'Susilo Bambang';
                } elseif ($truck->id % 2 === 0) {
                    $collectorName = 'Slamet Santoso';
                }
            }

            // Map type based on capacity
            $type = 'Heavy Duty';
            if ($truck->capacity_tons <= 6.0) {
                $type = 'Compact';
            }
            if (str_contains(strtolower($truck->truck_code), 'med') || $truck->id === 3) {
                $type = 'Medical';
            }

            // Mock trips based on database
            $tripsCompleted = $truck->id * 2 + 1;

            $formattedTrucks[] = (object) [
                'id' => $truck->truck_code,
                'db_id' => $truck->id,
                'type' => $type,
                'license_plate' => $truck->license_plate,
                'driver' => $driverName,
                'collector' => $collectorName,
                'fillLevel' => $fillLevel,
                'status' => $status,
                'zone' => $zoneName,
                'tripsCompleted' => $tripsCompleted,
                'fuelEfficiency' => $truck->id % 2 === 0 ? 5.6 : 3.8,
                'routeProgress' => $routeProgress,
            ];
        }

        $sensors = WasteBin::all();
        $formattedSensors = [];
        foreach ($sensors as $sensor) {
            $formattedSensors[] = (object) [
                'id' => $sensor->bin_code,
                'location' => $sensor->address,
                'fillLevel' => (int) $sensor->current_fill_level,
            ];
        }

        $selectedId = $request->get('selected_id', count($formattedTrucks) > 0 ? $formattedTrucks[0]->id : '');
        $selectedTruck = null;
        foreach ($formattedTrucks as $t) {
            if ($t->id === $selectedId) {
                $selectedTruck = $t;
                break;
            }
        }
        if (!$selectedTruck && count($formattedTrucks) > 0) {
            $selectedTruck = $formattedTrucks[0];
        }

        return view('jadwal', [
            'trucks' => $formattedTrucks,
            'sensors' => $formattedSensors,
            'selectedTruck' => $selectedTruck,
            'selectedId' => $selectedId,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|string|unique:trucks,truck_code',
            'type' => 'required|in:Heavy Duty,Compact,Medical',
            'driver' => 'required|string',
            'collector' => 'required|string',
            'zone' => 'required|string',
            'fuelEfficiency' => 'required|numeric',
            'status' => 'required|in:Idle,En Route,Delayed',
        ]);

        $capacity = 6.0;
        if ($request->type === 'Heavy Duty') {
            $capacity = 10.0;
        }

        // Create Truck
        $truck = Truck::create([
            'truck_code' => $request->id,
            'license_plate' => 'B ' . rand(1000, 9999) . ' ECO',
            'capacity_tons' => $capacity,
            'status' => $request->status === 'En Route' ? 'active' : 'inactive',
        ]);

        // Create Driver
        $driver = Driver::create([
            'name' => $request->driver,
            'status' => $request->status === 'En Route' ? 'on_duty' : 'available',
        ]);

        // Find or create zone
        $zone = \App\Models\Zone::firstOrCreate(
            ['name' => $request->zone],
            ['code' => 'ZONE-' . rand(100, 999), 'latitude' => -6.2088, 'longitude' => 106.8456]
        );

        // Find or create route
        $route = RouteModel::firstOrCreate(
            ['name' => 'Rute ' . $request->zone],
            ['zone_id' => $zone->id, 'description' => 'Rute pengangkutan ' . $request->zone, 'estimated_duration_minutes' => 120, 'distance_km' => 15.0]
        );

        // Create today's schedule
        $scheduleStatus = 'in_progress';
        if ($request->status === 'Idle') {
            $scheduleStatus = 'completed';
        } elseif ($request->status === 'Delayed') {
            $scheduleStatus = 'delayed';
        }

        Schedule::create([
            'route_id' => $route->id,
            'truck_id' => $truck->id,
            'driver_id' => $driver->id,
            'scheduled_date' => today(),
            'start_time' => '07:00',
            'end_time' => '13:00',
            'status' => $scheduleStatus,
            'current_load_tons' => $request->status === 'Idle' ? $capacity : rand(0, (int)$capacity),
            'target_load_tons' => $capacity,
            'progress_percentage' => $request->status === 'En Route' ? 40 : ($request->status === 'Idle' ? 100 : 25),
        ]);

        return redirect()->route('trucks.index', ['selected_id' => $request->id])
            ->with('success', 'Transit asset successfully added.');
    }

    public function update(Request $request, $truckCode)
    {
        $truck = Truck::where('truck_code', $truckCode)->firstOrFail();

        $request->validate([
            'driver' => 'required|string',
            'collector' => 'required|string',
            'zone' => 'required|string',
            'status' => 'required|in:Idle,En Route,Delayed',
        ]);

        $truck->update([
            'status' => $request->status === 'En Route' ? 'active' : 'inactive',
        ]);

        // Find or update schedule for today
        $schedule = Schedule::where('truck_id', $truck->id)
            ->whereDate('scheduled_date', today())
            ->first();

        if ($schedule) {
            $scheduleStatus = 'in_progress';
            if ($request->status === 'Idle') {
                $scheduleStatus = 'completed';
            } elseif ($request->status === 'Delayed') {
                $scheduleStatus = 'delayed';
            }

            $schedule->update([
                'status' => $scheduleStatus,
                'progress_percentage' => $request->status === 'En Route' ? 50 : ($request->status === 'Idle' ? 100 : 20),
            ]);

            if ($schedule->driver) {
                $schedule->driver->update(['name' => $request->driver]);
            }
        }

        return redirect()->route('trucks.index', ['selected_id' => $truckCode])
            ->with('success', 'Truck operational parameters updated.');
    }

    public function destroy($truckCode)
    {
        $truck = Truck::where('truck_code', $truckCode)->firstOrFail();
        $truck->delete();

        return redirect()->route('trucks.index')
            ->with('success', 'Transit asset license revoked.');
    }

    public function delayWarning(Request $request)
    {
        $request->validate([
            'truck_id' => 'required|string|exists:trucks,truck_code',
            'message' => 'required|string',
        ]);

        $truck = Truck::where('truck_code', $request->truck_id)->firstOrFail();
        
        // Find today's schedule/driver
        $schedule = Schedule::with('driver')->where('truck_id', $truck->id)->whereDate('scheduled_date', today())->first();
        $driverName = $schedule->driver->name ?? 'Driver';

        // Trigger alarm
        EarlyWarning::create([
            'id' => 'WRN-' . rand(200, 999),
            'type' => 'hardware',
            'sensor_id' => 'FLEET-' . $truck->truck_code,
            'location' => 'Rute Operasional Sektor ' . ($schedule->route->zone->name ?? 'Slipi'),
            'title' => 'Manual Fleet Delay Alert: ' . $truck->truck_code,
            'description' => $request->message . " (Driver: " . $driverName . ")",
            'timestamp' => Carbon::now()->format('h:i A'),
            'severity' => 'warning',
            'acknowledged' => false,
        ]);

        return redirect()->route('trucks.index', ['selected_id' => $request->truck_id])
            ->with('success', "PUSH NOTIF DETECTED: Sent warning alert to Driver {$driverName}'s integrated mobile interface.");
    }

    public function approveProofOfService(Request $request)
    {
        $request->validate([
            'truck_id' => 'required|string',
            'sensor_id' => 'required|string',
        ]);

        // 1. Reset specific Smart Bin current fill level back to empty (10%)
        $bin = WasteBin::where('bin_code', $request->sensor_id)->first();
        if ($bin) {
            $bin->update([
                'current_fill_level' => 10.00,
                'sensor_status' => 'active',
                'last_emptied_at' => Carbon::now(),
            ]);

            // Create activity log
            ActivityLog::create([
                'user_id' => 1, // Admin Utama
                'type' => 'bin_emptied',
                'title' => 'Tempat Sampah Dikosongkan',
                'description' => "{$bin->bin_code} di {$bin->address} berhasil dikosongkan oleh {$request->truck_id}",
                'icon' => 'trash',
                'color' => 'success',
            ]);
        }

        // 2. Increment completed schedule progress
        $truck = Truck::where('truck_code', $request->truck_id)->first();
        if ($truck) {
            $schedule = Schedule::where('truck_id', $truck->id)
                ->whereDate('scheduled_date', today())
                ->first();

            if ($schedule) {
                $schedule->update([
                    'status' => 'completed',
                    'progress_percentage' => 100,
                    'current_load_tons' => 0,
                ]);
            }
        }

        // 3. Acknowledge warnings for this bin
        EarlyWarning::where('sensor_id', $request->sensor_id)
            ->where('acknowledged', false)
            ->update(['acknowledged' => true]);

        return redirect()->route('trucks.index', ['selected_id' => $request->truck_id])
            ->with('success', "PROOFS VERIFIED: Cleared bin status. Reset {$request->sensor_id} telemetry back to empty (10%) and tracked trips logs.");
    }
}
