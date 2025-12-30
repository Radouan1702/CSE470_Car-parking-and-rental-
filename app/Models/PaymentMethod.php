<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'type', 'is_primary', 'is_active',
        'card_holder_name', 'card_last_four', 'card_brand',
        'expiry_month', 'expiry_year',
        'bank_name', 'account_number', 'account_holder_name',
        'phone_number', 'provider',
        'wallet_balance', 'payment_token', 'gateway',
        'metadata', 'notes', 'last_used_at'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
        'metadata' => 'array',
        'last_used_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Methods
    public function markAsUsed(): void
    {
        $this->update(['last_used_at' => now()]);
    }

    public function setAsPrimary(): void
    {
        // Unset other primary methods for this user
        PaymentMethod::where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->update(['is_primary' => false]);

        // Set this as primary
        $this->update(['is_primary' => true]);
    }

    public function deactivate(): void
    {
        $this->update(['is_active' => false]);
    }

    public function activate(): void
    {
        $this->update(['is_active' => true]);
    }

    public function getDisplayName(): string
    {
        return match($this->type) {
            'credit_card', 'debit_card' => "{$this->card_brand} {$this->type} ****{$this->card_last_four}",
            'mobile_banking' => "{$this->provider} - {$this->phone_number}",
            'bank_transfer' => "{$this->bank_name} - {$this->account_number}",
            'wallet' => "Wallet Balance: \${$this->wallet_balance}",
            default => $this->type,
        };
    }

    public function isExpired(): bool
    {
        if (!$this->expiry_month || !$this->expiry_year) {
            return false;
        }

        $expiryDate = \Carbon\Carbon::createFromDate(
            $this->expiry_year,
            $this->expiry_month,
            1
        )->endOfMonth();

        return $expiryDate->isPast();
    }
}
