<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'owner_id',
        'shared_wallet_enabled',
        'wallet_balance',
        'require_approval',
        'approval_threshold',
    ];

    protected $casts = [
        'shared_wallet_enabled' => 'boolean',
        'wallet_balance' => 'decimal:2',
        'require_approval' => 'boolean',
        'approval_threshold' => 'decimal:2',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(TeamMember::class);
    }

    public function walletEntries(): HasMany
    {
        return $this->hasMany(TeamWalletEntry::class)->latest();
    }

    public function walletRequests(): HasMany
    {
        return $this->hasMany(TeamWalletRequest::class)->latest();
    }

    public function isOwnedBy(User $user): bool
    {
        return (int) $this->owner_id === (int) $user->id;
    }
}
