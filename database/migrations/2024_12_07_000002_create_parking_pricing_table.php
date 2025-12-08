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
        Schema::create('parking_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_id')->constrained('parking_listings')->onDelete('cascade');
            $table->enum('car_type', ['small', 'medium', 'large']);
            $table->decimal('hourly_rate', 8, 2);
            $table->timestamps();
            
            // Ensure one price per car type per parking
            $table->unique(['parking_id', 'car_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_pricing');
    }
};
