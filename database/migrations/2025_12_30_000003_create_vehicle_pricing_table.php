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
        Schema::create('vehicle_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicle_listings')->onDelete('cascade');
            $table->decimal('base_fee', 10, 2)->default(0); // Base rental fee
            $table->decimal('hourly_rate', 10, 2)->default(0); // Per hour rate
            $table->decimal('per_km_rate', 10, 2)->default(0); // Per kilometer/mile rate
            $table->decimal('per_mile_rate', 10, 2)->default(0); // Alternative per mile rate
            $table->integer('minimum_hours')->default(1); // Minimum rental hours
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_pricing');
    }
};
