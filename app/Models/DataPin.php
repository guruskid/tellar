<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataPin extends Model
{
    protected $fillable = [
        'user_id', 'token_hash', 'code_suffix', 'encrypted_code', 'dataprice_id', 'network', 'datasize',
        'datasize_key', 'product_code', 'service_id', 'price', 'status', 'purchase_order_id',
        'redemption_order_id', 'redeemed_phone', 'redeemed_network', 'redeemed_price',
        'refunded_amount', 'max_redemptions', 'redemption_count', 'expires_at', 'redeemed_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'redeemed_price' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'max_redemptions' => 'integer',
        'redemption_count' => 'integer',
        'expires_at' => 'datetime',
        'redeemed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(DataPinRedemption::class, 'data_pin_id');
    }

    public function remainingRedemptions(): int
    {
        return max(0, (int) $this->max_redemptions - (int) $this->redemption_count);
    }

    public function hasRedeemedPhone(string $phone): bool
    {
        return $this->redemptions()->where('phone', $phone)->exists();
    }

    public function isRedeemable(): bool
    {
        return in_array($this->status, ['unused', 'processing'], true)
            && (! $this->expires_at || $this->expires_at->isFuture());
    }
}
