<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cryptowallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'BTC',
        'BTC_derivationKey',
        'ETH',
        'ETH_derivationKey',
        'USDT',
        'USDT_derivationKey',
        'BNB',
        'BNB_derivationKey',
    ];
}
