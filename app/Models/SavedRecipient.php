<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedRecipient extends Model
{
    protected $fillable = [
        'user_id',
        'label',
        'service',
        'recipient',
        'provider',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
