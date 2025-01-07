<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Dataprice;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class UpdateDataPrice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-data-price';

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
        $data = Dataprice::select('id', 'productCode', 'requestType', 'originalPrice', 'service_id', 'price', 'agentPrice')->get();

        $token = env('MOBILENIG_API_PUBLIC_KEY');
        $url = env('MOBILENIG_API_KEY_URL') . '/packages';
        $authorization = "Bearer " . $token;
        $content_type = "application/json";

        foreach ($data as $item) {
            $requestData = [
                "service_id" => $item->service_id,
                "requestType" => $item->requestType,
            ];

            $response = Http::withHeaders([
                'Authorization' => $authorization,
                'Content-Type' => $content_type
            ])->withoutVerifying()->post($url, $requestData);

            // Handle the response for each item
            $check = $response->json();
            // Log::info($check);

            // Check if the response is successful
            if ($check['message'] == 'success') {
                foreach ($check['details'] as $detail) {
                    // Find the corresponding item in $data
                    $dataItem = $data->where('productCode', $detail['productCode'])->first();

                    // Check if the price has changed
                    if ($dataItem && $dataItem->originalPrice != $detail['price']) {
                        // Update the price in the database

                        // Update original price
                        $dataItem->update(['originalPrice' => $detail['price']]);

                        // Calculate and update the new price
                        $newPrice = $detail['price'];
                        $newPrice += floor($newPrice * 0.035);
                        $dataItem->update(['price' => $newPrice]);

                        // Calculate and update the new agent price
                        $newAgentPrice = $detail['price'];
                        $newAgentPrice += floor($newAgentPrice * 0.029);
                        $dataItem->update(['agentPrice' => $newAgentPrice]);


                        // Log the update
                        // Log::info("Data price for " . $detail['productCode'] . " has been updated to " . $detail['price']);
                    }
                }
            }
        }
    }
}
