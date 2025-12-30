<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Payment method type
            $table->enum('type', ['credit_card', 'debit_card', 'mobile_banking', 'wallet', 'bank_transfer']);
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true);
            
            // Card Details (encrypted in real implementation)
            $table->string('card_holder_name')->nullable();
            $table->string('card_last_four')->nullable();
            $table->string('card_brand')->nullable(); // Visa, Mastercard, etc
            $table->integer('expiry_month')->nullable();
            $table->integer('expiry_year')->nullable();
            
            // Bank Details
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_holder_name')->nullable();
            
            // Mobile Banking
            $table->string('phone_number')->nullable();
            $table->string('provider')->nullable(); // e.g., bKash, Nagad, Rocket
            
            // Wallet
            $table->decimal('wallet_balance', 12, 2)->default(0);
            
            // Metadata
            $table->string('payment_token')->nullable(); // For gateway integration
            $table->string('gateway')->nullable(); // Stripe, PayPal, etc
            $table->json('metadata')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('is_primary');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
