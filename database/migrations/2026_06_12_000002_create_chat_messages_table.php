<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->string('id')->primary(); // MSG-XXXX
            $table->string('citizen_id');
            $table->foreign('citizen_id')->references('id')->on('citizens')->onDelete('cascade');
            $table->enum('sender', ['admin', 'citizen']);
            $table->string('sender_name');
            $table->text('text');
            $table->enum('status', ['unread', 'read'])->default('unread');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
