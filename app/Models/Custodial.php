<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Custodial extends Model
{
    use HasFactory;

    protected $fillable = [
        'btc_xpub',
        'btc_mnemonic',
        'eth_xpub',
        'eth_mnemonic',
        'usdt_xpub',
        'usdt_mnemonic',
        'bnb_address',
        'bnb_privateKey',
    ];
}
