<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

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
        // $status = Transaction::where('status', 'pending')->get();
        $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up'];
        $transactions = Transaction::select('id', 'status', 'reference')->whereIn('type', $type)->where('status', 'Processing')->get();

        $token = env('MOBILENIG_API_KEY');
        $url = env('MOBILENIG_API_KEY_URL') . '/query';
        $authorization = "Bearer " . $token;
        $content_type = "application/json";

        // Loop through each transaction
        foreach ($transactions as $transaction) {
            $reference = $transaction->reference;
            $data = ["trans_id" => $reference];

            // Make the API request to check the status of the transaction
            $response = Http::withHeaders([
                'Authorization' => $authorization,
                'Content-Type' => $content_type
            ])->get($url, $data);

            // Parse the response
            $check = $response->json();

            // If the response indicates success and contains status details
            if (isset($check['details']['status']) && $check['message'] == 'success') {
                // Update the transaction status in the local database
                $update = Transaction::where('reference', $reference)->update([
                    'status' => $check['details']['status'],
                ]);

                // Log the update
                // Log::info('Transaction Updated: ' . $transaction->id . ' Status: ' . $check['details']['status']);
            } elseif (isset($check['details']['status']) && $check['message'] == 'failure') {
                // Update the transaction status in the local database
                $update = Transaction::where('reference', $reference)->update([
                    'status' => $check['details']['status'],
                ]);
            }
        }
    }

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
