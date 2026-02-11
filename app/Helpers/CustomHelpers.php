<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

if (!function_exists('redirectToPayment')) {
    function redirectToPayment($amount, $email, $metadata = [])
    {
        $url = env('PAYSTACK_PAYMENT_URL', 'https://api.paystack.co') . '/transaction/initialize';
        $total = ($amount > 1000) ? ($amount + 100) : ($amount * 1.015);

        $data = [
            'amount' => intval($total * 100),
            'email' => $email,
            'currency' => 'NGN',
            'metadata' => $metadata,
            'callback_url' => env('APP_URL') . '/payment/check',
            // 'callback_url' => url('/api/paystack/callback'),
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
                'Content-Type' => 'application/json',
            ])->post($url, $data);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['data']['authorization_url'])) {
                $paymentUrl = $responseData['data']['authorization_url'];

                if (request()->expectsJson() || request()->is('api/*')) {
                    // ✅ API request
                    return $paymentUrl;
                } else {
                    // 🌐 Web request
                    return redirect()->away($paymentUrl);
                }
            }

            // Log::error('Paystack initialization failed', ['response' => $responseData]);
            return response()->json([
                'success' => false,
                'message' => 'Unable to initialize payment',
            ], 400);
        } catch (\Exception $e) {
            // Log::error('Paystack API exception', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed',
            ], 500);
        }
    }
}

if (!function_exists('verifyPaystackPayment')) {
    function verifyPaystackPayment(string $reference)
    {
        if (!$reference) {
            return [
                'status' => false,
                'message' => 'No transaction reference found.'
            ];
        }

        $url = env('PAYSTACK_PAYMENT_URL', 'https://api.paystack.co') . '/transaction/verify/' . $reference;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('PAYSTACK_SECRET_KEY'),
            'Cache-Control' => 'no-cache',
        ])->get($url);

        $data = $response->json();

        if ($response->successful() && isset($data['data'])) {
            $status = $data['data']['status'];

            if ($status === 'success') {
                // Log::info('✅ Paystack Payment Success:', $data);
                return [
                    'status' => true,
                    'message' => 'Payment verified successfully!',
                    'data' => $data['data'],
                ];
            }

            return [
                'status' => false,
                'message' => 'Payment failed or incomplete.',
                'data' => $data['data'],
            ];
        }

        // Log::error('❌ Paystack verification failed:', ['response' => $response->body()]);

        return [
            'status' => false,
            'message' => 'Unable to verify payment.',
            'error' => $data['message'] ?? 'Unknown error.',
        ];
    }
}


if (!function_exists('dataArtime')) {
    function dataArtime($dataField, $dataValue, $originalAmount, $service_id, $requestType)
    {
        $url = env('MOBILENIG_API_KEY_URL') . 'services/';
        $token = env('MOBILENIG_API_KEY');
        $authorization = "Bearer " . $token;
        $content_type = "application/json";
        $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdHis');

        $data = [
            "service_id" => $service_id,
            "trans_id" => $transcriptId,
            "service_type" => $requestType,
            $dataField => $dataValue,
            "amount" => $originalAmount,
        ];

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $content_type
        ])->post($url, $data);

        return $response->json();
    }
}
if (!function_exists('airtimeBalance')) {
    function airtimeBalance()
    {
        $url = env('MOBILENIG_API_KEY_URL') . 'control/balance';
        $token = env('MOBILENIG_API_PUBLIC_KEY');
        $authorization = "Bearer " . $token;
        $content_type = "application/json";

        $response = Http::withHeaders([
            'Authorization' => $authorization,
            'Content-Type' => $content_type
        ])->get($url);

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

        try {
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
            ])->timeout(30)->post($url, $requestData);

            return $response->json();
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return ['error' => 'HTTP request failed: ' . $e->getMessage()];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return ['error' => 'Connection error: ' . $e->getMessage()];
        } catch (\Exception $e) {
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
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

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(30)->get($url, [
                'UserID' => env('CLUBKONNECT_USER_ID'),
            ]);

            // Check if response is valid JSON
            $data = $response->json();

            if (!$data) {
                throw new \Exception('Invalid JSON response received');
            }

            return $data;
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return ['error' => 'HTTP request failed: ' . $e->getMessage()];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return ['error' => 'Connection error: ' . $e->getMessage()];
        } catch (\Exception $e) {
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
    }
}
if (!function_exists('getdata')) {
    function getdata($datanetwork, $dataplan, $datanumber)
    {
        $url = env('CLUBKONNECT_URL') . '/APIDatabundleV1.asp';
        $transcriptId = Carbon::now()->timezone('Africa/Lagos')->format('YmdHis');

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(30)->get($url, [
                'UserID' => env('CLUBKONNECT_USER_ID'),
                'APIKey' => env('CLUBKONNECT_API_KEY'),
                'MobileNetwork' => $datanetwork,
                'DataPlan' => $dataplan,
                'MobileNumber' => $datanumber,
                'RequestID' => $transcriptId,
                'CallBackURL' => env('APP_URL') . '/club/webhook',
            ]);

            // Check if response is valid JSON
            $data = $response->json();

            if (!$data) {
                throw new \Exception('Invalid JSON response received');
            }

            return $data;
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return ['error' => 'HTTP request failed: ' . $e->getMessage()];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return ['error' => 'Connection error: ' . $e->getMessage()];
        } catch (\Exception $e) {
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
    }
}

