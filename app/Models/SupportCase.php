<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportCase extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id',
        'subject',
        'message',
        'status',
        'priority',
        'due_at',
        'first_responded_at',
        'resolved_at',
        'admin_note',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'first_responded_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
