<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\User;
use App\Services\WhatsAppService;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PayBack extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:pay-back';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    // public function handle()
    // {
    //     $whatsAppService = app(WhatsAppService::class);
    //     $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id', 'created_at')->get();
    //     foreach ($users as $user) {
    //         // Ensure the wallet relationship exists for the user
    //         if ($user->wallet && $user->created_at) {
    //             // Calculate the date 3 months ago from now
    //             $threeMonthsAgo = Carbon::now()->subMonths(3);

    //             // Check if user joined more than 3 months ago
    //             if ($user->created_at->lte($threeMonthsAgo)) {
    //                 $transactions = Transaction::where('email', $user->email)
    //                     ->where('status', 'Approved')
    //                     ->where('cashback_processed', 1) // Only consider transactions already processed for cashback
    //                     ->get();

    //                 foreach ($transactions as $transaction) {
    //                     // Apply 5% cashback to the transaction amount
    //                     $paybackAmount = $transaction->amount * 0.05;

    //                     // Increment the current balance
    //                     $user->wallet->increment('current_balance', $paybackAmount);

    //                     // Mark transactions as processed for payback
    //                     $transaction->pay_back = 1;
    //                     $transaction->save();

    //                     $trans = [
    //                         'user_id' => $user->id,
    //                         'order_id' => Str::random(10),
    //                         'email' => $user->email,
    //                         'status' => 'success',
    //                         'amount' => $paybackAmount,
    //                         'type' => '5% Payback',
    //                         'reference' => Str::random(10),
    //                         'customer' => $user->number,
    //                         'paid_at' => now(),
    //                     ];

    //                     $mailData = [
    //                         'paybackAmount' => $paybackAmount
    //                     ];

    //                     Transaction::create($trans);
    //                     $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.payback', compact('paybackAmount'))->render());
    //                     Mail::to($user->email)->send(new Mailer($mailData, 'template.payback', ' Payback Successful'));

    //                     // Send Telegram message if the user has a telegram_id
    //                     if ($user && $user->telegram_id) {
    //                         $telegramMessage = view('template.telegram.payback', compact('paybackAmount'))->render();
    //                         Telegram::sendMessage([
    //                             'chat_id' => $user->telegram_id,
    //                             'text' => $telegramMessage,
    //                         ]);
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // }

    // public function handle()
    // {
    //     $whatsAppService = app(WhatsAppService::class);
    //     $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id', 'created_at')->get();

    //     foreach ($users as $user) {
    //         // Ensure the wallet relationship exists for the user
    //         if ($user->wallet && $user->created_at) {
    //             // Calculate the date 3 months ago from now
    //             $monthly = Carbon::now()->subMonths();

    //             // Check if user joined more than 3 months ago
    //             if ($user->created_at->lte($monthly)) {
    //                 $transactions = Transaction::where('email', $user->email)
    //                     ->where('status', 'Approved')
    //                     ->where('cashback_processed', 1) // Only consider transactions already processed for cashback
    //                     ->where('pay_back', 0) // Consider only transactions not yet processed for payback
    //                     ->get();

    //                 $totalPaybackAmount = 0;

    //                 foreach ($transactions as $transaction) {
    //                     // Apply 5% cashback to the transaction amount
    //                     $paybackAmount = $transaction->amount * 0.05;
    //                     $totalPaybackAmount += $paybackAmount;

    //                     // Mark transactions as processed for payback
    //                     $transaction->pay_back = 1;
    //                     $transaction->save();
    //                 }

    //                 if ($totalPaybackAmount > 0) {
    //                     // Increment the current balance by the total payback amount
    //                     $user->wallet->increment('current_balance', $totalPaybackAmount);

    //                     $trans = [
    //                         'user_id' => $user->id,
    //                         'order_id' => Str::random(10),
    //                         'email' => $user->email,
    //                         'status' => 'success',
    //                         'amount' => $totalPaybackAmount,
    //                         'type' => '5% Payback',
    //                         'reference' => Str::random(10),
    //                         'customer' => $user->number,
    //                         'paid_at' => now(),
    //                     ];

    //                     $mailData = [
    //                         'paybackAmount' => $totalPaybackAmount
    //                     ];

    //                     Transaction::create($trans);
    //                     $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.payback', compact('totalPaybackAmount'))->render());
    //                     Mail::to($user->email)->send(new Mailer($mailData, 'template.payback', ' Payback Successful'));

    //                     // Send Telegram message if the user has a telegram_id
    //                     if ($user->telegram_id) {
    //                         $telegramMessage = view('template.telegram.payback', compact('totalPaybackAmount'))->render();
    //                         Telegram::sendMessage([
    //                             'chat_id' => $user->telegram_id,
    //                             'text' => $telegramMessage,
    //                         ]);
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // }

    public function handle()
    {
        // $whatsAppService = app(WhatsAppService::class);
        $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id', 'created_at')->get();

        foreach ($users as $user) {
            if ($user->wallet && $user->created_at) {
                $monthly = Carbon::now()->subMonths();

                if ($user->created_at->lte($monthly)) {
                    $transactions = Transaction::where('email', $user->email)
                        ->where('status', 'Approved')
                        ->where('cashback_processed', 1)
                        ->where('pay_back', 0)
                        ->get();

                    $totalPaybackAmount = 0;

                    foreach ($transactions as $transaction) {
                        // Apply 0.5% payback to the transaction amount
                        $paybackAmount = $transaction->amount * 0.005;

                        $totalPaybackAmount += $paybackAmount;

                        // Mark transaction as processed for payback
                        $transaction->pay_back = 1;
                        $transaction->save();
                    }

                    if ($totalPaybackAmount > 0) {
                        // CAP: ₦500 maximum payback per user per month
                        $monthlyPayback = Transaction::where('user_id', $user->id)
                            ->where('type', 'Payback')
                            ->whereMonth('created_at', Carbon::now()->month)
                            ->sum('amount');

                        $capAmount = 500;
                        $remainingCap = max(0, $capAmount - $monthlyPayback);

                        // Apply cap if needed
                        if ($totalPaybackAmount > $remainingCap) {
                            $totalPaybackAmount = $remainingCap;
                        }

                        if ($totalPaybackAmount > 0) {
                            $user->wallet->increment('current_balance', $totalPaybackAmount);

                            $trans = [
                                'user_id' => $user->id,
                                'order_id' => Str::random(10),
                                'email' => $user->email,
                                'status' => 'success',
                                'amount' => $totalPaybackAmount,
                                'type' => 'Payback',
                                'reference' => Str::random(10),
                                'customer' => $user->number,
                                'paid_at' => now(),
                            ];

                            $mailData = [
                                'paybackAmount' => $totalPaybackAmount
                            ];

                            Transaction::create($trans);

                            // WhatsApp
                            // $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.payback', compact('totalPaybackAmount'))->render());
                            sendWhatsAppMessage($user->whatsappNumber, view('template.whatsapp.payback', compact('totalPaybackAmount'))->render());

                            // Email
                            Mail::to($user->email)->send(new Mailer($mailData, 'template.payback', 'Payback Successful'));

                            // Telegram
                            if ($user->telegram_id) {
                                $telegramMessage = view('template.telegram.payback', compact('totalPaybackAmount'))->render();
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
    }
}
