<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Log;
use App\Services\WhatsAppService;
use App\Models\Dataprice;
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
        // $whatsAppService = app(WhatsAppService::class);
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
            if ($user->wallet) {
                $transactions = Transaction::where('email', $user->email)
                    ->whereIn('type', $type)
                    ->where('status', 'Approved')
                    ->where('cashback_processed', 0)
                    ->orderBy('created_at', 'asc')
                    ->get();

                $transactionCount = $transactions->count();

                if ($transactionCount >= 5) {
                    // Take only the first 5 unprocessed transactions
                    $eligibleTransactions = $transactions->take(5);

                    // Total spent on these 5 transactions
                    $totalAmount = $eligibleTransactions->sum('amount');

                    // Percentage cashback (e.g. 0.2%)
                    $cashbackPercentage = 0.002; // 0.2%
                    $cashbackAmount = $totalAmount * $cashbackPercentage;

                    if ($cashbackAmount > 0) {
                        // Add cashback to wallet
                        $user->wallet->increment('current_balance', $cashbackAmount);

                        // Mark these 5 as processed
                        foreach ($eligibleTransactions as $transaction) {
                            $transaction->cashback_processed = 1;
                            $transaction->save();
                        }

                        // Record cashback as a new transaction
                        $trans = [
                            'user_id'   => $user->id,
                            'order_id'  => Str::random(10),
                            'email'     => $user->email,
                            'status'    => 'success',
                            'amount'    => $cashbackAmount,
                            'type'      => 'Cashback',
                            'reference' => Str::random(10),
                            'customer'  => $user->number,
                            'paid_at'   => now(),
                        ];

                        Transaction::create($trans);

                        // Notify user
                        $mailData = ['cashbackAmount' => $cashbackAmount];
                        // $whatsAppService->whatsApp(
                        //     $user->whatsappNumber,
                        //     view('template.whatsapp.cashback', compact('cashbackAmount'))->render()
                        // );
                        sendWhatsAppMessage(
                            $user->whatsappNumber,
                            view('template.whatsapp.cashback', compact('cashbackAmount'))->render()
                        );
                        Mail::to($user->email)->send(new Mailer($mailData, 'template.cashback', 'Cashback Successful'));

                        if ($user->telegram_id) {
                            $telegramMessage = view('template.telegram.cashback', compact('cashbackAmount'))->render();
                            Telegram::sendMessage([
                                'chat_id' => $user->telegram_id,
                                'text'    => $telegramMessage,
                            ]);
                        }
                    }
                }
            }
        }
    }


    // public function handle()
    // {
    //     $whatsAppService = app(WhatsAppService::class);
    //     $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id')->get();
    //     // $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up', 'PHED Electricity Top Up'];

    //     $dataprice = Dataprice::pluck('datasize')->toArray();
    //     $type = array_merge(
    //         ['Data Top Up', 'Airtime Top Up', 'PHED Electricity Top Up'],
    //         array_map(fn($size) => "$size MTN Data Top Up", $dataprice),
    //         array_map(fn($size) => "$size GLO Data Top Up", $dataprice),
    //         array_map(fn($size) => "$size Airtel Data Top Up", $dataprice),
    //         array_map(fn($size) => "$size 9 Mobile Data Top Up", $dataprice),
    //         ['MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up']
    //     );

    //     foreach ($users as $user) {
    //         // Ensure the wallet relationship exists for the user
    //         if ($user->wallet) {
    //             $transactions = Transaction::where('email', $user->email)
    //                 ->whereIn('type', $type)
    //                 ->where('status', 'Approved')
    //                 ->where('cashback_processed', 0) // Only consider transactions not yet processed for cashback
    //                 ->get();

    //             $transactionCount = $transactions->count();

    //             if ($transactionCount >= 5) {
    //                 $totalAmount = $transactions->sum('amount');
    //                 $cashbackAmount = $totalAmount * 0.01;

    //                 // Increment the current balance
    //                 $user->wallet->increment('current_balance', $cashbackAmount);

    //                 // Mark transactions as processed for cashback
    //                 foreach ($transactions as $transaction) {
    //                     $transaction->cashback_processed = 1;
    //                     $transaction->save();
    //                 }

    //                 $trans = [
    //                     'user_id' => $user->id,
    //                     'order_id' => Str::random(10),
    //                     'email' => $user->email,
    //                     'status' => 'success',
    //                     'amount' => $cashbackAmount,
    //                     'type' => '1% Cashback',
    //                     'reference' => Str::random(10),
    //                     'customer' => $user->number,
    //                     'paid_at' => now(),
    //                 ];

    //                 $mailData = [
    //                     'cashbackAmount' => $cashbackAmount
    //                 ];

    //                 Transaction::create($trans);
    //                 $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.cashback', compact('cashbackAmount'))->render());
    //                 Mail::to($user->email)->send(new Mailer($mailData, 'template.cashback', ' Cashback Successful'));

    //                 // Send Telegram message if the user has a telegram_id
    //                 if ($user && $user->telegram_id) {
    //                     $telegramMessage = view('template.telegram.cashback', compact('cashbackAmount'))->render();
    //                     Telegram::sendMessage([
    //                         'chat_id' => $user->telegram_id,
    //                         'text' => $telegramMessage,
    //                     ]);
    //                 }
    //             }
    //         }
    //     }
    // }

    // public function handle()
    // {
    //     $whatsAppService = app(WhatsAppService::class);
    //     $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];

    //     // Use chunking to process users in smaller batches
    //     User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id')->chunk(100, function ($users) use ($whatsAppService, $type) {
    //         foreach ($users as $user) {
    //             // Ensure the wallet relationship exists for the user
    //             if ($user->wallet) {
    //                 // Use whereEmail() scope for cleaner syntax
    //                 $transactions = Transaction::where('email', $user->email)
    //                     ->whereIn('type', $type)
    //                     ->where('status', 'Approved')
    //                     ->where('cashback_processed', 0)
    //                     ->get();

    //                 if ($transactions->count() >= 5) {
    //                     $totalAmount = $transactions->sum('amount');
    //                     $cashbackAmount = $totalAmount * 0.01;

    //                     // Use a database transaction to ensure atomicity
    //                     DB::transaction(function () use ($user, $cashbackAmount, $transactions) {
    //                         // Increment the current balance
    //                         $user->wallet->increment('current_balance', $cashbackAmount);

    //                         // Mark transactions as processed for cashback
    //                         foreach ($transactions as $transaction) {
    //                             $transaction->update(['cashback_processed' => 1]);
    //                         }

    //                         $trans = [
    //                             'user_id' => $user->id,
    //                             'order_id' => Str::random(10),
    //                             'email' => $user->email,
    //                             'status' => 'success',
    //                             'amount' => $cashbackAmount,
    //                             'type' => '1% Cashback',
    //                             'reference' => Str::random(10),
    //                             'customer' => $user->number,
    //                             'paid_at' => now(),
    //                         ];

    //                         Transaction::create($trans);
    //                     });

    //                     $mailData = [
    //                         'cashbackAmount' => $cashbackAmount,
    //                     ];

    //                     // Notify via WhatsApp
    //                     $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.cashback', compact('cashbackAmount'))->render());

    //                     // Notify via Email
    //                     Mail::to($user->email)->send(new Mailer($mailData, 'template.cashback', 'Cashback Successful'));

    //                     // Notify via Telegram if user has a telegram_id
    //                     if ($user->telegram_id) {
    //                         $telegramMessage = view('template.telegram.cashback', compact('cashbackAmount'))->render();
    //                         Telegram::sendMessage([
    //                             'chat_id' => $user->telegram_id,
    //                             'text' => $telegramMessage,
    //                         ]);
    //                     }
    //                 }
    //             }
    //         }
    //     });
    // }
}
