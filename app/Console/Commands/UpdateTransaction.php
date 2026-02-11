<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Dataprice;
use App\Models\ThirdWallet;
use App\Services\WhatsAppService;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Mail\Mailer;
use Carbon\Carbon;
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

    public function handle()
    {
        // $dataprice = Dataprice::pluck('datasize');
        // $type = [
        //     'Data Top Up',
        //     $dataprice . ' MTN Data Top Up',
        //     $dataprice . ' GLO Data Top Up',
        //     $dataprice . ' Airtel Data Top Up',
        //     $dataprice . ' 9 Mobile Data Top Up',
        //     'Airtime Top Up',
        //     'MTN Airtime Top Up',
        //     'GLO Airtime Top Up',
        //     'Airtel Airtime Top Up',
        //     '9 Mobile Airtime Top Up',
        //     'PHED Electricity Top Up'
        // ];

        // $dataprice = Dataprice::pluck('datasize')->toArray();
        // $type = array_merge(
        //     ['Data Top Up', 'Airtime Top Up', 'PHED Electricity Top Up'],
        //     array_map(fn($size) => "$size MTN Data Top Up", $dataprice),
        //     array_map(fn($size) => "$size GLO Data Top Up", $dataprice),
        //     array_map(fn($size) => "$size Airtel Data Top Up", $dataprice),
        //     array_map(fn($size) => "$size 9 Mobile Data Top Up", $dataprice),
        //     ['MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up']
        // );

        $type = ['MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];

        $transactions = Transaction::select('id', 'status', 'reference', 'user_id', 'type', 'amount', 'failed_count')
            ->whereIn('type', $type)
            ->where('status', 'Processing')
            ->get();

        $token = env('MOBILENIG_API_KEY');
        $url = env('MOBILENIG_API_KEY_URL') . 'services/query';
        $authorization = "Bearer " . $token;
        $content_type = "application/json";

        foreach ($transactions as $transaction) {
            $reference = $transaction->reference;
            $data = ["trans_id" => $reference];

            try {
                $response = Http::withHeaders([
                    'Authorization' => $authorization,
                    'Content-Type' => $content_type
                ])->withoutVerifying()->get($url, $data);

                $check = $response->json();

                $user = User::with('wallet')->find($transaction->user_id);

                if (isset($check['details']['status'])) {
                    $transaction->update(['status' => $check['details']['status']]);

                    if ($check['message'] == 'failure' && $check['details']['status'] == 'Cancelled') {
                        $this->handleFailedTransaction($transaction, $user);
                    } elseif ($check['message'] == 'success' && $check['details']['status'] == 'Processing' && Carbon::parse($transaction->updated_at)->addMinutes(10)->isPast()) {
                        $this->notifyProcessingTransaction($transaction, $user);
                    }
                } else {
                    Log::warning('No status found in API response for Transaction ID ' . $transaction->id);
                }
            } catch (\Exception $e) {
                Log::error('Error processing transaction ID ' . $transaction->id . ': ' . $e->getMessage());
            }
        }
    }

    private function handleFailedTransaction($transaction, $user)
    {
        if ($user && $user->wallet && $transaction->failed_count != 1) {
            $user->wallet->increment('current_balance', $transaction->amount);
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
                'type' => $transaction->type,
                'reference' => $trans['reference'],
            ];

            Transaction::create($trans);
            $this->notifyUser($user, $mailData);
        } elseif (!$user) {
            Log::alert('Failed Transaction: User not found for Transaction ID ' . $transaction->reference);
        }
    }

    private function notifyProcessingTransaction($transaction, $user)
    {
        if ($user) {
            $mailData = [
                'amount' => $transaction->amount,
                'type' => $transaction->type,
                'reference' => $transaction->reference,
            ];

            // $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.processing', compact('mailData'))->render());
            sendWhatsAppMessage($user->whatsappNumber, view('template.whatsapp.processing', compact('mailData'))->render());
            Mail::to($user->email)->send(new Mailer($mailData, 'template.processing', 'Processing Transaction'));

            if ($user->telegram_id) {
                $telegramMessage = view('template.telegram.processing', compact('mailData'))->render();
                Telegram::sendMessage([
                    'chat_id' => $user->telegram_id,
                    'text' => $telegramMessage,
                ]);
            }
        }
    }

    private function notifyUser($user, $mailData)
    {
        // $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.failed', compact('mailData'))->render());
        sendWhatsAppMessage($user->whatsappNumber, view('template.whatsapp.failed', compact('mailData'))->render());
        Mail::to($user->email)->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));

        if ($user->telegram_id) {
            $telegramMessage = view('template.telegram.failed', compact('mailData'))->render();
            Telegram::sendMessage([
                'chat_id' => $user->telegram_id,
                'text' => $telegramMessage,
            ]);
        }
    }
}
