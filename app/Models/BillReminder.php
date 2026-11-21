<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillReminder extends Model
{
    protected $fillable = [
        'user_id', 'service', 'label', 'recipient', 'provider', 'frequency', 'delivery_channel',
        'autopay_enabled', 'autopay_amount', 'autopay_last_attempt_at', 'autopay_last_error',
        'remind_at', 'sent_at', 'active',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'sent_at' => 'datetime',
        'active' => 'boolean',
        'autopay_enabled' => 'boolean',
        'autopay_amount' => 'decimal:2',
        'autopay_last_attempt_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
