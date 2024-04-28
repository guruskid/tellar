<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Log;
use App\Services\WhatsAppService;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;

class CalculateCashback extends Command
{
    // protected $signature = 'cashback:calculate';
    protected $signature = 'app:calculate-cashback';

    protected $description = 'Calculate cashback for eligible users';

    public function handle()
    {
        $whatsAppService = app(WhatsAppService::class);
        // $users = User::with('wallet')->select('email')->get();
        // $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];
        // $users = User::select('email')->get();
        $users = User::with('wallet')->select('id', 'email', 'whatsappNumber')->get();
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

                    $mailData = [
                        'cashbackAmount' => $cashbackAmount
                    ];

                    // Log successful cashback calculation
                    // Log::info('Cashback calculated for user: ' . $user->email . '. Total amount: ' . $totalAmount . '. Cashback amount: ' . $cashbackAmount);
                    Log::info('Cashback calculated for user: ' . $user->email . ' with WhatsApp number: ' . $user->whatsappNumber . '. Total amount: ' . $totalAmount . '. Cashback amount: ' . $cashbackAmount);
                    // $whatsAppService->whatsApp($user->whatsappNumber, 'Working on cash back calculation. Thank you');
                    $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.cashback', compact('cashbackAmount'))->render());
                    Mail::to($user->email)->send(new Mailer($mailData, 'template.cashback', ' Cashback Successful'));
                }
            } else {
                // Log an error if the user's wallet is null
                Log::error('User has no wallet: ' . $user->email);
            }
        }

        // foreach ($users as $user) {
        // Log::info($user->wallet);
        // if ($user->wallet) {
        //     Log::info($user->wallet);
        // }
        // $transactions = Transaction::where('email', $user->email)
        //     ->whereIn('type', $type)
        //     ->where('status', 'Approved')
        //     ->where('cashback_processed', 0) // Only consider transactions not yet processed for cashback
        //     ->get();

        // $transactionCount = $transactions->count();

        // if ($transactionCount >= 5) {
        //     $totalAmount = $transactions->sum('amount');
        //     $cashbackAmount = $totalAmount * 0.01;
        //     $user->wallet->increment('current_balance', $cashbackAmount);

        //     // Mark transactions as processed for cashback
        //     foreach ($transactions as $transaction) {
        //         $transaction->cashback_processed = 1;
        //         $transaction->save();
        //     }

        //     Log::info($totalAmount . ' ' . $cashbackAmount);
        // }
        // }
    }
}
