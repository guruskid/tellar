<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashbackRule extends Model
{
    protected $fillable = ['name', 'min_transactions', 'rate', 'active', 'created_by'];

    protected $casts = [
        'rate' => 'decimal:4',
        'active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
