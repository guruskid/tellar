<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Airtimeprice extends Model
{
    use HasFactory;

    protected $fillable = [
        'network',
        'service_id',
        'service_type',
    ];
}
