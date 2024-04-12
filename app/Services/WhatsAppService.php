<?php

// app/Services/WhatsAppService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function whatsApp($number, $message)
    {
        // Replace these values with your actual data
        $apiKey = "vyouLfqV0Qdxp3roikwBjE16Zspjgj";
        $sender = '2348075916719';
        $number = $number; // Ensure this is the correct recipient number

        $url = "http://send.tellar.ng/send-message";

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
                Log::info('WhatsApp message sent successfully: ' . json_encode($responseData));
                // Process $responseData here
            } else {
                // Failure
                $errorCode = $response->status();
                $errorMessage = $response->body();
                Log::error("Failed to send WhatsApp message. Error code: $errorCode, Error message: $errorMessage");
                // Handle error
            }
        } catch (\Exception $e) {
            Log::error("Exception occurred while sending WhatsApp message: " . $e->getMessage());
            // Handle exception
        }
    }
}
