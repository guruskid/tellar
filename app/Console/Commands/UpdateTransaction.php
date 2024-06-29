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
                Log::info('API Response for Transaction ID ' . $transaction->id . ': ' . json_encode($check));

                if (isset($check['details']['status'])) {
                    $transaction->update(['status' => $check['details']['status']]);

                    if ($check['message'] == 'failure' && $check['details']['status'] == 'Cancelled') {
                        // Assuming the Transaction model has a relationship with the User model
                        $user = User::with('wallet')->find($transaction->user_id);

                        if ($user) {
                            if ($user->wallet && $transaction->failed_count != 1) {
                                $user->wallet->increment('current_balance', $transaction->amount);

                                Log::info('Wallet Updated: User ID ' . $user->id . ' Amount: ' . $transaction->amount . ' Transaction ID: ' . $transaction->reference);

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

    // public function handle(WhatsAppService $whatsAppService)
    // {
    //     $type = [
    //         'Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up',
    //         'Airtel Data Top Up', '9 Mobile Data Top Up',
    //         'Airtime Top Up', 'MTN Airtime Top Up',
    //         'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'
    //     ];
    //     $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id')->get();
    //     $transactions = Transaction::select('id', 'status', 'reference', 'user_id', 'amount', 'failed_count')
    //         ->whereIn('type', $type)
    //         ->where('status', 'Processing')
    //         ->get();

    //     $token = env('MOBILENIG_API_KEY');
    //     $url = env('MOBILENIG_API_KEY_URL') . '/query';
    //     $authorization = "Bearer " . $token;
    //     $content_type = "application/json";

    //     foreach ($transactions as $transaction) {
    //         $reference = $transaction->reference;
    //         $data = ["trans_id" => $reference];

    //         try {
    //             $response = Http::withHeaders([
    //                 'Authorization' => $authorization,
    //                 'Content-Type' => $content_type
    //             ])->get($url, $data);

    //             $check = $response->json();
    //             Log::info('API Response for Transaction ID ' . $transaction->id . ': ' . json_encode($check));

    //             if (isset($check['details']['status'])) {
    //                 $transaction->update(['status' => $check['details']['status']]);

    //                 if ($check['message'] == 'success' && $check['details']['status'] == 'Approved') {
    //                     // if ($check['message'] == 'failure' && $check['details']['status'] == 'Cancelled') {
    //                     $user = $transaction->user_id == $users->first()->id ? null : User::find($transaction->user_id); // Assuming the Transaction model has a relationship with the User model

    //                     if ($user) {

    //                         if ($user->wallet && $transaction->failed_count != 1) {
    //                             $user->wallet->increment('current_balance', $transaction->amount);

    //                             Log::info('Wallet Updated: User ID ' . $user->id . ' Amount: ' . $transaction->amount . ' Transaction ID: ' . $transaction->reference);

    //                             $transaction->update(['failed_count' => 1]);

    //                             $trans = [
    //                                 'user_id' => $user->id,
    //                                 'order_id' => Str::random(10),
    //                                 'email' => $user->email,
    //                                 'status' => 'success',
    //                                 'amount' => $transaction->amount,
    //                                 'type' => 'Failed Transaction',
    //                                 'reference' => Str::random(10),
    //                                 'customer' => $user->number,
    //                                 'paid_at' => now(),
    //                             ];

    //                             $mailData = [
    //                                 'amount' => $transaction->amount,
    //                                 'reference' => $trans['reference'],
    //                             ];

    //                             Transaction::create($trans);

    //                             $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.failed', compact('mailData'))->render());
    //                             Mail::to($user->email)->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));

    //                             if ($user->telegram_id) {
    //                                 $telegramMessage = view('template.telegram.failed', compact('mailData'))->render();
    //                                 Telegram::sendMessage([
    //                                     'chat_id' => $user->telegram_id,
    //                                     'text' => $telegramMessage,
    //                                 ]);
    //                             }
    //                         }
    //                     } else {
    //                         Log::alert('Failed Transaction: User not found for Transaction ID ' . $transaction->reference);
    //                     }
    //                 }
    //             } else {
    //                 Log::warning('No status found in API response for Transaction ID ' . $transaction->id);
    //             }
    //         } catch (\Exception $e) {
    //             Log::error('Error processing transaction ID ' . $transaction->id . ': ' . $e->getMessage());
    //         }
    //     }
    // }

    // public function handle(WhatsAppService $whatsAppService)
    // {
    //     $type = [
    //         'Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up',
    //         'Airtel Data Top Up', '9 Mobile Data Top Up',
    //         'Airtime Top Up', 'MTN Airtime Top Up',
    //         'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'
    //     ];
    //     $transactions = Transaction::select('id', 'status', 'reference', 'user_id', 'amount', 'failed_count')
    //         ->whereIn('type', $type)
    //         ->where('status', 'Processing')
    //         ->get();

    //     $token = env('MOBILENIG_API_KEY');
    //     $url = env('MOBILENIG_API_KEY_URL') . '/query';
    //     $authorization = "Bearer " . $token;
    //     $content_type = "application/json";

    //     foreach ($transactions as $transaction) {
    //         $reference = $transaction->reference;
    //         $data = ["trans_id" => $reference];

    //         try {
    //             $response = Http::withHeaders([
    //                 'Authorization' => $authorization,
    //                 'Content-Type' => $content_type
    //             ])->get($url, $data);

    //             $check = $response->json();
    //             Log::info('API Response for Transaction ID ' . $transaction->id . ': ' . json_encode($check));

    //             if (isset($check['details']['status'])) {
    //                 $transaction->update(['status' => $check['details']['status']]);

    //                 if ($check['message'] == 'failure' && $check['details']['status'] == 'Cancelled') {
    //                     $user = $transaction->user; // Assuming the Transaction model has a relationship with the User model

    //                     Log::alert('Failed Transaction: User ID ' . $user->id . ' Amount: ' . $transaction->amount . ' Transaction ID: ' . $transaction->reference);

    //                     if ($user && $user->wallet && $transaction->failed_count != 1) {
    //                         $user->wallet->increment('current_balance', $transaction->amount);

    //                         Log::info('Wallet Updated: User ID ' . $user->id . ' Amount: ' . $transaction->amount . ' Transaction ID: ' . $transaction->reference);

    //                         $transaction->update(['failed_count' => 1]);

    //                         $trans = [
    //                             'user_id' => $user->id,
    //                             'order_id' => Str::random(10),
    //                             'email' => $user->email,
    //                             'status' => 'success',
    //                             'amount' => $transaction->amount,
    //                             'type' => 'Failed Transaction',
    //                             'reference' => Str::random(10),
    //                             'customer' => $user->number,
    //                             'paid_at' => now(),
    //                         ];

    //                         $mailData = [
    //                             'amount' => $transaction->amount,
    //                             'reference' => $trans['reference'],
    //                         ];

    //                         Transaction::create($trans);

    //                         $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.failed', ['amount' => $transaction->amount])->render());
    //                         Mail::to($user->email)->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));

    //                         if ($user->telegram_id) {
    //                             $telegramMessage = view('template.telegram.failed', ['amount' => $transaction->amount])->render();
    //                             Telegram::sendMessage([
    //                                 'chat_id' => $user->telegram_id,
    //                                 'text' => $telegramMessage,
    //                             ]);
    //                         }
    //                     }
    //                 }
    //             } else {
    //                 Log::warning('No status found in API response for Transaction ID ' . $transaction->id);
    //             }
    //         } catch (\Exception $e) {
    //             Log::error('Error processing transaction ID ' . $transaction->id . ': ' . $e->getMessage());
    //         }
    //     }
    // }

    // public function handle()
    // {
    //     $whatsAppService = app(WhatsAppService::class);
    //     $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];
    //     $transactions = Transaction::select('id', 'status', 'reference', 'user_id', 'amount', 'failed_count')
    //         ->whereIn('type', $type)
    //         ->where('status', 'Processing')
    //         ->get();

    //     $token = env('MOBILENIG_API_KEY');
    //     $url = env('MOBILENIG_API_KEY_URL') . '/query';
    //     $authorization = "Bearer " . $token;
    //     $content_type = "application/json";

    //     foreach ($transactions as $transaction) {
    //         $reference = $transaction->reference;
    //         $data = ["trans_id" => $reference];

    //         $response = Http::withHeaders([
    //             'Authorization' => $authorization,
    //             'Content-Type' => $content_type
    //         ])->get($url, $data);

    //         $check = $response->json();

    //         if (isset($check['details']['status']) && $check['message'] == 'success') {
    //             $transaction->update([
    //                 'status' => $check['details']['status'],
    //             ]);

    //             // Log::info('Transaction Updated: ' . $transaction->id . ' Status: ' . $check['details']['status']);
    //         } elseif (isset($check['details']['status']) && $check['message'] == 'failure') {
    //             if ($check['details']['status'] == 'Cancelled') {
    //                 $user = $transaction->user; // Assuming the Transaction model has a relationship with the User model

    //                 if ($user && $user->wallet) {
    //                     if ($transaction->failed_count != 1) {
    //                         $user->wallet->increment('current_balance', $transaction->amount);

    //                         // Log the wallet update
    //                         Log::info('Wallet Updated: User ID ' . $user->id . ' Amount: ' . $transaction->amount . 'Transaction ID: ' . $transaction->reference);

    //                         $transaction->update([
    //                             'failed_count' => 1,
    //                         ]);
    //                     }

    //                     $transaction->update([
    //                         'status' => $check['details']['status'],
    //                     ]);

    //                     $trans = [
    //                         'user_id' => $user->id,
    //                         'order_id' => Str::random(10),
    //                         'email' => $user->email,
    //                         'status' => 'success',
    //                         'amount' => $transaction->amount,
    //                         'type' => 'Failed Transaction',
    //                         'reference' => Str::random(10),
    //                         'customer' => $user->number,
    //                         'paid_at' => now(),
    //                     ];

    //                     $mailData = [
    //                         'amount' => $transaction->amount,
    //                         'reference' => $trans['reference'],
    //                     ];

    //                     Transaction::create($trans);
    //                     $whatsAppService->whatsApp($user->whatsappNumber, view('template.whatsapp.failed', compact('amount',))->render());
    //                     Mail::to($user->email)->send(new Mailer($mailData, 'template.failed', ' Failed Transaction'));

    //                     // Send Telegram message if the user has a telegram_id
    //                     if ($user && $user->telegram_id) {
    //                         $telegramMessage = view('template.telegram.failed', compact('amount'))->render();
    //                         Telegram::sendMessage([
    //                             'chat_id' => $user->telegram_id,
    //                             'text' => $telegramMessage,
    //                         ]);
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // }

    // public function handle()
    // {
    //     // $status = Transaction::where('status', 'pending')->get();
    //     $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];
    //     $transactions = Transaction::select('id', 'status', 'reference')->whereIn('type', $type)->where('status', 'Processing')->get();

    //     $token = env('MOBILENIG_API_KEY');
    //     $url = env('MOBILENIG_API_KEY_URL') . '/query';
    //     $authorization = "Bearer " . $token;
    //     $content_type = "application/json";

    //     // Loop through each transaction
    //     foreach ($transactions as $transaction) {
    //         $reference = $transaction->reference;
    //         $data = ["trans_id" => $reference];

    //         // Make the API request to check the status of the transaction
    //         $response = Http::withHeaders([
    //             'Authorization' => $authorization,
    //             'Content-Type' => $content_type
    //         ])->get($url, $data);

    //         // Parse the response
    //         $check = $response->json();

    //         // If the response indicates success and contains status details
    //         if (isset($check['details']['status']) && $check['message'] == 'success') {
    //             // Update the transaction status in the local database
    //             $transaction->update([
    //                 'status' => $check['details']['status'],
    //             ]);

    //             // Log the update
    //             // Log::info('Transaction Updated: ' . $transaction->id . ' Status: ' . $check['details']['status']);
    //         } elseif (isset($check['details']['status']) && $check['message'] == 'failure') {
    //             if ($check['details']['status'] == 'Cancelled') {
    //                 $user = $transaction->user; // Assuming the Transaction model has a relationship with the User model

    //                 if ($user && $user->wallet) {
    //                     $transaction->update([
    //                         'status' => $check['details']['status'],
    //                     ]);

    //                     // Decrement the current balance
    //                     $user->wallet->increment('current_balance', $transaction->amount);
    //                 }
    //             }
    //         }
    //         // elseif (isset($check['details']['status']) && $check['message'] == 'failure') {
    //         //     $users = User::with('wallet')->select('id', 'email', 'whatsappNumber', 'number', 'telegram_id')->get();
    //         //     // Update the transaction status in the local database
    //         //     $update = Transaction::where('reference', $reference)->update([
    //         //         'status' => $check['details']['status'],
    //         //     ]);

    //         //     if ($check['details']['status'] == 'Cancelled') {
    //         //         foreach ($users as $user) {
    //         //             if ($user->wallet) {
    //         //                 $transaction = Transaction::where('reference', $check['details']['reference'])->first();
    //         //                 // $wallet = $user->wallet;
    //         //                 // $wallet->increment('current_balance', $check['details']['amount']);
    //         //             }
    //         //             // $wallet = $user->wallet;
    //         //             // $wallet->increment('current_balance', $check['details']['amount']);
    //         //         }
    //         //     }
    //         // }
    //     }
    // }

    // public function handle()
    // {
    //     $type = [
    //         'Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up',
    //         '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up',
    //         'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'
    //     ];

    //     $token = env('MOBILENIG_API_KEY');
    //     $url = env('MOBILENIG_API_KEY_URL') . '/query';
    //     $authorization = "Bearer " . $token;
    //     $content_type = "application/json";

    //     // Process transactions in chunks
    //     Transaction::select('id', 'status', 'reference')
    //         ->whereIn('type', $type)
    //         ->where('status', 'Processing')
    //         ->chunk(100, function ($transactions) use ($url, $authorization, $content_type) {
    //             foreach ($transactions as $transaction) {
    //                 $reference = $transaction->reference;
    //                 $data = ["trans_id" => $reference];

    //                 // Make the API request to check the status of the transaction
    //                 $response = Http::withHeaders([
    //                     'Authorization' => $authorization,
    //                     'Content-Type' => $content_type
    //                 ])->get($url, $data);

    //                 // Parse the response
    //                 $check = $response->json();

    //                 // If the response indicates success and contains status details
    //                 if (isset($check['details']['status'])) {
    //                     // Update the transaction status in the local database
    //                     $newStatus = $check['details']['status'];
    //                     Transaction::where('reference', $reference)->update(['status' => $newStatus]);

    //                     // Log the update
    //                     // Log::info('Transaction Updated: ' . $transaction->id . ' Status: ' . $newStatus);
    //                 }
    //             }
    //         });
    // }
}
