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
