<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BroadcastCampaign extends Model
{
    protected $fillable = [
        'name', 'channel', 'template_id', 'subject', 'body', 'audience', 'contacts_source', 'contacts_file', 'contact_list_id', 'status',
        'total_recipients', 'sent_count', 'failed_count', 'skipped_count',
        'batch_size', 'delay_min_ms', 'delay_max_ms', 'daily_limit',
        'scheduled_at', 'started_at', 'completed_at', 'last_error', 'created_by',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'total_recipients' => 'integer',
        'sent_count' => 'integer',
        'failed_count' => 'integer',
        'skipped_count' => 'integer',
        'batch_size' => 'integer',
        'delay_min_ms' => 'integer',
        'delay_max_ms' => 'integer',
        'daily_limit' => 'integer',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(BroadcastTemplate::class, 'template_id');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(BroadcastRecipient::class, 'campaign_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
