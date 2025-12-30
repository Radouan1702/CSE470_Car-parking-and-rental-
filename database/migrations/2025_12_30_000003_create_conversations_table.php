<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // Link to a booking or rental request (optional but useful for context)
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->foreignId('rental_request_id')->nullable()->constrained('rental_requests')->nullOnDelete();

            // Two-party chat (user <-> provider)
            $table->foreignId('user_one_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('user_two_id')->constrained('users')->cascadeOnDelete();

            $table->timestamps();

            $table->index(['user_one_id', 'user_two_id']);
            $table->unique('booking_id');
            $table->unique('rental_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};



