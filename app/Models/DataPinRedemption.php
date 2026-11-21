<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataPinRedemption extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'data_pin_id', 'phone', 'network', 'price', 'order_id', 'created_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function dataPin(): BelongsTo
    {
        return $this->belongsTo(DataPin::class);
    }
}
