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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email', 150)->index();
            $table->text('message')->nullable();
            $table->date('date')->index();
            $table->string('time_slot', 50)->index();
            $table->timestamps();

            $table->unique(['date', 'time_slot', 'email'], 'booking_same_user_same_slot_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
