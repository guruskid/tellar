<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderHealth extends Model
{
    protected $table = 'provider_health';

    protected $fillable = [
        'provider',
        'service',
        'status',
        'failure_count',
        'last_failure_at',
        'last_success_at',
        'cooldown_until',
        'last_error',
    ];

    protected $casts = [
        'last_failure_at' => 'datetime',
        'last_success_at' => 'datetime',
        'cooldown_until' => 'datetime',
    ];

    public function isOpen(): bool
    {
        return $this->status === 'down'
            && (! $this->cooldown_until || $this->cooldown_until->isFuture());
    }
}
