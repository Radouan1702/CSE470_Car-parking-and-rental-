<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'address',
        'profile_photo',
        'status',
        'is_verified',
        'verification_notes',
        'is_suspended',
        'suspension_reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the role that owns the user.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the provider associated with the user.
     */
    public function provider(): HasOne
    {
        return $this->hasOne(Provider::class);
    }

    /**
     * Get the parking requests made by the user.
     */
    public function parkingRequests(): HasMany
    {
        return $this->hasMany(ParkingRequest::class);
    }

    /**
     * Get disputes raised by the user.
     */
    public function disputes(): HasMany
    {
        return $this->hasMany(Dispute::class);
    }

    /**
     * Get disputes resolved by this admin.
     */
    public function resolvedDisputes(): HasMany
    {
        return $this->hasMany(Dispute::class, 'resolved_by_admin_id');
    }

    /**
     * Get platform fees created by this admin.
     */
    public function createdPlatformFees(): HasMany
    {
        return $this->hasMany(PlatformFee::class, 'created_by_admin_id');
    }

    /**
     * Get payment methods for this user.
     */
    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class);
    }

    /**
     * Get primary payment method.
     */
    public function primaryPaymentMethod()
    {
        return $this->paymentMethods()->where('is_primary', true)->first();
    }

    /**
     * Get transactions as user (payments made).
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }

    /**
     * Get provider transactions (earnings).
     */
    public function providerTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'provider_id');
    }

    /**
     * Get ratings given by this user.
     */
    public function ratingsGiven(): HasMany
    {
        return $this->hasMany(Rating::class, 'reviewer_id');
    }

    /**
     * Get ratings received by this user.
     */
    public function ratingsReceived(): HasMany
    {
        return $this->hasMany(Rating::class, 'reviewee_id');
    }

    /**
     * Get payouts for this user.
     */
    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class);
    }

    /**
     * Get in-app (UI) notifications for this user.
     *
     * IMPORTANT: Do not name this method `notifications()` because Laravel's `Notifiable`
     * trait uses that for built-in database notifications (used by `$user->notify()`).
     */
    public function appNotifications(): HasMany
    {
        return $this->hasMany(Notification::class)->orderByDesc('created_at');
    }

    /**
     * Get unread in-app notifications.
     */
    public function unreadAppNotifications(): HasMany
    {
        return $this->appNotifications()->where('is_read', false);
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role && $this->role->name === 'admin';
    }

    /**
     * Check if the user is a provider.
     */
    public function isProvider(): bool
    {
        return $this->role && $this->role->name === 'provider';
    }

    /**
     * Check if the user is a regular user.
     */
    public function isUser(): bool
    {
        return $this->role && $this->role->name === 'user';
    }

    /**
     * Check if the user has an approved provider account.
     */
    public function hasApprovedProvider(): bool
    {
        return $this->provider && $this->provider->isApproved();
    }

    /**
     * Check if user is verified.
     */
    public function isVerified(): bool
    {
        return $this->is_verified;
    }

    /**
     * Check if user is suspended.
     */
    public function isSuspended(): bool
    {
        return $this->is_suspended;
    }

    /**
     * Verify the user.
     */
    public function verify(?string $notes = null): void
    {
        $this->update([
            'is_verified' => true,
            'verification_notes' => $notes,
        ]);
    }

    /**
     * Suspend the user.
     */
    public function suspend(string $reason): void
    {
        $this->update([
            'is_suspended' => true,
            'suspension_reason' => $reason,
        ]);
    }

    /**
     * Unsuspend the user.
     */
    public function unsuspend(): void
    {
        $this->update([
            'is_suspended' => false,
            'suspension_reason' => null,
        ]);
    }
}
