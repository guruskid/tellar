<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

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
        ])->withoutVerifying()->post($url, $data);

        return $response->json();
    }
}

// if (!function_exists('electricity')) {
//     function electricity($service_id, $meternumber, $electricamount, $electricemail, $meterMobileNumber, $referenceId, $customerDetails)
//     {
//         $token = env('MOBILENIG_API_KEY');
//         $url = env('MOBILENIG_API_KEY_URL');
//         $authorization = "Bearer " . $token;
//         $content_type = "application/json";
//         $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdHis');

//         $data = [
//             "service_id" => $service_id,
//             "trans_id" => $transcriptId,
//             'customerNumber' => $meternumber,
//             "amount" => $electricamount,
//             "customerEmail" => $electricemail,
//             "customerPhone" => $meterMobileNumber,
//             "referenceId" => $referenceId,
//             "customerDetails" => $customerDetails,
//         ];

//         $response = Http::withHeaders([
//             'Authorization' => $authorization,
//             'Content-Type' => $content_type
//         ])->post($url, $data);

//         return $response->json();
//     }
// }

// if (!function_exists('electricity_vent')) {
//     function electricity_vent($id, $meternumber)
//     {
//         $token = env('MOBILENIG_API_PUBLIC_KEY');
//         $url = env('MOBILENIG_API_KEY_URL') . 'proxy';
//         $authorization = "Bearer " . $token;
//         $content_type = "application/json";

//         $data = [
//             // "service_id" => 'ADB',
//             "service_id" => $id,
//             "customerAccountId" => $meternumber,
//         ];

//         $response = Http::withHeaders([
//             'Authorization' => $authorization,
//             'Content-Type' => $content_type
//         ])->post($url, $data);

//         return $response->json();
//     }
// }

if (!function_exists('getelect')) {
    function getelect($meternumber, $serviceID)
    {

        $url = env('VT_PASS_URL') . '/api/merchant-verify';

        $requestData = [
            'billersCode' => $meternumber,
            'serviceID' => $serviceID,
            'type' => 'prepaid',
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'api-key' => env('VT_PASS_API_KEY'),
            'secret-key' => env('VT_PASS_SECRET_KEY'),
        ])->post($url, $requestData);

        return $response->json();
    }
}

if (!function_exists('payelect')) {
    function payelect($serviceID, $meternumber, $amount, $phone)
    {
        $url = env('VT_PASS_URL') . '/api/pay';
        $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdH') . '_tellar_' . Str::random(5);

        $requestData = [
            'request_id' => $transcriptId,
            'serviceID' => $serviceID,
            'billersCode' => $meternumber,
            'variation_code' => 'prepaid',
            'amount' => $amount,
            'phone' => $phone,
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'api-key' => env('VT_PASS_API_KEY'),
            'secret-key' => env('VT_PASS_SECRET_KEY'),
        ])->post($url, $requestData);

        return $response->json();
    }
}

// VtPass Balance
if (!function_exists('getBalance')) {
    function getBalance()
    {
        $url = env('VT_PASS_URL') . '/api/balance';

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'api-key' => env('VT_PASS_API_KEY'),
            'public-key' => env('VT_PASS_PUBLIC_KEY'),
        ])->get($url);

        return $response->json();
    }
}

if (!function_exists('refundUser')) {
    function refundUser($trans)
    {
        $url = "https://api.paystack.co/refund"; // Paystack refund URL
        $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
        $contentType = "application/json";

        $data = [
            'transaction' => $trans // Replace with dynamic transaction ID if needed
        ];

        // Make the POST request using Laravel's Http client
        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $contentType,
        ])->post($url, $data);
        return $response->json();
    }
}

if (!function_exists('getDataPlans')) {
    function getDataPlans()
    {
        $url = env('CLUBKONNECT_URL') . '/APIDatabundlePlansV2.asp';

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->get($url, [
            'UserID' => env('CLUBKONNECT_USER_ID'), // Replace with your actual UserID or ensure it's in the .env file
        ]);

        return $response->json();
    }
}
if (!function_exists('getdata')) {
    function getdata($datanetwork, $dataplan, $datanumber)
    {
        $url = env('CLUBKONNECT_URL') . '/APIDatabundleV1.asp';
        $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdHis');
        // $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdH') . '_tellar_' . Str::random(5);

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->get($url, [
            'UserID' => env('CLUBKONNECT_USER_ID'), // Replace with your actual UserID or ensure it's in the .env file
            'APIKey' => env('CLUBKONNECT_API_KEY'), // Replace with your actual APIKey or ensure it's in the .env file
            'MobileNetwork' => $datanetwork,
            'DataPlan' => $dataplan,
            'MobileNumber' => $datanumber,
            'RequestID' => $transcriptId,
            'CallBackURL' => env('APP_URL') . '/club/webhook',
        ]);

        // Log the response for debugging
        // Log::info('Data Plans Response:', [
        //     'status' => $response->status(),
        //     'body' => $response->body(),
        // ]);


        return $response->json();

        // // Handle failed request
        // return [
        //     'error' => true,
        //     'status' => $response->status(),
        //     'message' => 'Request failed',
        //     'details' => $response->body(),
        // ];
    }
}

if (!function_exists('getDataStatus')) {
    function getDataStatus()
    {
        $url = env('CLUBKONNECT_URL') . '/APIQueryV1.asp';

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->get($url, [
            'UserID' => env('CLUBKONNECT_USER_ID'), // Replace with your actual UserID or ensure it's in the .env file
            'APIKey' => env('CLUBKONNECT_API_KEY'), // Replace with your actual UserID or ensure it's in the .env file
            'OrderID' => '6664202354', // Replace with your actual UserID or ensure it's in the .env file
        ]);

        return $response->json();
    }
}
