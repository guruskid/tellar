<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentReceipt extends Model
{
    protected $fillable = [
        'provider', 'external_reference', 'reference_hash', 'user_id', 'order_id',
        'amount', 'transaction_id', 'status', 'credited_at',
    ];

    protected $casts = ['amount' => 'decimal:2', 'credited_at' => 'datetime'];
}
