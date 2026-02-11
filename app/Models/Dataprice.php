<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dataprice extends Model
{
    use HasFactory;

    protected $fillable = [
        'network',
        'price',
        'originalPrice',
        'agentPrice',
        'productCode',
        'datasize',
        'service_id',
        'requestType',
        'validity'
    ];
}
