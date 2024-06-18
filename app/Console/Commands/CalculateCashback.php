<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Log;
use App\Services\WhatsAppService;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CalculateCashback extends Command
{
    // protected $signature = 'cashback:calculate';
    protected $signature = 'app:calculate-cashback';

    protected $description = 'Calculate cashback for eligible users';

    public function handle()
    {
        $whatsAppService = app(WhatsAppService::class);
        $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id')->get();
        $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];

        foreach ($users as $user) {
            // Ensure the wallet relationship exists for the user
            if ($user->wallet) {
                $transactions = Transaction::where('email', $user->email)
                    ->whereIn('type', $type)
                    ->where('status', 'Approved')
                    ->where('cashback_processed', 0) // Only consider transactions not yet processed for cashback
                    ->get();

                $transactionCount = $transactions->count();

                if ($transactionCount >= 5) {
                    $totalAmount = $transactions->sum('amount');
                    $cashbackAmount = $totalAmount * 0.01;

                    // Increment the current balance
                    $user->wallet->increment('current_balance', $cashbackAmount);

                    // Mark transactions as processed for cashback
                    foreach ($transactions as $transaction) {
                        $transaction->cashback_processed = 1;
                        $transaction->save();
                    }

                    $trans = [
                        'user_id' => $user->id,
                        'order_id' => Str::random(10),
                        'email' => $user->email,
                        'status' => 'success',
                        'amount' => $cashbackAmount,
                        'type' => '1% Cashback',
                        'reference' => Str::random(10),
                        'customer' => $user->number,
                        'paid_at' => now(),
                    ];

                    $mailData = [
                        'cashbackAmount' => $cashbackAmount
                    ];

                    Transaction::create($trans);
                    $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.cashback', compact('cashbackAmount'))->render());
                    Mail::to($user->email)->send(new Mailer($mailData, 'template.cashback', ' Cashback Successful'));

                    // Send Telegram message if the user has a telegram_id
                    if ($user && $user->telegram_id) {
                        $telegramMessage = view('template.telegram.cashback', compact('cashbackAmount'))->render();
                        Telegram::sendMessage([
                            'chat_id' => $user->telegram_id,
                            'text' => $telegramMessage,
                        ]);
                    }
                }
            }
        }
    }
}
