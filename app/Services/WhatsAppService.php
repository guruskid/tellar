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
    //     $apiKey = config('services.whatsapp.api_key');
    //     $sender = config('services.whatsapp.sender');
    //     $number = $number; // Ensure this is the correct recipient number

    //     $url = config('services.whatsapp.api_url');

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
        $apiKey = config('services.whatsapp.api_key');
        $sender = config('services.whatsapp.sender');
        $url = config('services.whatsapp.api_url');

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
                    // Log::info("WhatsApp message sent successfully" . json_encode($responseData));
                    // Process $responseData here
                } else {
                    // Failure
                    $errorCode = $response->status();
                    $errorMessage = $response->body();
                    Log::error("Failed to send WhatsApp message. Error code: $errorCode, Error message: $errorMessage");
                    // Handle error
                }
            } catch (\Exception $e) {
                Log::error("Exception occurred while sending WhatsApp message" . $e->getMessage());
                // Handle exception
            }
        }
    }

    public function sendOne($number, string $message): bool
    {
        $apiKey = config('services.whatsapp.api_key');
        $sender = config('services.whatsapp.sender');
        $url = config('services.whatsapp.api_url');

        if (! is_array($number)) {
            $number = [$number];
        }

        foreach ($number as $target) {
            try {
                $response = \Illuminate\Support\Facades\Http::post($url, [
                    'api_key' => $apiKey,
                    'sender' => $sender,
                    'number' => $target,
                    'message' => $message,
                ]);

                if (! $response->successful()) {
                    \Illuminate\Support\Facades\Log::error('Failed to send WhatsApp message', [
                        'number' => $target,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);

                    return false;
                }
            } catch (\Throwable $exception) {
                \Illuminate\Support\Facades\Log::error('Exception while sending WhatsApp message', [
                    'number' => $target,
                    'message' => $exception->getMessage(),
                ]);

                return false;
            }
        }

        return true;
    }
}
