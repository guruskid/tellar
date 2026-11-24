<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // 'name',
        'fName',
        'lName',
        'email',
        'number',
        'whatsappNumber',
        'status',
        'password',
        'referral',
        'referred_by',
        'referral_count',
        'telegram_id',
        'telegram_username',
        'is_telegram_verified',
        'email_verified_at',
        'marketing_unsubscribed_at',
        'notify_email',
        'notify_whatsapp',
        'notify_telegram',
        'notify_low_balance',
        'notify_push',
        'is_reseller',
        'two_factor_enabled',
        'team_id',
        'kyc_status',
        'kyc_verified_at',
        'kyc_expires_at',
        'loyalty_points',
        'admin_permissions',
        'date_of_birth',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'transaction_pin_hash',
    ];

    protected $appends = [
        'transaction_pin_set',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'marketing_unsubscribed_at' => 'datetime',
        'notify_email' => 'boolean',
        'notify_whatsapp' => 'boolean',
        'notify_telegram' => 'boolean',
        'notify_low_balance' => 'boolean',
        'notify_push' => 'boolean',
        'is_reseller' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'kyc_verified_at' => 'datetime',
        'kyc_expires_at' => 'datetime',
        'loyalty_points' => 'integer',
        'admin_permissions' => 'array',
        'transaction_pin_set_at' => 'datetime',
        'date_of_birth' => 'date',
        'birthday_greeting_sent_at' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    public function getTransactionPinSetAttribute(): bool
    {
        return ! empty($this->transaction_pin_hash);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function requiresKyc(): bool
    {
        return in_array($this->kyc_status, ['pending', 'submitted', 'rejected'], true);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function account()
    {
        return $this->hasOne(Account::class);
    }

    public function dataDial()
    {
        return $this->hasMany(DataDial::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function appNotifications()
    {
        return $this->hasMany(UserNotification::class);
    }

    public function unreadNotifications()
    {
        return $this->appNotifications()->whereNull('read_at');
    }

    public function isAgent(): bool
    {
        return (int) $this->role === 7 || (bool) $this->is_reseller;
    }

    public function hasPermission(string $permission): bool
    {
        if ((int) $this->role !== 2) {
            return false;
        }

        $permissions = $this->admin_permissions;
        if (! is_array($permissions) || $permissions === []) {
            return true;
        }

        return in_array('*', $permissions, true) || in_array($permission, $permissions, true);
    }
}
