<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parking_id')->constrained('parking_listings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Optional link back to the original parking request (when bookings are created after provider acceptance)
            $table->foreignId('parking_request_id')->nullable()->constrained('parking_requests')->nullOnDelete();

            // Booking details
            // Use DATETIME for broad MySQL compatibility (TIMESTAMP NOT NULL can fail in strict SQL modes).
            $table->dateTime('check_in_date');
            $table->dateTime('check_out_date');
            $table->decimal('total_fare', 12, 2);

            // Used by earnings report breakdown
            $table->enum('booking_type', ['hourly', 'daily', 'monthly'])->default('hourly');

            $table->timestamps();

            $table->index(['parking_id', 'check_in_date']);
            $table->index(['user_id', 'check_in_date']);
            $table->index('parking_request_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};


