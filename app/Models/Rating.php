<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'reviewer_id', 'reviewee_id', 'booking_id', 'type',
        'cleanliness', 'condition', 'location',
        'communication', 'punctuality', 'overall_rating',
        'review_text', 'photos', 'positive_tags', 'negative_tags',
        'is_verified_purchase', 'is_helpful', 'helpful_count',
        'is_flagged', 'flagged_reason'
    ];

    protected $casts = [
        'photos' => 'array',
        'positive_tags' => 'array',
        'negative_tags' => 'array',
        'is_verified_purchase' => 'boolean',
        'is_helpful' => 'boolean',
        'is_flagged' => 'boolean',
        'overall_rating' => 'float',
    ];

    // Relationships
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function reviewee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewee_id');
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // Methods
    public function markAsHelpful(): void
    {
        $this->increment('helpful_count');
        $this->update(['is_helpful' => true]);
    }

    public function flag(string $reason): void
    {
        $this->update([
            'is_flagged' => true,
            'flagged_reason' => $reason
        ]);
    }

    public function unflag(): void
    {
        $this->update([
            'is_flagged' => false,
            'flagged_reason' => null
        ]);
    }

    public function getAverageRating(): float
    {
        $ratings = [];
        if ($this->cleanliness) $ratings[] = $this->cleanliness;
        if ($this->condition) $ratings[] = $this->condition;
        if ($this->location) $ratings[] = $this->location;
        if ($this->communication) $ratings[] = $this->communication;
        if ($this->punctuality) $ratings[] = $this->punctuality;

        return count($ratings) > 0 ? array_sum($ratings) / count($ratings) : 0;
    }

    public function getRatingBadgeClass(): string
    {
        if ($this->overall_rating >= 4.5) {
            return 'success';
        } elseif ($this->overall_rating >= 3.5) {
            return 'info';
        } elseif ($this->overall_rating >= 2.5) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    public function getRatingStars(): string
    {
        $stars = '';
        $fullStars = floor($this->overall_rating);
        $hasHalfStar = ($this->overall_rating - $fullStars) >= 0.5;

        for ($i = 0; $i < $fullStars; $i++) {
            $stars .= '★';
        }
        if ($hasHalfStar) {
            $stars .= '½';
        }
        for ($i = $fullStars + ($hasHalfStar ? 1 : 0); $i < 5; $i++) {
            $stars .= '☆';
        }

        return $stars;
    }
}
