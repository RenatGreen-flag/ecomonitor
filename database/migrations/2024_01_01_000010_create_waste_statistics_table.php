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
        Schema::create('waste_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('zone_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->decimal('total_volume_tons', 10, 2)->default(0);
            $table->decimal('organic_tons', 10, 2)->default(0);
            $table->decimal('inorganic_tons', 10, 2)->default(0);
            $table->decimal('b3_tons', 10, 2)->default(0);
            $table->decimal('recycled_tons', 10, 2)->default(0);
            $table->decimal('landfill_tons', 10, 2)->default(0);
            $table->decimal('operational_cost', 15, 2)->default(0);
            $table->decimal('efficiency_percentage', 5, 2)->default(0);
            $table->decimal('pickup_timeliness_pct', 5, 2)->default(0);
            $table->decimal('fuel_savings_pct', 5, 2)->default(0);
            $table->decimal('citizen_satisfaction', 3, 1)->default(0);
            $table->enum('target_status', ['tercapai', 'mendekati', 'belum_tercapai'])->default('belum_tercapai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_statistics');
    }
};
