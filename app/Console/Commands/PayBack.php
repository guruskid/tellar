<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\User;
use App\Services\WhatsAppService;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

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
    public function handle()
    {
        $whatsAppService = app(WhatsAppService::class);
        $users = User::with('wallet')->select('id', 'email', 'whatsappNumber')->get();
        foreach ($users as $user) {
            // Ensure the wallet relationship exists for the user
            if ($user->wallet) {
                // Calculate the date 3 months ago from now
                $threeMonthsAgo = Carbon::now()->subMonths(3);

                // Check if user joined more than 3 months ago
                if ($user->created_at->lte($threeMonthsAgo)) {
                    $transactions = Transaction::where('email', $user->email)
                        ->where('status', 'Approved')
                        ->where('cashback_processed', 1) // Only consider transactions already processed for cashback
                        ->get();

                    foreach ($transactions as $transaction) {
                        // Apply 5% cashback to the transaction amount
                        $paybackAmount = $transaction->amount * 0.05;

                        // Increment the current balance
                        $user->wallet->increment('current_balance', $paybackAmount);

                        // Mark transactions as processed for payback
                        foreach ($transactions as $transaction) {
                            $transaction->pay_back = 1;
                            $transaction->save();
                        }

                        $mailData = [
                            'paybackAmount' => $paybackAmount
                        ];

                        $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.payback', compact('paybackAmount'))->render());
                        Mail::to($user->email)->send(new Mailer($mailData, 'template.payback', ' Payback Successful'));
                    }
                }
            }
        }
    }
}
