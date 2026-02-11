<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramApi extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_username',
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
