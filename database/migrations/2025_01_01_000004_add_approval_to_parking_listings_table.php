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
        // Add columns to parking_listings table for approval status
        Schema::table('parking_listings', function (Blueprint $table) {
            if (!Schema::hasColumn('parking_listings', 'approval_status')) {
                $table->enum('approval_status', ['pending', 'approved', 'rejected', 'under_review'])->default('pending')->after('status')->index();
            }
            if (!Schema::hasColumn('parking_listings', 'approval_notes')) {
                $table->text('approval_notes')->nullable()->after('approval_status');
            }
            if (!Schema::hasColumn('parking_listings', 'complaint_count')) {
                $table->integer('complaint_count')->default(0)->after('approval_notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parking_listings', function (Blueprint $table) {
            if (Schema::hasColumn('parking_listings', 'approval_status')) {
                $table->dropColumn('approval_status');
            }
            if (Schema::hasColumn('parking_listings', 'approval_notes')) {
                $table->dropColumn('approval_notes');
            }
            if (Schema::hasColumn('parking_listings', 'complaint_count')) {
                $table->dropColumn('complaint_count');
            }
        });
    }
};
