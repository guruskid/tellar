<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Wallet;

class ReferralReward extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:referral-reward';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'referral', 'referral_count', 'referred_by')->get();

        foreach ($users as $user) {
            $reward = DB::transaction(function () use ($user) {
                $lockedUser = User::whereKey($user->id)->lockForUpdate()->first();
                if (!$lockedUser || $lockedUser->referral_count < 5) {
                    return null;
                }

                $referrer = User::where('referred_by', $lockedUser->referral)->first();
                $referrerWallet = $referrer
                    ? Wallet::where('user_id', $referrer->id)->lockForUpdate()->first()
                    : null;
                $rewardWallet = Wallet::where('user_id', $lockedUser->id)->lockForUpdate()->first();

                if (!$referrerWallet || $referrerWallet->current_balance < 100 || !$rewardWallet) {
                    return null;
                }

                $amount = 500;
                $rewardWallet->increment('current_balance', $amount);
                $lockedUser->update(['referral_count' => 0]);

                Transaction::create([
                    'user_id' => $lockedUser->id,
                    'order_id' => Str::random(10),
                    'email' => $lockedUser->email,
                    'status' => 'success',
                    'amount' => $amount,
                    'type' => 'Referral Reward',
                    'reference' => Str::random(10),
                    'customer' => $lockedUser->number,
                    'paid_at' => now(),
                ]);

                return ['amount' => $amount, 'user' => $lockedUser];
            });

            if ($reward) {
                $Amount = $reward['amount'];
                $user = $reward['user'];
                $mailData = ['Amount' => $Amount];
                sendWhatsAppMessage($user->whatsappNumber, view('template.whatsapp.referral', compact('Amount'))->render());
                Mail::to($user->email)->send(new Mailer($mailData, 'template.referral', 'Referral Reward'));
            }
        }
    }
}
