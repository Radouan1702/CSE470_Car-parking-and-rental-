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
        Schema::table('parking_requests', function (Blueprint $table) {
            $table->foreignId('payment_method_id')->nullable()->after('total_fare')->constrained('payment_methods')->nullOnDelete();
            $table->string('payment_status')->default('pending')->after('payment_method_id');
            $table->timestamp('completed_at')->nullable()->after('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parking_requests', function (Blueprint $table) {
            $table->dropForeign(['payment_method_id']);
            $table->dropColumn(['payment_method_id', 'payment_status', 'completed_at']);
        });
    }
};
