<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

if (!function_exists('dataArtime')) {
    function dataArtime($dataField, $dataValue, $dataNetwork, $originalAmount, $service_id, $requestType)
    {
        $token = env('MOBILENIG_API_KEY');
        $url = env('MOBILENIG_API_KEY_URL');
        $authorization = "Bearer " . $token;
        $content_type = "application/json";
        $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdHis');

        $data = [
            "service_id" => $service_id,
            "service_type" => $requestType,
            $dataField => $dataValue,
            "trans_id" => $transcriptId,
            "code" => $dataNetwork,
            "amount" => $originalAmount,
        ];

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $content_type
        ])->post($url, $data);

        return $response->json();
    }
}

if (!function_exists('electricity')) {
    function electricity($service_id, $meternumber, $electricamount, $electricemail, $meterMobileNumber, $referenceId, $customerDetails)
    {
        $token = env('MOBILENIG_API_KEY');
        $url = env('MOBILENIG_API_KEY_URL');
        $authorization = "Bearer " . $token;
        $content_type = "application/json";
        $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdHis');

        $data = [
            "service_id" => $service_id,
            "trans_id" => $transcriptId,
            'customerNumber' => $meternumber,
            "amount" => $electricamount,
            "customerEmail" => $electricemail,
            "customerPhone" => $meterMobileNumber,
            "referenceId" => $referenceId,
            "customerDetails" => $customerDetails,
        ];

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $content_type
        ])->post($url, $data);

        return $response->json();
    }
}

if (!function_exists('electricity_vent')) {
    function electricity_vent($id, $meternumber)
    {
        $token = env('MOBILENIG_API_PUBLIC_KEY');
        $url = env('MOBILENIG_API_KEY_URL') . 'proxy';
        $authorization = "Bearer " . $token;
        $content_type = "application/json";

        $data = [
            // "service_id" => 'ADB',
            "service_id" => $id,
            "customerAccountId" => $meternumber,
        ];

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $content_type
        ])->post($url, $data);

        return $response->json();
    }
}
