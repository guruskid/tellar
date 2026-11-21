<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiUsageLog extends Model
{
    protected $fillable = ['token_id', 'endpoint', 'method', 'status_code'];

    public $timestamps = true;
}
