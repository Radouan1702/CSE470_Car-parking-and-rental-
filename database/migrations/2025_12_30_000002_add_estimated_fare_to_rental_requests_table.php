<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('rental_requests', 'estimated_fare')) {
                $table->decimal('estimated_fare', 12, 2)->nullable()->after('estimated_distance');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rental_requests', function (Blueprint $table) {
            if (Schema::hasColumn('rental_requests', 'estimated_fare')) {
                $table->dropColumn('estimated_fare');
            }
        });
    }
};



