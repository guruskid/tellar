<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EsimPlan extends Model
{
    protected $fillable = [
        'provider', 'code', 'name', 'country', 'region',
        'data_mb', 'voice_minutes', 'sms_count', 'validity_days',
        'price', 'active', 'metadata',
    ];

    protected $casts = [
        'data_mb' => 'integer',
        'voice_minutes' => 'integer',
        'sms_count' => 'integer',
        'validity_days' => 'integer',
        'price' => 'decimal:2',
        'active' => 'boolean',
        'metadata' => 'array',
    ];

    public function esims(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Esim::class);
    }
}
