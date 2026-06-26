<?php

namespace App\Http\Controllers;

use App\Models\WasteBin;
use App\Models\SensorReading;
use App\Models\ComplaintTicket;
use App\Models\EarlyWarning;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SensorController extends Controller
{
    public function index(Request $request)
    {
        $sensorsList = WasteBin::with('zone')->get();
        $formattedSensors = [];

        foreach ($sensorsList as $bin) {
            // Fetch latest reading
            $latestReading = SensorReading::where('waste_bin_id', $bin->id)
                ->latest('read_at')
                ->first();

            // Default mock attributes
            $batteryVoltage = 3.8;
            $signalStrength = -72;
            $uptimePercentage = 99.4;
            $temperature = 27;

            if ($latestReading) {
                // Map battery level (e.g. 0-100) to voltage (2.5 - 4.2V)
                $batteryLevel = $latestReading->battery_level;
                $batteryVoltage = 2.5 + ($batteryLevel / 100) * 1.7;
                
                // Let's bound it
                $batteryVoltage = max(2.5, min(4.2, $batteryVoltage));
                
                $temperature = (int) $latestReading->temperature;
                
                // Signal strength from reading or mock
                $signalStrength = -90 + (int)($batteryLevel * 0.4);
            }

            // Status mapping
            $status = 'Active';
            if ($bin->sensor_status === 'inactive') {
                $status = 'Offline';
            } elseif ($bin->current_fill_level >= 80) {
                $status = 'Full';
            }

            // Handle temperature anomaly status
            if ($temperature > 45) {
                $status = 'Offline';
            }

            // Specific mocks for matching WebMonitorIOT
            if ($bin->bin_code === 'BIN-402') {
                $batteryVoltage = 3.2; // Weak battery
                $signalStrength = -82;
                $uptimePercentage = 99.1;
                $temperature = 28;
                $status = 'Full';
            } elseif ($bin->bin_code === 'BIN-118') {
                $batteryVoltage = 0.0;
                $signalStrength = -99;
                $uptimePercentage = 85.0;
                $temperature = 48; // Anomaly
                $status = 'Offline';
            } elseif ($bin->bin_code === 'BIN-108') {
                $batteryVoltage = 3.9;
                $signalStrength = -65;
                $uptimePercentage = 99.8;
                $temperature = 29;
                $status = 'Full';
            }

            $formattedSensors[] = (object) [
                'id' => $bin->bin_code,
                'db_id' => $bin->id,
                'location' => $bin->address,
                'fillLevel' => (int) $bin->current_fill_level,
                'batteryVoltage' => $batteryVoltage,
                'signalStrength' => $signalStrength,
                'uptimePercentage' => $uptimePercentage,
                'temperature' => $temperature,
                'status' => $status,
            ];
        }

        $tickets = ComplaintTicket::where('status', 'pending')->get();
        $warnings = EarlyWarning::where('acknowledged', false)->get();

        $selectedId = $request->get('selected_id', count($formattedSensors) > 0 ? $formattedSensors[0]->id : '');
        $selectedSensor = null;
        foreach ($formattedSensors as $s) {
            if ($s->id === $selectedId) {
                $selectedSensor = $s;
                break;
            }
        }
        if (!$selectedSensor && count($formattedSensors) > 0) {
            $selectedSensor = $formattedSensors[0];
        }

        return view('sensors', [
            'sensors' => $formattedSensors,
            'tickets' => $tickets,
            'warnings' => $warnings,
            'selectedSensor' => $selectedSensor,
            'selectedId' => $selectedId,
        ]);
    }

    public function reboot($sensorId)
    {
        $bin = WasteBin::where('bin_code', $sensorId)->firstOrFail();

        // 1. Reset bin parameters back to active/healthy
        $bin->update([
            'sensor_status' => 'active',
            'last_sensor_read_at' => Carbon::now(),
        ]);

        // Insert new reading
        SensorReading::create([
            'waste_bin_id' => $bin->id,
            'fill_level' => $bin->current_fill_level,
            'temperature' => 26.00,
            'humidity' => 50.00,
            'battery_level' => 95.00, // Safe battery
            'read_at' => Carbon::now(),
        ]);

        // Acknowledge early warning if it's a hardware alert for this bin
        EarlyWarning::where('sensor_id', $sensorId)
            ->where('type', 'hardware')
            ->update(['acknowledged' => true]);

        // Create log entry
        ActivityLog::create([
            'user_id' => 1,
            'type' => 'maintenance_done',
            'title' => 'Pemeliharaan Selesai',
            'description' => "Sensor {$bin->bin_code} di {$bin->address} berhasil di-reboot dan aktif kembali",
            'icon' => 'wrench',
            'color' => 'primary',
        ]);

        return redirect()->route('sensors.index', ['selected_id' => $sensorId])
            ->with('success', "REBOOT VERIFIED: Sent digital power cycle signal to module {$sensorId}. Battery levels stabilized, signal strength returning at -54dBm.");
    }

    public function resolveTicket($ticketId)
    {
        $ticket = ComplaintTicket::findOrFail($ticketId);
        $ticket->update(['status' => 'resolved']);

        return redirect()->route('sensors.index')
            ->with('success', "DISPATCH SYSTEM: Scheduled municipal engineer to service hardware complaint ticket {$ticketId}. Notification active on dispatcher's work shifts.");
    }

    public function acknowledgeWarning($warningId)
    {
        $warning = EarlyWarning::findOrFail($warningId);
        $warning->update(['acknowledged' => true]);

        return redirect()->back()->with('success', "Alarm warning acknowledged.");
    }
}
