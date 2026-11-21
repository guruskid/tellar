<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Esim extends Model
{
    protected $fillable = [
        'user_id', 'esim_plan_id', 'provider', 'order_id', 'transaction_id',
        'iccid', 'msisdn', 'activation_code', 'qr_code_url', 'status',
        'price', 'activated_at', 'expires_at', 'metadata',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(EsimPlan::class, 'esim_plan_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
