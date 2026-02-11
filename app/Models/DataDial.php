<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataDial extends Model
{
    protected $fillable = [
        'user_id',
        'call_number',
        'data_number',
        'network',
        'data_plan',
        'dataservice',
        'dataproductcode',
    ];
}
