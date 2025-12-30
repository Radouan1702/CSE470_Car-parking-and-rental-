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
        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('User who raised the dispute');
            $table->unsignedBigInteger('provider_id')->nullable()->comment('Provider involved in dispute');
            $table->unsignedBigInteger('parking_request_id')->nullable()->comment('Related parking request');
            $table->string('title')->comment('Dispute title');
            $table->text('description')->comment('Dispute description');
            $table->enum('category', ['payment', 'damage', 'service_quality', 'booking', 'cancellation', 'other'])->default('other');
            $table->enum('status', ['open', 'under_review', 'resolved', 'closed'])->default('open')->index();
            $table->decimal('amount_claimed', 10, 2)->nullable()->comment('Amount claimed by user');
            $table->text('admin_notes')->nullable()->comment('Admin resolution notes');
            $table->unsignedBigInteger('resolved_by_admin_id')->nullable()->comment('Admin who resolved dispute');
            $table->enum('resolution_type', ['refund', 'compensation', 'no_action', 'pending'])->default('pending')->nullable();
            $table->decimal('resolution_amount', 10, 2)->nullable()->comment('Amount decided by admin');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('provider_id')->references('id')->on('providers')->onDelete('cascade');
            $table->foreign('resolved_by_admin_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disputes');
    }
};
