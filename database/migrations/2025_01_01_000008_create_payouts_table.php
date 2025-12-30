<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->string('payout_id')->unique();
            
            // Provider details
            $table->foreignId('provider_id')->constrained('providers')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            
            // Payout details
            $table->decimal('amount', 12, 2);
            $table->string('currency')->default('USD');
            $table->enum('status', ['pending', 'approved', 'processing', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->text('status_reason')->nullable();
            
            // Payment method for payout
            $table->string('payout_method')->nullable(); // bank_transfer, wallet, check
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_holder')->nullable();
            $table->string('routing_number')->nullable();
            
            // Period information
            $table->timestamp('period_start')->nullable();
            $table->timestamp('period_end')->nullable();
            
            // Gateway info
            $table->string('gateway')->nullable(); // Stripe, PayPal, etc
            $table->string('gateway_payout_id')->nullable();
            
            // Dates
            // MySQL can error on NOT NULL timestamp without default in strict modes.
            $table->timestamp('requested_at')->nullable()->useCurrent();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            // Additional info
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            
            $table->index('provider_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('requested_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payouts');
    }
};
