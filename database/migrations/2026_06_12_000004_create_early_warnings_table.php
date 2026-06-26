<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('early_warnings', function (Blueprint $table) {
            $table->string('id')->primary(); // WRN-XXX
            $table->enum('type', ['overflow', 'temperature', 'hardware']);
            $table->string('sensor_id'); // e.g. BIN-402
            $table->string('location');
            $table->string('title');
            $table->text('description');
            $table->string('timestamp'); // e.g. "10:24 AM"
            $table->enum('severity', ['critical', 'warning'])->default('warning');
            $table->boolean('acknowledged')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('early_warnings');
    }
};
