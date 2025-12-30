<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Seed the 3 core roles immediately so FK defaults (e.g. users.role_id = 3) are always valid,
        // including in tests where seeders may not run.
        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'admin', 'description' => 'System administrator', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'provider', 'description' => 'Provider (parking/vehicle owner)', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'user', 'description' => 'Regular user', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