if (!function_exists('getDataStatus')) {

    function getDataStatus()
    {
        $url = env('CLUBKONNECT_URL') . '/APIQueryV1.asp';

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(30) // Set a timeout limit (30 seconds)
                ->get($url, [
                    'UserID' => env('CLUBKONNECT_USER_ID'),
                    'APIKey' => env('CLUBKONNECT_API_KEY'),
                    'OrderID' => '6674457003',
                ]);

            // If response is successful, return JSON
            if ($response->successful()) {
                return $response->json();
            } else {
                return ['error' => 'API request failed with status ' . $response->status()];
            }
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return ['error' => 'cURL error: ' . $e->getMessage()];
        } catch (\Exception $e) {
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
    }
}

if (!function_exists('gtBank')) {
    function gtBank($amount, $email, $metadata)
    {
        $transcriptId = Str::random(10);
        $apiUrl = env('SQUAD_API_URL') . "/transaction/initiate";
        // $totalAmount = $amount * 1.01;

        $apiData = [
            'email' => $email,
            'amount' => intval($amount * 100),
            'currency' => 'NGN',
            'initiate_type' => 'inline',
            'transaction_ref' => $transcriptId,
            'payment_channels' => ['card', 'bank', 'ussd', 'transfer'],
            'metadata' => [
                'extra' => $metadata
            ],
            'pass_charge' => true,
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('SQUAD_SECRET_KEY'),
            'Content-Type' => 'application/json',
        ])->post($apiUrl, $apiData);

        if ($response->successful()) {
            $responseData = $response->json();
            return $responseData['data']['checkout_url'] ?? null;
        } else {
            Log::error('API request failed: ' . $response->body());
            return null;
        }
    }
}
if (!function_exists('gtBankRefund')) {
    function gtBankRefund($gateref, $ref, $amount)
    {
        $apiUrl = env('SQUAD_API_URL') . "/transaction/refund";

        $apiData = [
            'gateway_transaction_ref' => $gateref,
            'transaction_ref' => $ref,
            'refund_type' => 'Partial',
            'reason_for_refund' => 'Service Down',
            'refund_amount' => $amount,
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('SQUAD_SECRET_KEY'),
            'Content-Type' => 'application/json',
        ])->post($apiUrl, $apiData);

        if ($response->successful()) {
            return $response->json();
        } else {
            Log::error('API request failed: ' . $response->body());
            return null;
        }
    }
}

if (!function_exists('gtBankTransaction')) {
    function gtBankTransaction($gateref)
    {
        $apiUrl = env('SQUAD_API_URL') . "/transaction/verify/" . $gateref;

        $apiData = [
            'transaction_ref' => $gateref,
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('SQUAD_SECRET_KEY'),
            'Content-Type' => 'application/json',
        ])->get($apiUrl);

        if ($response->successful()) {
            return $response->json();
        } else {
            Log::error('API request failed: ' . $response->body());
            return null;
        }
    }
}

