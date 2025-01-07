<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ThirdWallet extends Model
{
    protected $fillable = [
        'mobilenig',
        'mobile_date',
        'vtpass',
        'vtpass_date',
    ];
}
