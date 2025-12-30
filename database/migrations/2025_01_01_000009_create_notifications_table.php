<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // NOTE: Laravel's built-in database notifications use a `notifications` table (uuid + notifiable morphs).
        // This project also has an "app notifications" UI/table; to avoid clashing with Laravel's system,
        // we store those records in `app_notifications` instead.
        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('notification_id')->unique();
            
            // User info
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Notification type
            $table->string('type'); // booking_accepted, booking_rejected, payment_completed, payout_approved, rating_received, etc
            $table->string('title');
            $table->text('message');
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            
            // Related entities
            $table->string('related_model')->nullable(); // Booking, Transaction, Rating, etc
            $table->unsignedBigInteger('related_id')->nullable();
            
            // Icon/action info
            $table->string('icon')->nullable(); // Font Awesome icon class
            $table->string('color')->nullable(); // Bootstrap color class
            $table->string('action_url')->nullable(); // Where to navigate on click
            $table->string('action_label')->nullable(); // "View Details", "Pay Now", etc
            
            // Delivery methods
            $table->boolean('send_email')->default(true);
            $table->boolean('send_push')->default(true);
            $table->boolean('send_sms')->default(false);
            
            // Status tracking
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->boolean('is_sent')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->boolean('is_failed')->default(false);
            $table->text('failure_reason')->nullable();
            
            // Additional data
            $table->json('data')->nullable(); // Custom data for notification
            $table->timestamp('expire_at')->nullable(); // When to auto-delete
            
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('type');
            $table->index('is_read');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
    }
};
