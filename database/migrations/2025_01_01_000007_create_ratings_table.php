<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            
            // The rating itself
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reviewee_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('booking_id')->nullable();
            
            // Rating details
            $table->enum('type', ['provider', 'user']); // Is this rating for the provider or user?
            $table->integer('cleanliness')->nullable(); // 1-5 for parking spaces
            $table->integer('condition')->nullable(); // 1-5
            $table->integer('location')->nullable(); // 1-5
            $table->integer('communication')->nullable(); // 1-5 for behavior
            $table->integer('punctuality')->nullable(); // 1-5
            $table->decimal('overall_rating', 3, 2);
            
            // Review text and attachments
            $table->text('review_text')->nullable();
            $table->json('photos')->nullable(); // Array of photo URLs
            
            // Tags/keywords
            $table->json('positive_tags')->nullable(); // ["clean", "spacious", "responsive"]
            $table->json('negative_tags')->nullable(); // ["late", "dirty", "unresponsive"]
            
            // Status
            $table->boolean('is_verified_purchase')->default(true);
            $table->boolean('is_helpful')->default(false);
            $table->integer('helpful_count')->default(0);
            $table->boolean('is_flagged')->default(false);
            $table->text('flagged_reason')->nullable();
            
            $table->timestamps();
            
            $table->index('reviewer_id');
            $table->index('reviewee_id');
            $table->index('booking_id');
            $table->index('overall_rating');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
