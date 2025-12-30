<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->unique();
            
            // Parties involved
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('provider_id')->constrained('providers')->cascadeOnDelete();
            $table->unsignedBigInteger('booking_id')->nullable();
            
            // Payment details
            $table->enum('type', ['booking', 'refund', 'adjustment', 'cancellation']);
            $table->decimal('amount', 12, 2);
            $table->decimal('platform_fee', 12, 2)->default(0);
            $table->decimal('provider_amount', 12, 2);
            $table->decimal('tax', 12, 2)->default(0);
            $table->string('currency')->default('USD');
            
            // Payment method
            $table->foreignId('payment_method_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payment_gateway')->nullable(); // Stripe, PayPal, etc
            $table->string('gateway_transaction_id')->nullable();
            
            // Status tracking
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'refunded', 'cancelled'])->default('pending');
            $table->text('failure_reason')->nullable();
            
            // Additional info
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('provider_id');
            $table->index('booking_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
