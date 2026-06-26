<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizens', function (Blueprint $table) {
            $table->string('id')->primary(); // One House, One Account (e.g. VS-8821-X)
            $table->string('name');
            $table->string('address');
            $table->string('contact');
            $table->enum('status', ['Active', 'Flagged'])->default('Active');
            $table->json('weekly_footprint')->nullable();
            $table->json('monthly_footprint')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizens');
    }
};
