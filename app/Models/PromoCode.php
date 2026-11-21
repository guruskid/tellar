<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'description',
        'kind',
        'service',
        'type',
        'value',
        'min_amount',
        'max_discount',
        'first_purchase_only',
        'max_uses',
        'per_user_limit',
        'used_count',
        'expires_at',
        'starts_at',
        'active',
        'created_by',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_amount' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'first_purchase_only' => 'boolean',
        'expires_at' => 'datetime',
        'starts_at' => 'datetime',
        'active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(PromoRedemption::class);
    }

    public function isValid(): bool
    {
        if (! $this->active) {
            return false;
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function isCheckout(): bool
    {
        return $this->kind === 'checkout';
    }

    public function appliesTo(string $service): bool
    {
        return $this->service === 'all' || $this->service === $service;
    }

    public function discountFor(float $amount): float
    {
        $discount = $this->type === 'percent'
            ? $amount * ((float) $this->value / 100)
            : (float) $this->value;

        if ($this->max_discount !== null) {
            $discount = min($discount, (float) $this->max_discount);
        }

        return round(max(0, min($discount, $amount)), 2);
    }
}
