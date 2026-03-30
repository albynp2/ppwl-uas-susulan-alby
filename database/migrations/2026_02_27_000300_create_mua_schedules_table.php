<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mua_schedules', function (Blueprint $table) {
            $table->id();
            $table->date('schedule_date');
            $table->time('schedule_time');
            $table->string('mua_name');
            $table->string('location');
            $table->string('booking_code')->nullable();
            $table->enum('status', ['scheduled', 'pending', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mua_schedules');
    }
};
