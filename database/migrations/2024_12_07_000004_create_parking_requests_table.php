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
        Schema::create('parking_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_id')->constrained('parking_listings')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('car_type', ['small', 'medium', 'large']);
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->decimal('total_fare', 10, 2);
            $table->timestamps();
            
            // Indexes for queries
            $table->index(['parking_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_requests');
    }
};
