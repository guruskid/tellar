<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'current_balance',
        'previous_balance',
        'first_deposit',
        'last_deposit',
        'last_withdrawal',
        'total_deposits',
        'total_withdrawals',
        'total_earnings',
        'total_balance',
    ];
}
