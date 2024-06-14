<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoVa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customerId',
        'BTC_Currency',
        'BTC_identityId',
        'BTC_xpub',
        'ETH_Currency',
        'ETH_identityId',
        'ETH_xpub',
        'USDT_Currency',
        'USDT_identityId',
        'USDT_xpub',
        'BNB_Currency',
        'BNB_identityId',
        'BNB_xpub',
    ];
}
