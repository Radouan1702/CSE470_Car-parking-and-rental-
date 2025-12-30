<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'app_notifications';

    protected $fillable = [
        'notification_id', 'user_id', 'type', 'title', 'message',
        'priority', 'related_model', 'related_id',
        'icon', 'color', 'action_url', 'action_label',
        'send_email', 'send_push', 'send_sms',
        'is_read', 'read_at', 'is_sent', 'sent_at',
        'is_failed', 'failure_reason', 'data', 'expire_at'
    ];

    protected $casts = [
        'send_email' => 'boolean',
        'send_push' => 'boolean',
        'send_sms' => 'boolean',
        'is_read' => 'boolean',
        'is_sent' => 'boolean',
        'is_failed' => 'boolean',
        'data' => 'array',
        'read_at' => 'datetime',
        'sent_at' => 'datetime',
        'expire_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Methods
    public function markAsRead(): void
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        }
    }

    public function markAsUnread(): void
    {
        $this->update([
            'is_read' => false,
            'read_at' => null
        ]);
    }

    public function markAsSent(): void
    {
        $this->update([
            'is_sent' => true,
            'sent_at' => now()
        ]);
    }

    public function markAsFailed(string $reason): void
    {
        $this->update([
            'is_failed' => true,
            'failure_reason' => $reason
        ]);
    }

    public function getPriorityBadgeClass(): string
    {
        return match($this->priority) {
            'low' => 'secondary',
            'normal' => 'info',
            'high' => 'warning',
            'urgent' => 'danger',
            default => 'secondary'
        };
    }

    public static function createNotification(
        int $userId,
        string $type,
        string $title,
        string $message,
        array $options = []
    ): self {
        return self::create([
            'user_id' => $userId,
            'notification_id' => 'NOTIF-' . uniqid(),
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'priority' => $options['priority'] ?? 'normal',
            'icon' => $options['icon'] ?? 'fas fa-bell',
            'color' => $options['color'] ?? 'info',
            'action_url' => $options['action_url'] ?? null,
            'action_label' => $options['action_label'] ?? 'View',
            'send_email' => $options['send_email'] ?? true,
            'send_push' => $options['send_push'] ?? true,
            'send_sms' => $options['send_sms'] ?? false,
            'data' => $options['data'] ?? null,
            'expire_at' => $options['expire_at'] ?? now()->addMonth(),
        ]);
    }

    public static function notifyBookingAccepted(Booking $booking): void
    {
        self::createNotification(
            $booking->user_id,
            'booking_accepted',
            'Booking Accepted!',
            "Your booking for {$booking->parking->title} has been accepted.",
            [
                'icon' => 'fas fa-check-circle',
                'color' => 'success',
                'action_url' => route('bookings.show', $booking),
                'action_label' => 'View Booking'
            ]
        );
    }

    public static function notifyPaymentCompleted(Transaction $transaction): void
    {
        self::createNotification(
            $transaction->user_id,
            'payment_completed',
            'Payment Successful!',
            "Your payment of \${$transaction->amount} has been processed successfully.",
            [
                'icon' => 'fas fa-credit-card',
                'color' => 'success',
                'action_url' => route('transactions.show', $transaction),
                'action_label' => 'View Receipt'
            ]
        );
    }

    public static function notifyPayoutApproved(Payout $payout): void
    {
        self::createNotification(
            $payout->user_id,
            'payout_approved',
            'Payout Approved!',
            "Your payout request of \${$payout->amount} has been approved and will be processed soon.",
            [
                'icon' => 'fas fa-money-check-alt',
                'color' => 'success',
                'action_url' => route('earnings.payouts.show', $payout),
                'action_label' => 'View Payout'
            ]
        );
    }

    public static function notifyRatingReceived(Rating $rating): void
    {
        $raterName = $rating->reviewer->name ?? 'Someone';
        self::createNotification(
            $rating->reviewee_id,
            'rating_received',
            'New Rating Received',
            "{$raterName} left you a {$rating->overall_rating} star rating.",
            [
                'icon' => 'fas fa-star',
                'color' => 'info',
                'action_url' => route('ratings.show', $rating),
                'action_label' => 'View Rating'
            ]
        );
    }
}
