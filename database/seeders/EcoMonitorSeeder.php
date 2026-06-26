<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Driver;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\SensorReading;
use App\Models\Truck;
use App\Models\User;
use App\Models\WasteBin;
use App\Models\WasteCollection;
use App\Models\WasteStatistic;
use App\Models\Zone;
use App\Models\Citizen;
use App\Models\ChatMessage;
use App\Models\ComplaintTicket;
use App\Models\EarlyWarning;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EcoMonitorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =====================================================================
        // ZONES
        // =====================================================================
        $zoneA = Zone::create([
            'name' => 'Zona A - Central',
            'code' => 'ZONE-A',
            'latitude' => -6.2088000,
            'longitude' => 106.8456000,
            'status' => 'waspada',
        ]);

        $zoneB = Zone::create([
            'name' => 'Zona B - West',
            'code' => 'ZONE-B',
            'latitude' => -6.1862000,
            'longitude' => 106.8340000,
            'status' => 'aman',
        ]);

        $zoneC = Zone::create([
            'name' => 'Zona C - South',
            'code' => 'ZONE-C',
            'latitude' => -6.2615000,
            'longitude' => 106.8106000,
            'status' => 'penuh',
        ]);

        $zoneD = Zone::create([
            'name' => 'Zona D - East',
            'code' => 'ZONE-D',
            'latitude' => -6.2250000,
            'longitude' => 106.9004000,
            'status' => 'aman',
        ]);

        // =====================================================================
        // USERS
        // =====================================================================
        $adminUtama = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@ecomonitor.id',
            'password' => Hash::make('password'),
            'role' => 'superuser',
            'wilayah' => 'Jakarta',
        ]);

        $budiUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@ecomonitor.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'wilayah' => 'Jakarta Pusat',
        ]);

        // =====================================================================
        // WASTE BINS (10+ bins with varying fill levels across zones)
        // =====================================================================
        $bins = [
            // Zone A - Central
            ['bin_code' => 'BIN-001', 'zone_id' => $zoneA->id, 'address' => 'Jl. Sudirman No. 1',    'latitude' => -6.2088000, 'longitude' => 106.8456000, 'capacity_liters' => 1000, 'current_fill_level' => 85.50, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(8),  'last_sensor_read_at' => Carbon::now()->subMinutes(5)],
            ['bin_code' => 'BIN-002', 'zone_id' => $zoneA->id, 'address' => 'Jl. Sudirman No. 15',   'latitude' => -6.2095000, 'longitude' => 106.8460000, 'capacity_liters' => 800,  'current_fill_level' => 72.30, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(6),  'last_sensor_read_at' => Carbon::now()->subMinutes(3)],
            ['bin_code' => 'BIN-003', 'zone_id' => $zoneA->id, 'address' => 'Jl. Thamrin No. 8',     'latitude' => -6.1960000, 'longitude' => 106.8232000, 'capacity_liters' => 1200, 'current_fill_level' => 45.00, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(4),  'last_sensor_read_at' => Carbon::now()->subMinutes(10)],

            // Zone B - West
            ['bin_code' => 'BIN-012', 'zone_id' => $zoneB->id, 'address' => 'Jl. Gatot Subroto No. 5', 'latitude' => -6.2350000, 'longitude' => 106.8270000, 'capacity_liters' => 1000, 'current_fill_level' => 30.00, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(2),  'last_sensor_read_at' => Carbon::now()->subMinutes(8)],
            ['bin_code' => 'BIN-013', 'zone_id' => $zoneB->id, 'address' => 'Jl. Kebon Sirih No. 12', 'latitude' => -6.1870000, 'longitude' => 106.8350000, 'capacity_liters' => 800,  'current_fill_level' => 55.80, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(5),  'last_sensor_read_at' => Carbon::now()->subMinutes(12)],
            ['bin_code' => 'BIN-014', 'zone_id' => $zoneB->id, 'address' => 'Jl. Menteng Raya No. 3', 'latitude' => -6.1890000, 'longitude' => 106.8380000, 'capacity_liters' => 1000, 'current_fill_level' => 22.10, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(3),  'last_sensor_read_at' => Carbon::now()->subMinutes(7)],

            // Zone C - South
            ['bin_code' => 'BIN-042', 'zone_id' => $zoneC->id, 'address' => 'Jl. Kemang Raya No. 20', 'latitude' => -6.2600000, 'longitude' => 106.8120000, 'capacity_liters' => 1200, 'current_fill_level' => 92.40, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(12), 'last_sensor_read_at' => Carbon::now()->subMinutes(2)],
            ['bin_code' => 'BIN-045', 'zone_id' => $zoneC->id, 'address' => 'Jl. Kemang Selatan No. 8', 'latitude' => -6.2630000, 'longitude' => 106.8090000, 'capacity_liters' => 1000, 'current_fill_level' => 67.50, 'sensor_status' => 'active',   'last_emptied_at' => Carbon::now()->subHours(7),  'last_sensor_read_at' => Carbon::now()->subMinutes(15)],
            ['bin_code' => 'BIN-046', 'zone_id' => $zoneC->id, 'address' => 'Jl. Ampera Raya No. 15', 'latitude' => -6.2580000, 'longitude' => 106.8150000, 'capacity_liters' => 800,  'current_fill_level' => 88.00, 'sensor_status' => 'maintenance', 'last_emptied_at' => Carbon::now()->subHours(10), 'last_sensor_read_at' => Carbon::now()->subHours(1)],

            // Zone D - East
            ['bin_code' => 'BIN-088', 'zone_id' => $zoneD->id, 'address' => 'Jl. Casablanca No. 10', 'latitude' => -6.2260000, 'longitude' => 106.9010000, 'capacity_liters' => 1200, 'current_fill_level' => 15.20, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(1),  'last_sensor_read_at' => Carbon::now()->subMinutes(4)],
            ['bin_code' => 'BIN-089', 'zone_id' => $zoneD->id, 'address' => 'Jl. MT Haryono No. 22', 'latitude' => -6.2280000, 'longitude' => 106.8980000, 'capacity_liters' => 1000, 'current_fill_level' => 40.60, 'sensor_status' => 'active',      'last_emptied_at' => Carbon::now()->subHours(3),  'last_sensor_read_at' => Carbon::now()->subMinutes(6)],
            ['bin_code' => 'BIN-090', 'zone_id' => $zoneD->id, 'address' => 'Jl. Kalibata Raya No. 5', 'latitude' => -6.2550000, 'longitude' => 106.8560000, 'capacity_liters' => 800,  'current_fill_level' => 78.90, 'sensor_status' => 'active',     'last_emptied_at' => Carbon::now()->subHours(9),  'last_sensor_read_at' => Carbon::now()->subMinutes(20)],
        ];

        $createdBins = [];
        foreach ($bins as $binData) {
            $createdBins[] = WasteBin::create($binData);
        }

        // =====================================================================
        // TRUCKS
        // =====================================================================
        $truck1 = Truck::create([
            'truck_code' => 'TRK-082',
            'license_plate' => 'B 1234 ECO',
            'capacity_tons' => 6.00,
            'status' => 'active',
            'current_latitude' => -6.2100000,
            'current_longitude' => 106.8450000,
        ]);

        $truck2 = Truck::create([
            'truck_code' => 'TRK-112',
            'license_plate' => 'B 5678 ECO',
            'capacity_tons' => 8.00,
            'status' => 'active',
            'current_latitude' => -6.1950000,
            'current_longitude' => 106.8230000,
        ]);

        $truck3 = Truck::create([
            'truck_code' => 'TRK-045',
            'license_plate' => 'B 9012 ECO',
            'capacity_tons' => 6.00,
            'status' => 'active',
            'current_latitude' => -6.2610000,
            'current_longitude' => 106.8100000,
        ]);

        $truck4 = Truck::create([
            'truck_code' => 'TRK-099',
            'license_plate' => 'B 3456 ECO',
            'capacity_tons' => 10.00,
            'status' => 'active',
            'current_latitude' => -6.2270000,
            'current_longitude' => 106.9000000,
        ]);

        // =====================================================================
        // DRIVERS
        // =====================================================================
        $driver1 = Driver::create([
            'user_id' => $budiUser->id,
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'license_number' => 'SIM-A-001234',
            'status' => 'on_duty',
        ]);

        $driver2 = Driver::create([
            'user_id' => null,
            'name' => 'Agus Salim',
            'phone' => '081234567891',
            'license_number' => 'SIM-A-001235',
            'status' => 'on_duty',
        ]);

        $driver3 = Driver::create([
            'user_id' => null,
            'name' => 'Eko Wijaya',
            'phone' => '081234567892',
            'license_number' => 'SIM-A-001236',
            'status' => 'on_duty',
        ]);

        $driver4 = Driver::create([
            'user_id' => null,
            'name' => 'Siti Aminah',
            'phone' => '081234567893',
            'license_number' => 'SIM-A-001237',
            'status' => 'on_duty',
        ]);

        // =====================================================================
        // ROUTES
        // =====================================================================
        $route1 = Route::create([
            'name' => 'Rute Sudirman-A',
            'zone_id' => $zoneA->id,
            'description' => 'Rute pengangkutan sampah area Jl. Sudirman dan sekitarnya',
            'estimated_duration_minutes' => 120,
            'distance_km' => 15.50,
        ]);

        $route2 = Route::create([
            'name' => 'Rute Menteng-C',
            'zone_id' => $zoneB->id,
            'description' => 'Rute pengangkutan sampah area Menteng dan sekitarnya',
            'estimated_duration_minutes' => 90,
            'distance_km' => 12.30,
        ]);

        $route3 = Route::create([
            'name' => 'Rute Thamrin-B',
            'zone_id' => $zoneA->id,
            'description' => 'Rute pengangkutan sampah area Jl. Thamrin dan sekitarnya',
            'estimated_duration_minutes' => 100,
            'distance_km' => 13.80,
        ]);

        $route4 = Route::create([
            'name' => 'Rute Kemang-F',
            'zone_id' => $zoneC->id,
            'description' => 'Rute pengangkutan sampah area Kemang dan sekitarnya',
            'estimated_duration_minutes' => 110,
            'distance_km' => 18.20,
        ]);

        // =====================================================================
        // TODAY'S SCHEDULES (matching design)
        // =====================================================================
        $today = Carbon::today();

        // TRK-082 — in_progress 67%
        Schedule::create([
            'route_id' => $route1->id,
            'truck_id' => $truck1->id,
            'driver_id' => $driver1->id,
            'scheduled_date' => $today,
            'start_time' => '06:00',
            'end_time' => '12:00',
            'status' => 'in_progress',
            'current_load_tons' => 4.02,
            'target_load_tons' => 6.00,
            'progress_percentage' => 67.00,
            'notes' => 'Pengangkutan area Sudirman sedang berjalan',
        ]);

        // TRK-112 — completed
        Schedule::create([
            'route_id' => $route2->id,
            'truck_id' => $truck2->id,
            'driver_id' => $driver2->id,
            'scheduled_date' => $today,
            'start_time' => '05:30',
            'end_time' => '10:30',
            'status' => 'completed',
            'current_load_tons' => 8.00,
            'target_load_tons' => 8.00,
            'progress_percentage' => 100.00,
            'notes' => 'Pengangkutan area Menteng selesai',
            'completed_at' => Carbon::now()->subHours(2),
        ]);

        // TRK-045 — delayed
        Schedule::create([
            'route_id' => $route3->id,
            'truck_id' => $truck3->id,
            'driver_id' => $driver3->id,
            'scheduled_date' => $today,
            'start_time' => '07:00',
            'end_time' => '13:00',
            'status' => 'delayed',
            'current_load_tons' => 2.40,
            'target_load_tons' => 6.00,
            'progress_percentage' => 40.00,
            'notes' => 'Tertunda karena kemacetan di Jl. Thamrin',
        ]);

        // TRK-099 — in_progress 25%
        Schedule::create([
            'route_id' => $route4->id,
            'truck_id' => $truck4->id,
            'driver_id' => $driver4->id,
            'scheduled_date' => $today,
            'start_time' => '08:00',
            'end_time' => '14:00',
            'status' => 'in_progress',
            'current_load_tons' => 2.50,
            'target_load_tons' => 10.00,
            'progress_percentage' => 25.00,
            'notes' => 'Baru memulai rute Kemang',
        ]);

        // =====================================================================
        // WASTE STATISTICS — 7 days of data for weekly chart
        // =====================================================================
        $weeklyData = [
            ['days_ago' => 6, 'total' => 38.50, 'organic' => 22.80, 'inorganic' => 12.90, 'b3' => 2.80, 'recycled' => 10.50, 'landfill' => 5.20, 'efficiency' => 88.00, 'cost' => 4200000, 'timeliness' => 89.00, 'fuel' => 12.00, 'satisfaction' => 4.5, 'target' => 'tercapai'],
            ['days_ago' => 5, 'total' => 40.20, 'organic' => 24.10, 'inorganic' => 13.10, 'b3' => 3.00, 'recycled' => 11.20, 'landfill' => 5.50, 'efficiency' => 90.00, 'cost' => 4350000, 'timeliness' => 90.00, 'fuel' => 13.00, 'satisfaction' => 4.6, 'target' => 'tercapai'],
            ['days_ago' => 4, 'total' => 35.80, 'organic' => 21.50, 'inorganic' => 11.80, 'b3' => 2.50, 'recycled' => 9.80,  'landfill' => 4.80, 'efficiency' => 85.00, 'cost' => 3900000, 'timeliness' => 87.00, 'fuel' => 11.00, 'satisfaction' => 4.4, 'target' => 'belum_tercapai'],
            ['days_ago' => 3, 'total' => 41.50, 'organic' => 24.90, 'inorganic' => 13.60, 'b3' => 3.00, 'recycled' => 11.80, 'landfill' => 5.60, 'efficiency' => 91.00, 'cost' => 4500000, 'timeliness' => 91.00, 'fuel' => 14.00, 'satisfaction' => 4.7, 'target' => 'tercapai'],
            ['days_ago' => 2, 'total' => 39.70, 'organic' => 23.80, 'inorganic' => 13.00, 'b3' => 2.90, 'recycled' => 11.00, 'landfill' => 5.40, 'efficiency' => 89.00, 'cost' => 4280000, 'timeliness' => 90.00, 'fuel' => 13.50, 'satisfaction' => 4.6, 'target' => 'tercapai'],
            ['days_ago' => 1, 'total' => 43.10, 'organic' => 25.90, 'inorganic' => 14.00, 'b3' => 3.20, 'recycled' => 12.00, 'landfill' => 5.90, 'efficiency' => 93.00, 'cost' => 4600000, 'timeliness' => 93.00, 'fuel' => 15.50, 'satisfaction' => 4.8, 'target' => 'tercapai'],
            ['days_ago' => 0, 'total' => 42.80, 'organic' => 25.60, 'inorganic' => 14.20, 'b3' => 3.00, 'recycled' => 12.40, 'landfill' => 5.80, 'efficiency' => 92.00, 'cost' => 4500000, 'timeliness' => 92.00, 'fuel' => 15.00, 'satisfaction' => 4.8, 'target' => 'tercapai'],
        ];

        foreach ($weeklyData as $day) {
            WasteStatistic::create([
                'zone_id' => null,
                'date' => Carbon::today()->subDays($day['days_ago']),
                'total_volume_tons' => $day['total'],
                'organic_tons' => $day['organic'],
                'inorganic_tons' => $day['inorganic'],
                'b3_tons' => $day['b3'],
                'recycled_tons' => $day['recycled'],
                'landfill_tons' => $day['landfill'],
                'efficiency_percentage' => $day['efficiency'],
                'operational_cost' => $day['cost'],
                'pickup_timeliness_pct' => $day['timeliness'],
                'fuel_savings_pct' => $day['fuel'],
                'citizen_satisfaction' => $day['satisfaction'],
                'target_status' => $day['target'],
            ]);
        }

        // =====================================================================
        // MONTHLY STATISTICS (Nov 2023, Dec 2023, Jan 2024 — matching design)
        // =====================================================================
        $monthlyData = [
            ['year' => 2023, 'month' => 11, 'total' => 1180.50, 'organic' => 708.30, 'inorganic' => 389.50, 'b3' => 82.70,  'recycled' => 320.40, 'landfill' => 155.20, 'efficiency' => 87.00, 'cost' => 125000000, 'timeliness' => 88.00, 'fuel' => 11.00, 'satisfaction' => 4.3, 'target' => 'tercapai'],
            ['year' => 2023, 'month' => 12, 'total' => 1250.80, 'organic' => 750.50, 'inorganic' => 412.70, 'b3' => 87.60,  'recycled' => 345.60, 'landfill' => 168.40, 'efficiency' => 89.00, 'cost' => 132000000, 'timeliness' => 89.50, 'fuel' => 12.50, 'satisfaction' => 4.5, 'target' => 'tercapai'],
            ['year' => 2024, 'month' => 1,  'total' => 1310.20, 'organic' => 786.10, 'inorganic' => 432.30, 'b3' => 91.80,  'recycled' => 368.80, 'landfill' => 172.60, 'efficiency' => 91.00, 'cost' => 138000000, 'timeliness' => 91.00, 'fuel' => 14.00, 'satisfaction' => 4.7, 'target' => 'tercapai'],
        ];

        foreach ($monthlyData as $month) {
            // Create one record per month at the 15th (mid-month representative)
            WasteStatistic::create([
                'zone_id' => null,
                'date' => Carbon::create($month['year'], $month['month'], 15),
                'total_volume_tons' => $month['total'],
                'organic_tons' => $month['organic'],
                'inorganic_tons' => $month['inorganic'],
                'b3_tons' => $month['b3'],
                'recycled_tons' => $month['recycled'],
                'landfill_tons' => $month['landfill'],
                'efficiency_percentage' => $month['efficiency'],
                'operational_cost' => $month['cost'],
                'pickup_timeliness_pct' => $month['timeliness'],
                'fuel_savings_pct' => $month['fuel'],
                'citizen_satisfaction' => $month['satisfaction'],
                'target_status' => $month['target'],
            ]);
        }

        // =====================================================================
        // ACTIVITY LOGS (5+ recent activities matching dashboard design)
        // =====================================================================
        ActivityLog::create([
            'user_id' => $adminUtama->id,
            'type' => 'bin_emptied',
            'title' => 'Tempat Sampah Dikosongkan',
            'description' => 'BIN-042 di Jl. Kemang Raya berhasil dikosongkan oleh TRK-045',
            'icon' => 'trash',
            'color' => 'success',
            'created_at' => Carbon::now()->subMinutes(15),
            'updated_at' => Carbon::now()->subMinutes(15),
        ]);

        ActivityLog::create([
            'user_id' => $adminUtama->id,
            'type' => 'capacity_warning',
            'title' => 'Peringatan Kapasitas',
            'description' => 'BIN-001 di Jl. Sudirman telah mencapai 85% kapasitas',
            'icon' => 'alert-triangle',
            'color' => 'warning',
            'created_at' => Carbon::now()->subMinutes(45),
            'updated_at' => Carbon::now()->subMinutes(45),
        ]);

        ActivityLog::create([
            'user_id' => $adminUtama->id,
            'type' => 'route_optimized',
            'title' => 'Rute Dioptimalkan',
            'description' => 'Rute Sudirman-A telah dioptimalkan, penghematan 12% bahan bakar',
            'icon' => 'route',
            'color' => 'info',
            'created_at' => Carbon::now()->subHours(1),
            'updated_at' => Carbon::now()->subHours(1),
        ]);

        ActivityLog::create([
            'user_id' => $budiUser->id,
            'type' => 'maintenance_done',
            'title' => 'Pemeliharaan Selesai',
            'description' => 'Sensor BIN-046 di Jl. Ampera telah diperbaiki dan aktif kembali',
            'icon' => 'wrench',
            'color' => 'primary',
            'created_at' => Carbon::now()->subHours(2),
            'updated_at' => Carbon::now()->subHours(2),
        ]);

        ActivityLog::create([
            'user_id' => $budiUser->id,
            'type' => 'schedule_completed',
            'title' => 'Jadwal Selesai',
            'description' => 'TRK-112 telah menyelesaikan rute Menteng-C tepat waktu',
            'icon' => 'check-circle',
            'color' => 'success',
            'created_at' => Carbon::now()->subHours(2)->subMinutes(30),
            'updated_at' => Carbon::now()->subHours(2)->subMinutes(30),
        ]);

        ActivityLog::create([
            'user_id' => $adminUtama->id,
            'type' => 'capacity_warning',
            'title' => 'Peringatan Kapasitas',
            'description' => 'BIN-046 di Jl. Ampera Raya telah mencapai 88% kapasitas',
            'icon' => 'alert-triangle',
            'color' => 'warning',
            'created_at' => Carbon::now()->subHours(3),
            'updated_at' => Carbon::now()->subHours(3),
        ]);

        ActivityLog::create([
            'user_id' => $budiUser->id,
            'type' => 'bin_emptied',
            'title' => 'Tempat Sampah Dikosongkan',
            'description' => 'BIN-088 di Jl. Casablanca berhasil dikosongkan oleh TRK-099',
            'icon' => 'trash',
            'color' => 'success',
            'created_at' => Carbon::now()->subHours(4),
            'updated_at' => Carbon::now()->subHours(4),
        ]);

        // =====================================================================
        // SENSOR READINGS (for waste bins — recent readings)
        // =====================================================================
        foreach ($createdBins as $bin) {
            // Create 5 sensor readings per bin over the last few hours
            for ($i = 0; $i < 5; $i++) {
                $minutesAgo = $i * 30;
                $fillVariation = max(0, min(100, $bin->current_fill_level - ($i * rand(2, 5))));

                SensorReading::create([
                    'waste_bin_id' => $bin->id,
                    'fill_level' => round($fillVariation, 2),
                    'temperature' => round(rand(250, 380) / 10, 2),
                    'humidity' => round(rand(400, 850) / 10, 2),
                    'battery_level' => round(rand(700, 1000) / 10, 2),
                    'read_at' => Carbon::now()->subMinutes($minutesAgo),
                ]);
            }
        }

        // =====================================================================
        // WASTE COLLECTIONS (some collection records)
        // =====================================================================
        WasteCollection::create([
            'waste_bin_id' => $createdBins[0]->id, // BIN-001
            'schedule_id' => 1,
            'volume_collected_kg' => 850.00,
            'waste_type' => 'organik',
            'collected_at' => Carbon::now()->subHours(8),
        ]);

        WasteCollection::create([
            'waste_bin_id' => $createdBins[6]->id, // BIN-042
            'schedule_id' => 3,
            'volume_collected_kg' => 1100.00,
            'waste_type' => 'anorganik',
            'collected_at' => Carbon::now()->subHours(6),
        ]);

        WasteCollection::create([
            'waste_bin_id' => $createdBins[9]->id, // BIN-088
            'schedule_id' => 4,
            'volume_collected_kg' => 960.00,
            'waste_type' => 'b3',
            'collected_at' => Carbon::now()->subHours(1),
        ]);

        WasteCollection::create([
            'waste_bin_id' => $createdBins[3]->id, // BIN-012
            'schedule_id' => 2,
            'volume_collected_kg' => 780.00,
            'waste_type' => 'organik',
            'collected_at' => Carbon::now()->subHours(2),
        ]);

        // =====================================================================
        // CITIZENS (from WebMonitorIOT)
        // =====================================================================
        Citizen::create([
            'id' => 'VS-8821-X',
            'name' => 'Elena Rodriguez',
            'address' => 'Jl. Sudirman No. 12 (SCBD)',
            'contact' => '+62 811-921-884',
            'status' => 'Active',
            'weekly_footprint' => [12, 15, 14, 18, 11, 13, 14.2],
            'monthly_footprint' => [48, 55, 50, 58],
        ]);

        Citizen::create([
            'id' => 'VS-1209-A',
            'name' => 'Marcus Chen',
            'address' => 'Plaza Indonesia - South Gate Residence',
            'contact' => '+62 812-449-332',
            'status' => 'Active',
            'weekly_footprint' => [18, 22, 19, 21, 24, 20, 19.5],
            'monthly_footprint' => [75, 82, 78, 85],
        ]);

        Citizen::create([
            'id' => 'VS-4490-K',
            'name' => 'Julian Waters',
            'address' => 'Kuningan Park District No. 45',
            'contact' => '+62 818-092-771',
            'status' => 'Flagged',
            'weekly_footprint' => [25, 28, 30, 29, 32, 35, 34.0],
            'monthly_footprint' => [110, 115, 120, 128],
        ]);

        Citizen::create([
            'id' => 'VS-3221-M',
            'name' => 'Sarah Toussaint',
            'address' => 'Jl. Gatot Subroto Kav. 34 Apt 7B',
            'contact' => '+62 813-010-449',
            'status' => 'Active',
            'weekly_footprint' => [8, 10, 9, 12, 11, 10, 10.8],
            'monthly_footprint' => [38, 42, 40, 44],
        ]);

        Citizen::create([
            'id' => 'VS-5510-L',
            'name' => 'Andi Wijaya',
            'address' => 'Central Park Entrance Residences Tower A',
            'contact' => '+62 855-321-109',
            'status' => 'Active',
            'weekly_footprint' => [15, 17, 16, 18, 14, 19, 17.5],
            'monthly_footprint' => [62, 68, 65, 70],
        ]);

        // =====================================================================
        // CHAT MESSAGES (from WebMonitorIOT)
        // =====================================================================
        ChatMessage::create([
            'id' => 'MSG-001',
            'citizen_id' => 'VS-8821-X',
            'sender' => 'citizen',
            'sender_name' => 'Elena Rodriguez',
            'text' => 'Hello Verdant Sentinel team. My smart bin is showing as "Full" on the app but it is currently empty. Is there a sensor calibration issue?',
            'status' => 'unread',
            'created_at' => Carbon::now()->subMinutes(60),
        ]);

        ChatMessage::create([
            'id' => 'MSG-002',
            'citizen_id' => 'VS-8821-X',
            'sender' => 'admin',
            'sender_name' => 'Julian Verdant',
            'text' => 'Hi Elena! We\'ve received your report. I\'m initiating a remote recalibration for Bin #402 now. Can you check the lid status in 2 minutes?',
            'status' => 'read',
            'created_at' => Carbon::now()->subMinutes(55),
        ]);

        ChatMessage::create([
            'id' => 'MSG-003',
            'citizen_id' => 'VS-8821-X',
            'sender' => 'citizen',
            'sender_name' => 'Elena Rodriguez',
            'text' => 'It\'s working now! Thank you for the quick response. Very helpful.',
            'status' => 'read',
            'created_at' => Carbon::now()->subMinutes(50),
        ]);

        ChatMessage::create([
            'id' => 'MSG-004',
            'citizen_id' => 'VS-1209-A',
            'sender' => 'citizen',
            'sender_name' => 'Marcus Chen',
            'text' => 'Ada keterlambatan pengosongan sampah di Plaza Indonesia hari ini? Biasanya truk datang jam 8 pagi.',
            'status' => 'unread',
            'created_at' => Carbon::now()->subMinutes(30),
        ]);

        ChatMessage::create([
            'id' => 'MSG-005',
            'citizen_id' => 'VS-1209-A',
            'sender' => 'admin',
            'sender_name' => 'Julian Verdant',
            'text' => 'Selamat pagi Pak Marcus, betul sekali sempat ada kendala di jalur utama Sudirman. Namun truk TRK-204 saat ini sudah mengarah ke lokasi bapak.',
            'status' => 'read',
            'created_at' => Carbon::now()->subMinutes(25),
        ]);

        // =====================================================================
        // COMPLAINT TICKETS (from WebMonitorIOT)
        // =====================================================================
        ComplaintTicket::create([
            'id' => 'TKT-88421',
            'title' => 'Damaged Sensor Housing',
            'citizen_name' => 'Julian Waters',
            'message' => 'The sensor at Kuningan bin seems to have been hit by a vehicle. The plastic casing is cracked.',
            'status' => 'pending',
            'created_at' => Carbon::now()->subHours(12),
        ]);

        ComplaintTicket::create([
            'id' => 'TKT-88419',
            'title' => 'Persistent Full Reading',
            'citizen_name' => 'Sarah Toussaint',
            'message' => 'Bin is empty but the app still says it\'s 100% full. Probably a sensor calibration issue.',
            'status' => 'pending',
            'created_at' => Carbon::now()->subHours(15),
        ]);

        // =====================================================================
        // EARLY WARNINGS (from WebMonitorIOT)
        // =====================================================================
        EarlyWarning::create([
            'id' => 'WRN-101',
            'type' => 'hardware',
            'sensor_id' => 'BIN-118',
            'location' => 'Central Park Entrance Cluster',
            'title' => 'Hardware Failure Detected (BIN-118)',
            'description' => 'Signal loss confirmed at Park Avenue Cluster. Immediate intervention required.',
            'timestamp' => '10:24 AM',
            'severity' => 'critical',
            'acknowledged' => false,
        ]);

        EarlyWarning::create([
            'id' => 'WRN-102',
            'type' => 'overflow',
            'sensor_id' => 'BIN-402',
            'location' => 'Jl. Sudirman No. 12 (SCBD)',
            'title' => 'Bin Overflowing Instantly (BIN-402)',
            'description' => 'Fill level has reached 102%. Overflow alert triggered.',
            'timestamp' => '10:05 AM',
            'severity' => 'critical',
            'acknowledged' => false,
        ]);

        EarlyWarning::create([
            'id' => 'WRN-103',
            'type' => 'temperature',
            'sensor_id' => 'BIN-118',
            'location' => 'Central Park Entrance',
            'title' => 'Anomalous Temp Spikes (BIN-118)',
            'description' => 'Sensor detected internal bin temperature of 48°C (Critical limit 45°C).',
            'timestamp' => '09:47 AM',
            'severity' => 'warning',
            'acknowledged' => false,
        ]);
    }
}
