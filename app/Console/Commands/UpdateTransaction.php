<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Services\WhatsAppService;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UpdateTransaction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-transaction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */

    public function handle(WhatsAppService $whatsAppService)
    {
        $type = [
            'Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up',
            'Airtel Data Top Up', '9 Mobile Data Top Up',
            'Airtime Top Up', 'MTN Airtime Top Up',
            'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'
        ];

        $transactions = Transaction::select('id', 'status', 'reference', 'user_id', 'amount', 'failed_count')
            ->whereIn('type', $type)
            ->where('status', 'Processing')
            ->get();

        $token = env('MOBILENIG_API_KEY');
        $url = env('MOBILENIG_API_KEY_URL') . '/query';
        $authorization = "Bearer " . $token;
        $content_type = "application/json";

        foreach ($transactions as $transaction) {
            $reference = $transaction->reference;
            $data = ["trans_id" => $reference];

            try {
                $response = Http::withHeaders([
                    'Authorization' => $authorization,
                    'Content-Type' => $content_type
                ])->get($url, $data);

                $check = $response->json();
                // Log::info('API Response for Transaction ID ' . $transaction->id . ': ' . json_encode($check));

                if (isset($check['details']['status'])) {
                    $transaction->update(['status' => $check['details']['status']]);

                    if ($check['message'] == 'failure' && $check['details']['status'] == 'Cancelled') {
                        // Assuming the Transaction model has a relationship with the User model
                        $user = User::with('wallet')->find($transaction->user_id);

                        if ($user) {
                            if ($user->wallet && $transaction->failed_count != 1) {
                                $user->wallet->increment('current_balance', $transaction->amount);

                                // Log::info('Wallet Updated: User ID ' . $user->id . ' Amount: ' . $transaction->amount . ' Transaction ID: ' . $transaction->reference);

                                $transaction->update(['failed_count' => 1]);

                                $trans = [
                                    'user_id' => $user->id,
                                    'order_id' => Str::random(10),
                                    'email' => $user->email,
                                    'status' => 'success',
                                    'amount' => $transaction->amount,
                                    'type' => 'Failed Transaction',
                                    'reference' => Str::random(10),
                                    'customer' => $user->number,
                                    'paid_at' => now(),
                                ];

                                $mailData = [
                                    'amount' => $transaction->amount,
                                    'reference' => $trans['reference'],
                                ];

                                Transaction::create($trans);

                                $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.failed', compact('mailData'))->render());
                                Mail::to($user->email)->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));

                                if ($user->telegram_id) {
                                    $telegramMessage = view('template.telegram.failed', compact('mailData'))->render();
                                    Telegram::sendMessage([
                                        'chat_id' => $user->telegram_id,
                                        'text' => $telegramMessage,
                                    ]);
                                }
                            }
                        } else {
                            Log::alert('Failed Transaction: User not found for Transaction ID ' . $transaction->reference);
                        }
                    }
                } else {
                    Log::warning('No status found in API response for Transaction ID ' . $transaction->id);
                }
            } catch (\Exception $e) {
                Log::error('Error processing transaction ID ' . $transaction->id . ': ' . $e->getMessage());
            }
        }
    }
}
