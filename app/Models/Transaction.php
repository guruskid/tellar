<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'email',
        'status',
        'amount',
        'channel',
        'type',
        'reference',
        'tracking',
        'customer',
        'paid_at',
        'failed_count',
    ];
}
