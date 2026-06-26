<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WasteBin;
use App\Models\SensorReading;
use App\Models\EarlyWarning;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SettingsController extends Controller
{
    public function index()
    {
        $admin = User::first(); // Grab first admin for profile settings mockup
        $adminName = $admin->name ?? 'Julian Verdant';
        $adminEmail = $admin->email ?? 'julian.verdant@satu.jakarta.go.id';

        return view('settings', compact('adminName', 'adminEmail'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
        ]);

        $admin = User::first();
        if ($admin) {
            $admin->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Profil administrator diperbarui secara offline!');
    }

    public function simulate(Request $request)
    {
        $type = $request->get('type', '');

        if ($type === 'overflow') {
            // Simulated Bin-402 (let's assume it maps to our BIN-001 or find/create BIN-402)
            $bin = WasteBin::firstOrCreate(
                ['bin_code' => 'BIN-402'],
                [
                    'zone_id' => 1,
                    'address' => 'Jl. Sudirman No. 12 (SCBD)',
                    'latitude' => -6.2090,
                    'longitude' => 106.8465,
                    'capacity_liters' => 1000,
                ]
            );

            $bin->update([
                'current_fill_level' => 102.00,
                'sensor_status' => 'active',
            ]);

            // Add sensor reading
            SensorReading::create([
                'waste_bin_id' => $bin->id,
                'fill_level' => 102.00,
                'temperature' => 28.00,
                'humidity' => 60.00,
                'battery_level' => 35.00,
                'read_at' => Carbon::now(),
            ]);

            // Check if active warning exists
            $exists = EarlyWarning::where('sensor_id', 'BIN-402')
                ->where('type', 'overflow')
                ->where('acknowledged', false)
                ->exists();

            if (!$exists) {
                EarlyWarning::create([
                    'id' => 'WRN-' . rand(200, 999),
                    'type' => 'overflow',
                    'sensor_id' => 'BIN-402',
                    'location' => 'Jl. Sudirman No. 12 (SCBD)',
                    'title' => 'Bin Overflowing Instantly (BIN-402)',
                    'description' => 'Sensor reports capacity is fully crossed (102% overflow metrics).',
                    'timestamp' => Carbon::now()->format('h:i A'),
                    'severity' => 'critical',
                    'acknowledged' => false,
                ]);
            }

            ActivityLog::create([
                'user_id' => 1,
                'type' => 'capacity_warning',
                'title' => 'Peringatan Kapasitas',
                'description' => 'BIN-402 di Jl. Sudirman telah mencapai 102% kapasitas',
                'icon' => 'alert-triangle',
                'color' => 'warning',
            ]);

            return redirect()->route('settings.index')
                ->with('success', 'SIMULATION SENT: Triggered 102% overflow at SCBD Bin-402.');

        } elseif ($type === 'thermal') {
            // Simulated Bin-118
            $bin = WasteBin::firstOrCreate(
                ['bin_code' => 'BIN-118'],
                [
                    'zone_id' => 1,
                    'address' => 'Central Park Entrance Hub',
                    'latitude' => -6.1950,
                    'longitude' => 106.8235,
                    'capacity_liters' => 1000,
                ]
            );

            $bin->update([
                'sensor_status' => 'inactive',
            ]);

            // Add sensor reading
            SensorReading::create([
                'waste_bin_id' => $bin->id,
                'fill_level' => 48.00,
                'temperature' => 48.00, // spikes!
                'humidity' => 30.00,
                'battery_level' => 0.00, // dead battery
                'read_at' => Carbon::now(),
            ]);

            // Create temperature spike warning
            $existsTemp = EarlyWarning::where('sensor_id', 'BIN-118')
                ->where('type', 'temperature')
                ->where('acknowledged', false)
                ->exists();

            if (!$existsTemp) {
                EarlyWarning::create([
                    'id' => 'WRN-' . rand(200, 999),
                    'type' => 'temperature',
                    'sensor_id' => 'BIN-118',
                    'location' => 'Central Park Entrance Hub',
                    'title' => 'Anomalous Temp Spikes (BIN-118)',
                    'description' => 'Temperature sensor readings registered internal heating threshold limits of 48°C.',
                    'timestamp' => Carbon::now()->format('h:i A'),
                    'severity' => 'warning',
                    'acknowledged' => false,
                ]);
            }

            // Create hardware failure warning
            $existsHw = EarlyWarning::where('sensor_id', 'BIN-118')
                ->where('type', 'hardware')
                ->where('acknowledged', false)
                ->exists();

            if (!$existsHw) {
                EarlyWarning::create([
                    'id' => 'WRN-' . rand(200, 999),
                    'type' => 'hardware',
                    'sensor_id' => 'BIN-118',
                    'location' => 'Central Park Entrance Cluster',
                    'title' => 'Hardware Failure Detected (BIN-118)',
                    'description' => 'Signal loss confirmed at Park Avenue Cluster. Immediate intervention required.',
                    'timestamp' => Carbon::now()->format('h:i A'),
                    'severity' => 'critical',
                    'acknowledged' => false,
                ]);
            }

            ActivityLog::create([
                'user_id' => 1,
                'type' => 'capacity_warning',
                'title' => 'Peringatan Kapasitas',
                'description' => 'Sensor BIN-118 di Central Park mengalami kenaikan suhu ekstrem 48°C',
                'icon' => 'alert-triangle',
                'color' => 'error',
            ]);

            return redirect()->route('settings.index')
                ->with('success', 'SIMULATION SENT: Thermal anomaly (48°C) pushed to Central Park Entrance (BIN-118).');

        } elseif ($type === 'battery') {
            // Lower battery of BIN-402
            $bin = WasteBin::where('bin_code', 'BIN-402')->first();
            if ($bin) {
                SensorReading::create([
                    'waste_bin_id' => $bin->id,
                    'fill_level' => $bin->current_fill_level,
                    'temperature' => 28.00,
                    'humidity' => 60.00,
                    'battery_level' => 10.00, // 10% (equivalent to 3.2V)
                    'read_at' => Carbon::now(),
                ]);
            }

            ActivityLog::create([
                'user_id' => 1,
                'type' => 'capacity_warning',
                'title' => 'Peringatan Baterai',
                'description' => 'Baterai sensor BIN-402 terdeteksi lemah (< 15%)',
                'icon' => 'alert-triangle',
                'color' => 'warning',
            ]);

            return redirect()->route('settings.index')
                ->with('success', 'SIMULATION SENT: Battery drop simulation launched for bin BIN-402 (Weak VDC: 3.2V).');
        }

        return redirect()->route('settings.index');
    }
}
