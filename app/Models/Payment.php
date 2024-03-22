<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'email',
        'status',
        'amount',
        'type',
        'reference',
        'customer',
        'paid_at',
    ];

    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }
}
