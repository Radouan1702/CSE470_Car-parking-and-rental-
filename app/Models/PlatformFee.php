<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'commission_percentage',
        'description',
        'is_active',
        'created_by_admin_id',
        'effective_from',
        'effective_until',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'effective_from' => 'datetime',
        'effective_until' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the admin who created this fee.
     */
    public function createdByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_admin_id');
    }

    /**
     * Get the current active fee.
     */
    public static function getActiveFee(): ?self
    {
        return self::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('effective_from')
                    ->orWhere('effective_from', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('effective_until')
                    ->orWhere('effective_until', '>=', now());
            })
            ->latest()
            ->first();
    }

    /**
     * Get active commission percentage.
     */
    public static function getActiveCommissionPercentage(): float
    {
        $fee = self::getActiveFee();
        return $fee ? $fee->commission_percentage : 10; // Default 10%
    }

    /**
     * Deactivate previous fees.
     */
    public function activateAsNew(): void
    {
        PlatformFee::where('is_active', true)->update(['is_active' => false]);
        $this->update(['is_active' => true, 'effective_from' => now()]);
    }
}
