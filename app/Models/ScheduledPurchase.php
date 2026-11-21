<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduledPurchase extends Model
{
    protected $fillable = ['user_id', 'type', 'payload', 'frequency', 'next_run_at', 'status', 'last_run_at'];

    protected $casts = [
        'payload' => 'array',
        'next_run_at' => 'datetime',
        'last_run_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
