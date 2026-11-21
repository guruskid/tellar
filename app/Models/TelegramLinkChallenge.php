<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramLinkChallenge extends Model
{
    protected $fillable = ['user_id', 'chat_id', 'code_hash', 'attempts', 'expires_at'];
    protected $casts = ['expires_at' => 'datetime'];
}
