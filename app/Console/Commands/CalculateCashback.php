<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class CalculateCashback extends Command
{
    // protected $signature = 'cashback:calculate';
    protected $signature = 'cashback:calculate {email?}';

    protected $description = 'Calculate cashback for eligible users';

    public function handle()
    {
        $email = $this->argument('email');
        if ($email) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];
                $transactionCount = Transaction::where('email', $user->email)->whereIn('type', $type)->where('status', 'success')->count();

                if ($transactionCount >= 5) {
                    $totalAmount = Transaction::where('email', $user->email)->whereIn('type', $type)->where('status', 'Approved')->sum('amount');
                    $cashbackAmount = $totalAmount * 0.01;
                    $user->wallet->increment('current_balance', $cashbackAmount);
                }
            } else {
                $this->error("User with email '$email' not found.");
            }
        } else {
            $this->error('Email argument is required.');
        }
    }
}
