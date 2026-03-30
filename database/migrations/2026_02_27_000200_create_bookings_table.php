<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->string('client_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->foreignId('package_id')->nullable()->constrained('mua_packages')->nullOnDelete();
            $table->date('event_date');
            $table->text('notes')->nullable();
            $table->enum('status', ['new', 'confirmed', 'follow_up', 'cancelled'])->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
