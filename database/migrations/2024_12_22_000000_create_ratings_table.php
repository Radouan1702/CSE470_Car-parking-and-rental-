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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id');
            $table->string('booking_type'); // 'parking' or 'rental'
            $table->foreignId('rater_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('ratee_id')->constrained('users')->onDelete('cascade');
            $table->integer('rating')->unsigned()->min(1)->max(5); // 1-5 stars
            $table->text('review')->nullable();
            
            // Parking specific ratings
            $table->boolean('on_time')->nullable()->comment('Was provider available on time?');
            $table->boolean('cleanliness')->nullable()->comment('Was parking space clean?');
            $table->boolean('condition')->nullable()->comment('Was parking space in good condition?');
            $table->boolean('communication')->nullable()->comment('Was communication clear?');
            
            // Rental specific ratings
            $table->boolean('vehicle_condition')->nullable()->comment('Was vehicle in good condition?');
            $table->boolean('punctuality')->nullable()->comment('Was pickup/drop-off on time?');
            $table->boolean('customer_behavior')->nullable()->comment('Provider rating: Was customer respectful?');
            $table->boolean('left_clean')->nullable()->comment('Did customer return vehicle clean?');
            
            $table->timestamps();
            
            // Indexes
            $table->index('rater_id');
            $table->index('ratee_id');
            $table->unique(['booking_id', 'rater_id', 'booking_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
