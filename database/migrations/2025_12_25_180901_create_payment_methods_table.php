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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // credit_card, debit_card, mobile_banking, paypal
            $table->string('provider')->nullable(); // Visa, Mastercard, bKash, Nagad, etc.
            $table->string('account_name');
            $table->string('account_number'); // Last 4 digits or masked number
            $table->string('card_last_four')->nullable(); // For cards
            $table->string('expiry_month')->nullable(); // For cards
            $table->string('expiry_year')->nullable(); // For cards
            $table->string('mobile_number')->nullable(); // For mobile banking
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
