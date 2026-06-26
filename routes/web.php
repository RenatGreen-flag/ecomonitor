<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WasteBinController;
use App\Http\Controllers\CitizenController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\SettingsController;

// CommandCenter Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Immersive GIS Map
Route::get('/peta-lokasi', [WasteBinController::class, 'index'])->name('peta-lokasi');
Route::get('/waste-bins/{wasteBin}', [WasteBinController::class, 'show'])->name('waste-bins.show');

// FleetManagement
Route::get('/trucks', [TruckController::class, 'index'])->name('trucks.index');
Route::post('/trucks', [TruckController::class, 'store'])->name('trucks.store');
Route::put('/trucks/{truck}', [TruckController::class, 'update'])->name('trucks.update');
Route::delete('/trucks/{truck}', [TruckController::class, 'destroy'])->name('trucks.destroy');
Route::post('/trucks/delay-warning', [TruckController::class, 'delayWarning'])->name('trucks.delay-warning');
Route::post('/trucks/approve-proof', [TruckController::class, 'approveProofOfService'])->name('trucks.approve-proof');

// Legacy routes mapped to new Fleet Management for compatibility
Route::get('/jadwal', [TruckController::class, 'index'])->name('jadwal');

// SensorEcosystem
Route::get('/sensors', [SensorController::class, 'index'])->name('sensors.index');
Route::post('/sensors/{sensor}/reboot', [SensorController::class, 'reboot'])->name('sensors.reboot');
Route::post('/sensors/resolve-ticket/{ticket}', [SensorController::class, 'resolveTicket'])->name('sensors.resolve-ticket');
Route::post('/sensors/acknowledge-warning/{warning}', [SensorController::class, 'acknowledgeWarning'])->name('sensors.acknowledge-warning');

// Legacy routes mapped to Sensor Ecosystem
Route::get('/statistik', [SensorController::class, 'index'])->name('statistik');

// CitizenRegistry
Route::get('/users', [CitizenController::class, 'index'])->name('citizens.index');
Route::post('/users', [CitizenController::class, 'store'])->name('citizens.store');
Route::put('/users/{user}', [CitizenController::class, 'update'])->name('citizens.update');
Route::delete('/users/{user}', [CitizenController::class, 'destroy'])->name('citizens.destroy');
Route::post('/users/{user}/send-message', [CitizenController::class, 'sendMessage'])->name('citizens.send-message');

// ComplaintsPortal
Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
Route::post('/complaints/{complaint}/resolve', [ComplaintController::class, 'resolve'])->name('complaints.resolve');

// SettingsPanel
Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
Route::post('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
Route::post('/settings/simulate', [SettingsController::class, 'simulate'])->name('settings.simulate');
