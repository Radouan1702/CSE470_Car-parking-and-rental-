<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'provider',
        'account_name',
        'account_number',
        'card_last_four',
        'expiry_month',
        'expiry_year',
        'mobile_number',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Get the user that owns the payment method.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    /**
     * Get masked account number for display.
     */
    public function getMaskedAccountAttribute(): string
    {
        if ($this->type === 'mobile_banking') {
            return $this->mobile_number ? '****' . substr($this->mobile_number, -4) : 'N/A';
        }
        
        return $this->card_last_four ? '**** **** **** ' . $this->card_last_four : '****' . substr($this->account_number, -4);
    }

    /**
     * Get payment method icon class.
     */
    public function getIconClass(): string
    {
        return match($this->type) {
            'credit_card' => 'fas fa-credit-card',
            'debit_card' => 'fas fa-credit-card',
            'mobile_banking' => 'fas fa-mobile-alt',
            'paypal' => 'fab fa-paypal',
            default => 'fas fa-wallet',
        };
    }

    /**
     * Get payment method display name.
     */
    public function getDisplayName(): string
    {
        $provider = $this->provider ?? ucfirst($this->type);
        
        if ($this->type === 'mobile_banking') {
            return $provider . ' - ' . $this->getMaskedAccountAttribute();
        }
        
        return $provider . ' - ' . $this->getMaskedAccountAttribute();
    }

    /**
     * Set this payment method as default.
     */
    public function setAsDefault(): void
    {
        // Remove default from other payment methods
        self::where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->update(['is_default' => false]);
        
        // Set this as default
        $this->update(['is_default' => true]);
    }
}
