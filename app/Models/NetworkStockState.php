<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NetworkStockState extends Model
{
    protected $fillable = ['network', 'in_stock', 'checked_at'];

    protected $casts = [
        'in_stock' => 'boolean',
        'checked_at' => 'datetime',
    ];
}
