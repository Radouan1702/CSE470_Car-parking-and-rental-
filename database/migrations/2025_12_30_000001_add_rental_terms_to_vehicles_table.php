<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicles', 'base_fee')) {
                $table->decimal('base_fee', 10, 2)->default(0)->after('pickup_location');
            }
            if (!Schema::hasColumn('vehicles', 'per_km_rate')) {
                $table->decimal('per_km_rate', 10, 2)->default(0)->after('hourly_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            if (Schema::hasColumn('vehicles', 'base_fee')) {
                $table->dropColumn('base_fee');
            }
            if (Schema::hasColumn('vehicles', 'per_km_rate')) {
                $table->dropColumn('per_km_rate');
            }
        });
    }
};



