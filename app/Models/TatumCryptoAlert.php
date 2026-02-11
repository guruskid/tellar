<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TatumCryptoAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'BTC_notification_id',
        'ETH_notification_id',
        'USDT_notification_id',
        'BNB_notification_id',
    ];
}
