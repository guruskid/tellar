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
    // public function handle()
    // {
    //     $data = Dataprice::select('id', 'productCode', 'requestType', 'originalPrice', 'service_id', 'price', 'agentPrice')->get();

    //     $token = config('services.mobilenig.public_key');
    //     $url = config('services.mobilenig.base_url') . '/packages';
    //     $authorization = "Bearer " . $token;
    //     $content_type = "application/json";

    //     foreach ($data as $item) {
    //         $requestData = [
    //             "service_id" => $item->service_id,
    //             "requestType" => $item->requestType,
    //         ];

    //         $response = Http::withHeaders([
    //             'Authorization' => $authorization,
    //             'Content-Type' => $content_type
    //         ])->withoutVerifying()->post($url, $requestData);

    //         // Handle the response for each item
    //         $check = $response->json();
    //         // Log::info($check);

    //         // Check if the response is successful
    //         if ($check['message'] == 'success') {
    //             foreach ($check['details'] as $detail) {
    //                 // Find the corresponding item in $data
    //                 $dataItem = $data->where('productCode', $detail['productCode'])->first();

    //                 // Check if the price has changed
    //                 if ($dataItem && $dataItem->originalPrice != $detail['price']) {
    //                     // Update the price in the database

    //                     // Update original price
    //                     $dataItem->update(['originalPrice' => $detail['price']]);

    //                     // Calculate and update the new price
    //                     $newPrice = $detail['price'];
    //                     $newPrice += floor($newPrice * 0.035);
    //                     $dataItem->update(['price' => $newPrice]);

    //                     // Calculate and update the new agent price
    //                     $newAgentPrice = $detail['price'];
    //                     $newAgentPrice += floor($newAgentPrice * 0.029);
    //                     $dataItem->update(['agentPrice' => $newAgentPrice]);


    //                     // Log the update
    //                     // Log::info("Data price for " . $detail['productCode'] . " has been updated to " . $detail['price']);
    //                 }
    //             }
    //         }
    //     }
    // }

    public function handle()
    {
        // Fetch all data from the database
        $data = Dataprice::select('id', 'service_id', 'productCode', 'originalPrice', 'price', 'agentPrice')->get();

        // Simulate the external data response
        $response = getDataPlans(); // Replace this with your actual API call

        // Check if the response contains the required data
        if (isset($response['MOBILE_NETWORK']) && is_array($response['MOBILE_NETWORK'])) {
            foreach ($response['MOBILE_NETWORK'] as $networkId => $networkData) {
                foreach ($networkData as $details) {
                    $id = $details['ID']; // Mobile Network ID
                    $products = $details['PRODUCT'];

                    foreach ($products as $product) {
                        $productCode = $product['PRODUCT_ID'];
                        $price = $product['PRODUCT_AMOUNT'];

                        if ($productCode && $price) {
                            // Find the corresponding item in the database using service_id and productCode
                            $dataItem = $data->where('service_id', $id)
                                ->where('productCode', $productCode)
                                ->first();

                            // Check if the price has changed
                            if ($dataItem && $dataItem->originalPrice != $price) {
                                // Update the price in the database

                                // Update original price
                                $dataItem->update(['originalPrice' => $price]);

                                // Calculate and update the new price
                                $newPrice = $price;
                                $newPrice += floor($newPrice * 0.055);
                                $dataItem->update(['price' => $newPrice]);

                                // Calculate and update the new agent price
                                $newAgentPrice = $price;
                                $newAgentPrice += floor($newAgentPrice * 0.050);
                                $dataItem->update(['agentPrice' => $newAgentPrice]);
                            }
                        }
                    }
                }
            }
        } else {
            // Handle invalid response structure
            Log::error('Invalid response structure', ['response' => $response]);
            // return ['error' => 'Invalid response structure'];
        }
    }
}
