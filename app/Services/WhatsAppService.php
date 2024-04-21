<?php

// app/Services/WhatsAppService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    // public function whatsApp($number, $message)
    // {
    //     // Replace these values with your actual data
    //     $apiKey = env('WHATSAPP_API_KEY');
    //     $sender = env('WHATSAPP_API_SENDER');
    //     $number = $number; // Ensure this is the correct recipient number

    //     $url = env('WHATSAPP_API_URL');

    //     try {
    //         $response = Http::post($url, [
    //             "api_key" => $apiKey,
    //             "sender" => $sender,
    //             "number" => $number,
    //             "message" => $message
    //         ]);

    //         // Handle response
    //         if ($response->successful()) {
    //             // Success
    //             $responseData = $response->json();
    //             Log::info('WhatsApp message sent successfully: ' . json_encode($responseData));
    //             // Process $responseData here
    //         } else {
    //             // Failure
    //             $errorCode = $response->status();
    //             $errorMessage = $response->body();
    //             Log::error("Failed to send WhatsApp message. Error code: $errorCode, Error message: $errorMessage");
    //             // Handle error
    //         }
    //     } catch (\Exception $e) {
    //         Log::error("Exception occurred while sending WhatsApp message: " . $e->getMessage());
    //         // Handle exception
    //     }
    // }


    public function whatsApp($numbers, $message)
    {
        // Replace these values with your actual data
        $apiKey = env('WHATSAPP_API_KEY');
        $sender = env('WHATSAPP_API_SENDER');
        $url = env('WHATSAPP_API_URL');

        // If $numbers is not an array, convert it to an array
        if (!is_array($numbers)) {
            $numbers = [$numbers];
        }

        foreach ($numbers as $number) {
            try {
                $response = Http::post($url, [
                    "api_key" => $apiKey,
                    "sender" => $sender,
                    "number" => $number,
                    "message" => $message
                ]);

                // Handle response
                if ($response->successful()) {
                    // Success
                    $responseData = $response->json();
                    Log::info("WhatsApp message sent successfully to $number: " . json_encode($responseData));
                    // Process $responseData here
                } else {
                    // Failure
                    $errorCode = $response->status();
                    $errorMessage = $response->body();
                    Log::error("Failed to send WhatsApp message to $number. Error code: $errorCode, Error message: $errorMessage");
                    // Handle error
                }
            } catch (\Exception $e) {
                Log::error("Exception occurred while sending WhatsApp message to $number: " . $e->getMessage());
                // Handle exception
            }
        }
    }
}
