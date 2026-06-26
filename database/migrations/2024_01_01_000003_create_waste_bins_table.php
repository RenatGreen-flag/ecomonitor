<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('waste_bins', function (Blueprint $table) {
            $table->id();
            $table->string('bin_code')->unique();
            $table->foreignId('zone_id')->constrained()->cascadeOnDelete();
            $table->string('address');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->integer('capacity_liters')->default(1000);
            $table->decimal('current_fill_level', 5, 2)->default(0);
            $table->enum('sensor_status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->timestamp('last_emptied_at')->nullable();
            $table->timestamp('last_sensor_read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_bins');
    }
};
