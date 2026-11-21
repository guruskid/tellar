<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationalEvent extends Model
{
    protected $fillable = [
        'user_id', 'severity', 'event_type', 'message', 'context', 'occurred_at', 'resolved_by', 'resolved_at',
    ];

    protected $casts = ['context' => 'array', 'occurred_at' => 'datetime', 'resolved_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
