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
use App\Models\Wallet;
use App\Services\OperationalEventRecorder;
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

        $transactions = Transaction::select('id', 'status', 'reference', 'user_id', 'type', 'channel', 'amount', 'failed_count', 'updated_at', 'processing_notified_at')
            ->where(function ($query) use ($type) {
                $query->whereIn('type', $type)
                    ->orWhere(function ($scheduled) {
                        $scheduled->where('channel', 'scheduled')
                            ->where('type', 'Airtime Top Up (Scheduled)');
                    });
            })
            ->where('status', 'Processing')
            ->get();

        $token = config('services.mobilenig.secret_key');
        $url = rtrim(config('services.mobilenig.base_url'), '/') . '/services/query';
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
                $response->throw();

                $check = $response->json();
                if (!is_array($check)) {
                    Log::warning('Invalid provider status response for transaction', ['transaction_id' => $transaction->id]);
                    continue;
                }

                $user = User::with('wallet')->find($transaction->user_id);

                if (isset($check['details']['status'])) {
                    if (strcasecmp((string) ($check['message'] ?? ''), 'failure') === 0
                        && strcasecmp((string) $check['details']['status'], 'Cancelled') === 0) {
                        $this->handleFailedTransaction($transaction, $user);
                    } else {
                        $providerStatus = (string) $check['details']['status'];
                        if (strcasecmp((string) $transaction->status, $providerStatus) !== 0) {
                            $transaction->update(['status' => $providerStatus]);
                        }

                        if ($check['message'] == 'success'
                            && strcasecmp($providerStatus, 'Processing') === 0
                            && !$transaction->processing_notified_at
                            && $transaction->updated_at
                            && Carbon::parse($transaction->updated_at)->addMinutes(10)->isPast()) {
                            $this->notifyProcessingTransaction($transaction, $user);
                            $transaction->update(['processing_notified_at' => now()]);
                        }
                    }
                } else {
                    Log::warning('No status found in API response for Transaction ID ' . $transaction->id);
                }
            } catch (\Throwable $e) {
                Log::error('Error processing transaction status', [
                    'transaction_id' => $transaction->id,
                    'exception' => $e::class,
                ]);
            }
        }

        $this->reconcileScheduledElectricity();
    }

    private function reconcileScheduledElectricity(): void
    {
        $transactions = Transaction::where('channel', 'scheduled')
            ->where('type', 'Electricity Top Up (Scheduled)')
            ->where('status', 'Processing')
            ->whereNotNull('reference')
            ->get();

        foreach ($transactions as $transaction) {
            try {
                $baseUrl = rtrim((string) config('services.vtpass.url'), '/');
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'api-key' => config('services.vtpass.api_key'),
                    'secret-key' => config('services.vtpass.secret_key'),
                ])->connectTimeout(4)->timeout(10)->post($baseUrl . '/api/requery', [
                    'request_id' => $transaction->reference,
                ]);
                $response->throw();

                $data = $response->json();
                if (! is_array($data)) {
                    continue;
                }

                $code = (string) ($data['code'] ?? '');
                $providerTransaction = $data['content']['transactions'] ?? [];
                $providerStatus = strtolower(trim((string) ($providerTransaction['status'] ?? '')));

                if ($code === '000' && $providerStatus === 'delivered') {
                    $transaction->update([
                        'status' => 'delivered',
                        'tracking' => $providerTransaction['transactionId'] ?? $transaction->tracking,
                    ]);
                } elseif (in_array($code, ['016', '040', '091'], true)) {
                    $this->handleFailedTransaction($transaction, User::with('wallet')->find($transaction->user_id));
                }
            } catch (\Throwable $exception) {
                Log::warning('Scheduled electricity requery failed', [
                    'transaction_id' => $transaction->id,
                    'exception' => $exception::class,
                ]);
            }
        }
    }

    private function handleFailedTransaction($transaction, $user)
    {
        if (!$user) {
            Log::alert('Failed Transaction: User not found for Transaction ID ' . $transaction->reference);
            return;
        }

        $refund = DB::transaction(function () use ($transaction, $user) {
            $lockedTransaction = Transaction::whereKey($transaction->id)->lockForUpdate()->first();
            if (! $lockedTransaction
                || (int) $lockedTransaction->failed_count >= 1
                || strcasecmp((string) $lockedTransaction->status, 'Processing') !== 0) {
                return null;
            }

            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
            if (!$wallet) {
                return null;
            }

            $wallet->increment('current_balance', $lockedTransaction->amount);
            $lockedTransaction->update([
                'status' => 'Cancelled',
                'failed_count' => 1,
            ]);

            $ledgerEntry = Transaction::create([
                'user_id' => $user->id,
                'order_id' => Str::random(10),
                'email' => $user->email,
                'status' => 'success',
                'amount' => $lockedTransaction->amount,
                'type' => 'Failed Transaction',
                'reference' => Str::random(10),
                'customer' => $user->number,
                'paid_at' => now(),
            ]);

            return [
                'amount' => $lockedTransaction->amount,
                'type' => $lockedTransaction->type,
                'reference' => $ledgerEntry->reference,
            ];
        });

        if ($refund) {
            app(OperationalEventRecorder::class)->record('transaction.automatic_refund', 'A wallet refund was issued after the provider confirmed a cancelled transaction.', [
                'transaction_id' => $transaction->id,
                'reference' => $transaction->reference,
                'amount' => $refund['amount'],
            ], 'info', $user->id);
            $this->notifyUser($user, $refund);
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
