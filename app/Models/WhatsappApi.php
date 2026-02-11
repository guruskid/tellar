<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappApi extends Model
{
    use HasFactory;

    protected $fillable = [
        'whatsappNumber',
        'initial_greeting',
        'type',
        'response',
        'responseChoice',
        'choice',
        'amount',
        'network',
        'thirdnumber',
        'service_id',
        'requestType',
        'productCode'
    ];
}
