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
use Illuminate\Support\Facades\DB;
use App\Models\Wallet;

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
        $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id', 'created_at')->get();

        foreach ($users as $user) {
            if (!$user->created_at || !$user->created_at->lte(Carbon::now()->subMonth())) {
                continue;
            }

            $totalPaybackAmount = DB::transaction(function () use ($user) {
                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
                if (!$wallet) {
                    return null;
                }

                $transactions = Transaction::where('email', $user->email)
                    ->where('status', 'Approved')
                    ->where('cashback_processed', 1)
                    ->where('pay_back', 0)
                    ->lockForUpdate()
                    ->get();

                if ($transactions->isEmpty()) {
                    return null;
                }

                $calculatedAmount = $transactions->sum('amount') * 0.005;
                $monthlyPayback = Transaction::where('user_id', $user->id)
                    ->where('type', 'Payback')
                    ->whereYear('created_at', Carbon::now()->year)
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->sum('amount');
                $totalPaybackAmount = min($calculatedAmount, max(0, 500 - $monthlyPayback));

                if ($totalPaybackAmount <= 0) {
                    return null;
                }

                Transaction::whereIn('id', $transactions->pluck('id'))
                    ->update(['pay_back' => 1]);
                $wallet->increment('current_balance', $totalPaybackAmount);

                Transaction::create([
                    'user_id' => $user->id,
                    'order_id' => Str::random(10),
                    'email' => $user->email,
                    'status' => 'success',
                    'amount' => $totalPaybackAmount,
                    'type' => 'Payback',
                    'reference' => Str::random(10),
                    'customer' => $user->number,
                    'paid_at' => now(),
                ]);

                return $totalPaybackAmount;
            });

            if ($totalPaybackAmount !== null && $totalPaybackAmount > 0) {
                $mailData = ['paybackAmount' => $totalPaybackAmount];
                sendWhatsAppMessage($user->whatsappNumber, view('template.whatsapp.payback', compact('totalPaybackAmount'))->render());
                Mail::to($user->email)->send(new Mailer($mailData, 'template.payback', 'Payback Successful'));

                if ($user->telegram_id) {
                    Telegram::sendMessage([
                        'chat_id' => $user->telegram_id,
                        'text' => view('template.telegram.payback', compact('totalPaybackAmount'))->render(),
                    ]);
                }
            }
        }
    }
}
