<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Add booking history tracking columns if they don't exist
            if (!Schema::hasColumn('bookings', 'user_rating_id')) {
                $table->foreignId('user_rating_id')->nullable()->constrained('ratings')->nullOnDelete();
            }
            if (!Schema::hasColumn('bookings', 'provider_rating_id')) {
                $table->foreignId('provider_rating_id')->nullable()->constrained('ratings')->nullOnDelete();
            }
            if (!Schema::hasColumn('bookings', 'is_completed')) {
                $table->boolean('is_completed')->default(false);
            }
            if (!Schema::hasColumn('bookings', 'completed_at')) {
                $table->timestamp('completed_at')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'is_cancelled')) {
                $table->boolean('is_cancelled')->default(false);
            }
            if (!Schema::hasColumn('bookings', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Drop columns if they exist
            if (Schema::hasColumn('bookings', 'user_rating_id')) {
                $table->dropForeign(['user_rating_id']);
                $table->dropColumn('user_rating_id');
            }
            if (Schema::hasColumn('bookings', 'provider_rating_id')) {
                $table->dropForeign(['provider_rating_id']);
                $table->dropColumn('provider_rating_id');
            }
            if (Schema::hasColumn('bookings', 'is_completed')) {
                $table->dropColumn('is_completed');
            }
            if (Schema::hasColumn('bookings', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
            if (Schema::hasColumn('bookings', 'is_cancelled')) {
                $table->dropColumn('is_cancelled');
            }
            if (Schema::hasColumn('bookings', 'cancelled_at')) {
                $table->dropColumn('cancelled_at');
            }
            if (Schema::hasColumn('bookings', 'cancellation_reason')) {
                $table->dropColumn('cancellation_reason');
            }
        });
    }
};
