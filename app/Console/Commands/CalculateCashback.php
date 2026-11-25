<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Dataprice;
use App\Models\CashbackRule;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Mail\Mailer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CalculateCashback extends Command
{
    // protected $signature = 'cashback:calculate';
    protected $signature = 'app:calculate-cashback';

    protected $description = 'Calculate cashback for eligible users';

    public function handle()
    {
        $rule = CashbackRule::where('active', true)->latest()->first();
        $minTransactions = $rule?->min_transactions ?? 5;
        $cashbackRate = (float) ($rule?->rate ?? 0.002);

        $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id')->get();

        $dataprice = Dataprice::pluck('datasize')->toArray();
        $type = array_merge(
            ['Data Top Up', 'Airtime Top Up', 'PHED Electricity Top Up'],
            array_map(fn($size) => "$size MTN Data Top Up", $dataprice),
            array_map(fn($size) => "$size GLO Data Top Up", $dataprice),
            array_map(fn($size) => "$size Airtel Data Top Up", $dataprice),
            array_map(fn($size) => "$size 9 Mobile Data Top Up", $dataprice),
            ['MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up']
        );

        foreach ($users as $user) {
            $cashbackAmount = DB::transaction(function () use ($user, $type, $minTransactions, $cashbackRate) {
                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
                if (!$wallet) {
                    return null;
                }

                $eligibleTransactions = Transaction::where('email', $user->email)
                    ->whereIn('type', $type)
                    ->where('status', 'Approved')
                    ->where('cashback_processed', 0)
                    ->orderBy('created_at', 'asc')
                    ->limit($minTransactions)
                    ->lockForUpdate()
                    ->get();

                if ($eligibleTransactions->count() < $minTransactions) {
                    return null;
                }

                $cashbackAmount = $eligibleTransactions->sum('amount') * $cashbackRate;
                if ($cashbackAmount <= 0) {
                    return null;
                }

                $wallet->increment('current_balance', $cashbackAmount);
                Transaction::whereIn('id', $eligibleTransactions->pluck('id'))
                    ->update(['cashback_processed' => 1]);

                Transaction::create([
                    'user_id' => $user->id,
                    'order_id' => Str::random(10),
                    'email' => $user->email,
                    'status' => 'success',
                    'amount' => $cashbackAmount,
                    'type' => 'Cashback',
                    'reference' => Str::random(10),
                    'customer' => $user->number,
                    'paid_at' => now(),
                ]);

                return $cashbackAmount;
            });

            if ($cashbackAmount !== null && $cashbackAmount > 0) {
                $mailData = ['cashbackAmount' => $cashbackAmount];
                sendWhatsAppMessage(
                    $user->whatsappNumber,
                    view('template.whatsapp.cashback', compact('cashbackAmount'))->render()
                );
                Mail::to($user->email)->send(new Mailer($mailData, 'template.cashback', 'Cashback Successful'));

                if ($user->telegram_id) {
                    Telegram::sendMessage([
                        'chat_id' => $user->telegram_id,
                        'text' => view('template.telegram.cashback', compact('cashbackAmount'))->render(),
                    ]);
                }
            }
        }
    }
}
