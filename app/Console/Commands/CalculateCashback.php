<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class CalculateCashback extends Command
{
    // protected $signature = 'cashback:calculate';
    protected $signature = 'app:calculate-cashback';

    protected $description = 'Calculate cashback for eligible users';

    public function handle()
    {
        $users = User::with('wallet')->select('email')->get();
        $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];
        foreach ($users as $user) {
            // Check if the wallet relationship is loaded and if the user has a wallet
            if ($user->relationLoaded('wallet') && $user->wallet) {
                $transactions = Transaction::where('email', $user->email)
                    ->whereIn('type', $type)
                    ->where('status', 'Approved')
                    ->where('cashback_processed', 0) // Only consider transactions not yet processed for cashback
                    ->get();

                $transactionCount = $transactions->count();

                if ($transactionCount >= 5) {
                    $totalAmount = $transactions->sum('amount');
                    $cashbackAmount = $totalAmount * 0.01;

                    $user->wallet->increment('current_balance', $cashbackAmount);

                    // Mark transactions as processed for cashback
                    foreach ($transactions as $transaction) {
                        $transaction->cashback_processed = 1;
                        $transaction->save();
                    }

                    Log::info($totalAmount . ' ' . $cashbackAmount);
                }
            } else {
                // Handle the case where the user doesn't have an associated wallet
                // Log an error or handle it based on your application's requirements
            }
        }
    }
}
