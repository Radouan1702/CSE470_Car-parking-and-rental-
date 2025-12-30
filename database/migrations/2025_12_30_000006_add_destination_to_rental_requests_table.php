<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('rental_requests', 'destination_address')) {
                $table->string('destination_address')->nullable()->after('end_time');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rental_requests', function (Blueprint $table) {
            if (Schema::hasColumn('rental_requests', 'destination_address')) {
                $table->dropColumn('destination_address');
            }
        });
    }
};



