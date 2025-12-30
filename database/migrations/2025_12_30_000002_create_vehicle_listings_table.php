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
        Schema::create('vehicle_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('vehicle_type', ['truck', 'hiace', 'covered_van', 'ambulance', 'car', 'suv', 'other'])->default('car');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->integer('year')->nullable();
            $table->string('color')->nullable();
            $table->string('license_plate')->nullable();
            $table->integer('capacity')->nullable(); // Number of passengers
            $table->text('features')->nullable(); // JSON or comma-separated features
            $table->string('pickup_location');
            $table->decimal('pickup_latitude', 10, 8)->nullable();
            $table->decimal('pickup_longitude', 11, 8)->nullable();
            $table->json('photos')->nullable();
            $table->enum('status', ['active', 'inactive', 'rented'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_listings');
    }
};
