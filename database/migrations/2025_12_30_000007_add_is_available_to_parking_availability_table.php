<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parking_availability', function (Blueprint $table) {
            if (!Schema::hasColumn('parking_availability', 'is_available')) {
                $table->boolean('is_available')->default(true)->after('end_time')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('parking_availability', function (Blueprint $table) {
            if (Schema::hasColumn('parking_availability', 'is_available')) {
                $table->dropColumn('is_available');
            }
        });
    }
};



