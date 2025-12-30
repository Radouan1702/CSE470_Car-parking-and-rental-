<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parking_listings', function (Blueprint $table) {
            if (!Schema::hasColumn('parking_listings', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('full_address');
            }
            if (!Schema::hasColumn('parking_listings', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('parking_listings', function (Blueprint $table) {
            if (Schema::hasColumn('parking_listings', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('parking_listings', 'longitude')) {
                $table->dropColumn('longitude');
            }
        });
    }
};