if (!function_exists('getSim')) {
    function getSim()
    {
        $url = env('SIMHARDWARE_API_URL') . '/api/get_port_info';

        $params = [
            'info_type' => 'type,imei,imsi,number,reg,signal', // Must be comma-separated string, not array
            'port' => '' // Also as string
        ];

        $fullUrl = $url . '?' . http_build_query($params);

        $username = env('SIMHARDWARE_USERNAME');
        $password = env('SIMHARDWARE_PASSWORD');

        try {
            $response = Http::withOptions([
                'curl' => [
                    CURLOPT_HTTPAUTH => CURLAUTH_DIGEST,
                    CURLOPT_USERPWD => "$username:$password",
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => false,
                ]
            ])
                ->get($fullUrl);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'error' => 'API request failed',
                'status' => $response->status(),
                'body' => $response->body()
            ];
        } catch (\Exception $e) {
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
    }
}

if (!function_exists('sendUssd')) {
    function sendUssd($text, $ports)
    {
        $url = env('SIMHARDWARE_API_URL') . '/api/send_ussd';

        $payload = [
            'text' => $text,
            'port' => is_array($ports) ? $ports : [$ports],
            'command' => 'send'
        ];

        $username = env('SIMHARDWARE_USERNAME'); // e.g., tellar
        $password = env('SIMHARDWARE_PASSWORD'); // e.g., admin@2025

        try {
            $response = Http::withOptions([
                'curl' => [
                    CURLOPT_HTTPAUTH => CURLAUTH_ANY, // allow any method
                    CURLOPT_USERPWD => "$username:$password",
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => false,
                ]
            ])
                ->withHeaders([
                    'Content-Type' => 'application/json'
                ])
                ->post($url, $payload);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'error' => 'API request failed',
                'status' => $response->status(),
                'body' => $response->body()
            ];
        } catch (\Exception $e) {
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
    }
}


if (!function_exists('getUssdReply')) {
    function getUssdReply($port)
    {
        $url = env('SIMHARDWARE_API_URL') . '/api/query_ussd_reply';

        $username = env('SIMHARDWARE_USERNAME');
        $password = env('SIMHARDWARE_PASSWORD');

        try {
            $response = Http::withOptions([
                'curl' => [
                    CURLOPT_HTTPAUTH => CURLAUTH_DIGEST,
                    CURLOPT_USERPWD => "$username:$password",
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => false,
                ]
            ])->get($url, [
                'port' => $port
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'error' => 'API request failed',
                'status' => $response->status(),
                'body' => $response->body()
            ];
        } catch (\Exception $e) {
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
    }
}


if (!function_exists('endUssdSession')) {
    function endUssdSession($ports)
    {
        $url = env('SIMHARDWARE_API_URL') . '/api/send_ussd';

        $payload = [
            'text' => '',
            'port' => is_array($ports) ? $ports : [$ports],
            'command' => 'cancel'
        ];

        $username = env('SIMHARDWARE_USERNAME'); // e.g., tellar
        $password = env('SIMHARDWARE_PASSWORD'); // e.g., admin@2025

        try {
            $response = Http::withOptions([
                'curl' => [
                    CURLOPT_HTTPAUTH => CURLAUTH_ANY,
                    CURLOPT_USERPWD => "$username:$password",
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => false,
                ]
            ])
                ->withHeaders([
                    'Content-Type' => 'application/json'
                ])
                ->post($url, $payload);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'error' => 'API request failed',
                'status' => $response->status(),
                'body' => $response->body()
            ];
        } catch (\Exception $e) {
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
    }
}



// End of Sim Hardware


if (!function_exists('verifyPaystackPayment')) {
    function verifyPaystackPayment($reference)
    {
        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get(env('PAYSTACK_PAYMENT_URL') . '/transaction/verify/' . $reference);

        if ($response->successful()) {
            return $response->json();
        } else {
            // Log the HTTP error
            Log::error('Paystack API error:', ['response' => $response->body()]);
            return response('Payment verification failed.', 500);
        }
    }
}


// whatsapp send
if (!function_exists('sendWhatsAppMessage')) {
    function sendWhatsAppMessage($to, $message)
    {
        $url = "https://graph.facebook.com/" . env('WHATSAPP_API_VERSION') . "/" . env('WHATSAPP_PHONE_NUMBER_ID') . "/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => [
                'body' => $message
            ]
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('WHATSAPP_ACCESS_TOKEN'),
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('WhatsApp API error', ['response' => $response->body()]);
                return ['error' => 'WhatsApp API error', 'response' => $response->body()];
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp API Exception', ['message' => $e->getMessage()]);
            return ['error' => 'Unexpected error: ' . $e->getMessage()];
        }
    }
}
