<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThirdWallet extends Model
{
    protected $fillable = [
        'airtime',
        'airtime_date',
        'data',
        'data_date',
        'electricity',
        'electricity_date',
    ];
}
