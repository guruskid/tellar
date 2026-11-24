<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SendBirthdayGreetings extends Command
{
    protected $signature = 'app:send-birthday-greetings';

    protected $description = 'Send birthday messages and gifts to eligible customers';

    public function handle(NotificationService $notifications): int
    {
        $today = now();
        $giftAmount = (float) config('tellar.birthday.gift_amount', 0);
        $minimumAge = (int) config('tellar.birthday.min_account_age_days', 365);

        $users = User::with('wallet')
            ->whereNotNull('date_of_birth')
            ->whereMonth('date_of_birth', $today->month)
            ->whereDay('date_of_birth', $today->day)
            ->where('status', 'active')
            ->whereDate('created_at', '<=', $today->copy()->subDays($minimumAge))
            ->get();

        $sent = 0;

        foreach ($users as $user) {
            $result = DB::transaction(function () use ($user, $giftAmount, $today) {
                $locked = User::whereKey($user->id)->lockForUpdate()->first();

                if (! $locked || ! $locked->date_of_birth) {
                    return null;
                }

                if ((int) $locked->date_of_birth->month !== (int) $today->month
                    || (int) $locked->date_of_birth->day !== (int) $today->day) {
                    return null;
                }

                if ($locked->birthday_greeting_sent_at
                    && (int) $locked->birthday_greeting_sent_at->year === (int) $today->year) {
                    return null;
                }

                $gift = 0.0;
                $wallet = Wallet::where('user_id', $locked->id)->lockForUpdate()->first();

                if ($wallet && $giftAmount > 0) {
                    $gift = (float) round($giftAmount);
                    $wallet->increment('current_balance', (int) $gift);

                    Transaction::create([
                        'user_id' => $locked->id,
                        'order_id' => 'BDAY-'.Str::upper(Str::random(10)),
                        'email' => $locked->email,
                        'status' => 'success',
                        'amount' => $gift,
                        'channel' => 'wallet',
                        'type' => 'Birthday Gift',
                        'reference' => 'birthday-'.$locked->id.'-'.$today->year,
                        'customer' => $locked->number,
                        'paid_at' => now(),
                    ]);
                }

                $locked->forceFill(['birthday_greeting_sent_at' => now()])->save();

                return ['user' => $locked, 'gift' => $gift];
            });

            if ($result === null) {
                continue;
            }

            /** @var User $recipient */
            $recipient = $result['user'];
            $gift = (float) $result['gift'];
            $name = trim($recipient->fName.' '.$recipient->lName);
            if ($name === '') {
                $name = 'there';
            }

            $body = $gift > 0
                ? 'Happy birthday, '.$name.'! Wishing you a wonderful year ahead. We have added NGN '
                    .number_format($gift, 2).' to your wallet as a birthday gift.'
                : 'Happy birthday, '.$name.'! Wishing you a wonderful year ahead from all of us at Tellar.';

            $notifications->send(
                $recipient,
                'birthday',
                'Happy birthday, '.$name.'! 🎉',
                $body,
                url('/account'),
                ['in_app', 'email', 'whatsapp']
            );

            $sent++;
        }

        $this->info("Birthday greetings sent: {$sent}");

        return self::SUCCESS;
    }
}
