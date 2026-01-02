<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WhatsAppService;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Log;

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
        // $whatsAppService = app(WhatsAppService::class);
        $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'referral', 'referral_count', 'referred_by')->get();

        foreach ($users as $user) {
            // Find the referrer user
            $referrer = User::where('referred_by', $user->referral)->with('wallet')->first();

            if ($referrer) {
                // Referrer found
                if ($referrer->wallet) {
                    // Referrer has a wallet
                    if ($user->referral_count >= 5 && $referrer->wallet->current_balance >= 100) {
                        $Amount = 500;
                        $user->wallet->increment('current_balance', $Amount);

                        $user->update(['referral_count' => 0]);

                        $trans = [
                            'user_id' => $user->id,
                            'order_id' => Str::random(10),
                            'email' => $user->email,
                            'status' => 'success',
                            'amount' => $Amount,
                            'type' => 'Referral Reward',
                            'reference' => Str::random(10),
                            'customer' => $user->number,
                            'paid_at' => now(),
                        ];

                        $mailData = [
                            'Amount' => $Amount
                        ];
                        Transaction::create($trans);
                        // $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.referral', compact('Amount'))->render());
                        sendWhatsAppMessage($user->whatsappNumber, view('template.whatsapp.referral', compact('Amount'))->render());
                        Mail::to($user->email)->send(new Mailer($mailData, 'template.referral', ' Referral Reward'));
                    }
                }
            }
        }
    }
}
