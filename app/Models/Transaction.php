<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'team_id',
        'order_id',
        'email',
        'status',
        'amount',
        'risk_score',
        'risk_flags',
        'discount_amount',
        'promo_code',
        'channel',
        'type',
        'reference',
        'tracking',
        'customer',
        'paid_at',
        'failed_count',
        'processing_notified_at',
    ];

    protected $casts = [
        'risk_flags' => 'array',
        'risk_score' => 'integer',
    ];

    protected static function booted(): void
    {
        static::created(function (Transaction $transaction) {
            $transaction->recordEvent('created', 'Transaction created', 'We received this transaction and started processing it.');

            if ((int) $transaction->user_id > 0 && in_array($transaction->status, ['successful', 'delivered'], true)) {
                $type = (string) $transaction->type;
                if (str_contains($type, 'Top Up') && ! str_contains($type, 'Wallet')) {
                    $points = (int) floor(((float) $transaction->amount) / 100);
                    if ($points > 0) {
                        User::whereKey($transaction->user_id)->increment('loyalty_points', $points);
                    }
                }
            }

            // Risk scoring
            $score = 0;
            $flags = [];
            $amount = (float) $transaction->amount;
            if ($amount >= 50000) { $score += 30; $flags[] = 'high_value'; }
            if ((int)$transaction->user_id > 0) {
                $user = User::find($transaction->user_id);
                if ($user && $user->created_at && $user->created_at->gt(now()->subDays(7))) {
                    $score += 20; $flags[] = 'new_account';
                }
                $priorCount = Transaction::where('user_id', $transaction->user_id)
                    ->where('id', '!=', $transaction->id)
                    ->whereIn('status', ['successful','delivered'])
                    ->count();
                if ($priorCount < 3) { $score += 15; $flags[] = 'low_history'; }
                $avg = Transaction::where('user_id', $transaction->user_id)
                    ->where('id', '!=', $transaction->id)
                    ->whereIn('status', ['successful','delivered'])
                    ->avg('amount');
                if ($avg && $amount > ($avg * 2)) { $score += 25; $flags[] = 'above_average'; }
            } else {
                $flags[] = 'guest_transaction';
            }
            $transaction->forceFill(['risk_score' => $score, 'risk_flags' => $flags])->saveQuietly();
        });

        static::updated(function (Transaction $transaction) {
            if ($transaction->wasChanged('status')) {
                $previous = (string) ($transaction->getOriginal('status') ?: 'Unknown');
                $current = (string) ($transaction->status ?: 'Unknown');

                $transaction->recordEvent(
                    'status_changed',
                    'Status updated to ' . ucfirst(strtolower($current)),
                    'The transaction moved from ' . $previous . ' to ' . $current . '.',
                    ['from' => $previous, 'to' => $current]
                );

                app(\App\Services\WebhookDispatcher::class)->dispatchTransactionStatus($transaction);

                if ($transaction->user_id) {
                    $user = User::find($transaction->user_id);
                    if ($user) {
                        app(\App\Services\NotificationService::class)->send(
                            $user,
                            'transaction',
                            'Transaction status: ' . ucfirst(strtolower($current)),
                            ($transaction->type ?: 'Your transaction') . ' for ' . number_format((float) $transaction->amount, 2) . ' is now ' . $current . '.',
                            url('/account/tracker')
                        );
                    }
                }
            }

            if ($transaction->wasChanged('processing_notified_at') && $transaction->processing_notified_at) {
                $transaction->recordEvent('customer_notified', 'Processing update sent', 'The customer was notified that the provider is still processing this order.');
            }
        });
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function events()
    {
        return $this->hasMany(TransactionEvent::class)->orderBy('created_at');
    }

    public function recordEvent(string $event, string $title, ?string $description = null, array $context = []): void
    {
        try {
            $this->events()->create([
                'event' => $event,
                'title' => $title,
                'description' => $description,
                'context' => $context ?: null,
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Unable to record transaction event', [
                'transaction_id' => $this->id,
                'event' => $event,
                'exception' => $exception::class,
            ]);
        }
    }
}
