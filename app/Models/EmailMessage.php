<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailMessage extends Model
{
    protected $fillable = [
        'direction', 'folder', 'remote_id', 'message_id', 'user_id', 'sent_by',
        'sender', 'recipient', 'subject', 'body', 'body_html', 'received_at',
    ];

    protected $casts = [
        'body' => 'encrypted',
        'body_html' => 'encrypted',
        'received_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
