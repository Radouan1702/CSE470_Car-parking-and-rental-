<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up() 
    {
        Schema::create('rental_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained();
            $table->foreignId('user_id')->constrained('users');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('estimated_distance');
            $table->string('status')->default('pending');
            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('rental_requests');
    }
};
