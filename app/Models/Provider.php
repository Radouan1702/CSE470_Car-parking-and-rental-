<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'provider_type',
        'verification_status',
        'verification_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the provider.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the parking listings for the provider.
     */
    public function parkingListings(): HasMany
    {
        return $this->hasMany(ParkingListing::class);
    }

    /**
     * Get the vehicle listings for the provider.
     */
    public function vehicleListings(): HasMany
    {
        return $this->hasMany(VehicleListing::class);
    }

    /**
     * Get the payout requests for the provider.
     */
    public function payoutRequests(): HasMany
    {
        return $this->hasMany(PayoutRequest::class);
    }

    /**
     * Get the payment transactions for the provider.
     */
    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    /**
     * Check if the provider is verified.
     */
    public function isApproved(): bool
    {
        return $this->verification_status === 'approved';
    }

    /**
     * Check if the provider is pending.
     */
    public function isPending(): bool
    {
        return $this->verification_status === 'pending';
    }

    /**
     * Check if the provider is rejected.
     */
    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }

    /**
     * Approve the provider.
     */
    public function approve(?string $notes = null): void
    {
        $this->update([
            'verification_status' => 'approved',
            'verification_notes' => $notes,
        ]);
    }

    /**
     * Reject the provider.
     */
    public function reject(string $notes): void
    {
        $this->update([
            'verification_status' => 'rejected',
            'verification_notes' => $notes,
        ]);
    }

    /**
     * Get total earnings from all paid transactions.
     */
    public function getTotalEarnings(): float
    {
        return $this->paymentTransactions()
            ->where('status', 'captured')
            ->sum('amount');
    }

    /**
     * Get total amount already paid out.
     */
    public function getTotalPaidOut(): float
    {
        return $this->payoutRequests()
            ->where('status', 'approved')
            ->sum('amount');
    }

    /**
     * Get available balance (earnings minus payouts).
     */
    public function getAvailableBalance(): float
    {
        return $this->getTotalEarnings() - $this->getTotalPaidOut();
    }

    /**
     * Get pending earnings from accepted/active bookings not yet completed.
     */
    public function getPendingEarnings(): float
    {
        return ParkingRequest::whereHas('parking', function ($query) {
            $query->where('provider_id', $this->id);
        })
        ->whereIn('status', ['accepted', 'active'])
        ->where('payment_status', '!=', 'paid')
        ->sum('total_fare') ?? 0;
    }

    /**
     * Get total projected earnings (actual + pending).
     */
    public function getProjectedEarnings(): float
    {
        return $this->getTotalEarnings() + $this->getPendingEarnings();
    }
}
