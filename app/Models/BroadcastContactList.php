<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BroadcastContactList extends Model
{
    protected $fillable = ['name', 'channel', 'file_path', 'total_recipients', 'created_by'];

    protected $casts = ['total_recipients' => 'integer'];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
