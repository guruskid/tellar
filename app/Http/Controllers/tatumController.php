<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Custodial;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class tatumController extends Controller
{
    // public function getTatumWalletData($endpoint)
    // {
    //     $url = config('services.tatum.url') . $endpoint;

    //     try {
    //         $response = Http::withHeaders([
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Accept' => 'application/json',
    //         ])->get($url);

    //         // Check if the response is successful
    //         if ($response->successful()) {
    //             return $response->json();
    //         } else {
    //             // Handle the error accordingly
    //             return 'HTTP Error: ' . $response->status() . ' - ' . $response->body();
    //         }
    //     } catch (\Exception $e) {
    //         // Handle exceptions
    //         return 'Exception: ' . $e->getMessage();
    //     }
    // }

    // public function BTCaddress()
    // {
    //     // Fetch Bitcoin wallet data
    //     $bitcoinWalletData = $this->getTatumWalletData("/bitcoin/wallet");
    //     // dd($bitcoinWalletData);
    //     // Fetch Ethereum wallet data
    //     $ethereumWalletData = $this->getTatumWalletData("/ethereum/wallet");

    //     // $tetherWalletData = $this->getTatumWalletData("/ethereum/wallet");
    //     $tetherWalletData = $this->getTatumWalletData("/tron/wallet");

    //     $binanceWalletData = $this->getTatumWalletData("/bnb/account");
    //     // $binanceWalletData = $this->getTatumWalletData("/bsc/wallet");

    //     Custodial::create([
    //         'btc_xpub' => $bitcoinWalletData['xpub'],
    //         'btc_mnemonic' => $bitcoinWalletData['mnemonic'],
    //         'eth_xpub' => $ethereumWalletData['xpub'],
    //         'eth_mnemonic' => $ethereumWalletData['mnemonic'],
    //         'usdt_xpub' => $tetherWalletData['xpub'],
    //         'usdt_mnemonic' => $tetherWalletData['mnemonic'],
    //         'bnb_address' => $binanceWalletData['address'],
    //         'bnb_privateKey' => $binanceWalletData['privateKey'],
    //     ]);

    //     // dd(['bitcoinWalletData' => $bitcoinWalletData, 'ethereumWalletData' => $ethereumWalletData, 'binanceWalletData' => $binanceWalletData]);
    //     dd(['bitcoinWalletData' => $bitcoinWalletData, 'ethereumWalletData' => $ethereumWalletData, 'tetherWalletData' => $tetherWalletData, 'binanceWalletData' => $binanceWalletData]);

    //     // Print both responses for debugging
    //     // dd(['bitcoinWalletData' => $bitcoinWalletData, 'ethereumWalletData' => $ethereumWalletData]);
    // }

    // public function BTCAccount($endpoint, $xpup, $currency)
    // public function BTCAccount($currency, $xpub, $user)
    // {
    //     $url = config('services.tatum.url') . '/ledger/account';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'currency' => $currency,
    //             'xpub' => $xpub,
    //             'customer' => [
    //                 'externalId' => $user,
    //                 'customerCountry' => 'NG',
    //                 'providerCountry' => 'NG'
    //             ],
    //             'accountingCurrency' => 'NGN',
    //             'type' => 'CASH'
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }
    // public function BTCAdmin()
    // {
    //     $url = config('services.tatum.url') . '/ledger/account';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'currency' => 'BTC',
    //             'xpub' => 'tpubDE92TaCqKT65Z5Nr54hxu5EwJRYEFHntNSVmMu3zDiSFiJyvGDTztUBHZKKrPYkbauLayoUN8vECfbfkjrS2Axrahqr9doexQ1Zqn8DDa5d',
    //             'customer' => [
    //                 'externalId' => 'Administrator',
    //                 'customerCountry' => 'NG',
    //                 'providerCountry' => 'NG'
    //             ],
    //             'accountingCurrency' => 'NGN',
    //             'type' => 'CASH'
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }

    // public function address()
    // {
    //     // Fetch the xpubs from the Custodial table
    //     $custodial = Custodial::first();

    //     // Extract xpubs for each currency
    //     // $btcXpub = $custodial->btc_xpub;
    //     // $ethXpub = $custodial->eth_xpub;
    //     // $usdtXpub = $custodial->usdt_xpub;
    //     // $bnbXpub = $custodial->bnb_address;
    //     $externalId = 'bright';

    //     // Call the BTCAccount method with the respective xpub and currency
    //     $BTC = $this->BTCAccount('BTC', $custodial->btc_xpub, $externalId);
    //     $ETH = $this->BTCAccount('ETH', $custodial->eth_xpub, $externalId);
    //     // $USDT = $this->BTCAccount('USDT', $custodial->usdt_xpub, $externalId);
    //     $BNB = $this->BTCAccount('BNB', $custodial->bnb_address, $externalId);


    //     // $BTC = $this->BTCAccount("/ledger/account", $btcXpub, "BTC");
    //     // $ETH = $this->BTCAccount("/ledger/account", $ethXpub, "ETH");
    //     // $USDT = $this->BTCAccount("/ledger/account", $usdtXpub, "USDT");
    //     // $BNB = $this->BTCAccount("/ledger/account", $bnbXpub, "BNB");

    //     // Dump the results
    //     // dd($BNB);
    //     // dd(['BTC' => $BTC, 'ETH' => $ETH, 'USDT' => $USDT, 'BNB' => $BNB]);
    //     dd(['BTC' => $BTC, 'ETH' => $ETH, 'BNB' => $BNB]);
    // }

    // public function createWallet()
    // {
    //     $url = config('services.tatum.url') . "/bitcoin/wallet";

    //     $client = new Client();
    //     $response = $client->get($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ]
    //     ]);

    //     // dd($response->getBody());

    //     return json_decode($response->getBody(), true);
    // }

    // public function generateDepositAddress()
    // {
    //     $accountId = '6665495ca2f60ae74043028a';
    //     $url = config('services.tatum.url') . "/offchain/account/{$accountId}/address";

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }



    // public function convertToNaira1()
    // {
    //     $amount = 0.0001951;
    //     $currency = 'BTC';
    //     $url = config('services.exchange_rate.url') . "/" . config('services.exchange_rate.key') . "/latest/" . $currency;

    //     $client = new Client();
    //     $response = $client->get($url);

    //     $rates = json_decode($response->getBody(), true)['conversion_rates'];
    //     $nairaRate = $rates['NGN'];

    //     return $amount * $nairaRate;
    // }

    // public function convertToNaira()
    // {
    //     // Get the BTC amount from the request
    //     $btcAmount = 0.0001951;

    //     // API endpoint
    //     $url = "https://cdn.moneyconvert.net/api/latest.json";

    //     // Fetch the exchange rates from the API
    //     $response = Http::get($url);
    //     $data = $response->json();

    //     // Extract the necessary rates
    //     $usdToBtc = $data['rates']['USD']; // USD to BTC rate
    //     $usdToNgn = $data['rates']['NGN']; // USD to NGN rate

    //     // Calculate the cross rate BTC to NGN
    //     $btcToNgnRate = $usdToNgn / $usdToBtc;

    //     // Calculate the NGN value for the given BTC amount
    //     $ngnValue = $btcAmount * $btcToNgnRate;

    //     // Format the NGN value to be more readable
    //     $formattedNgnValue = number_format($ngnValue, 2);

    //     // Return the result to the view
    //     return response()->json([
    //         'btcToNgnRate' => number_format($btcToNgnRate, 2),
    //         'btcAmount' => $btcAmount,
    //         'ngnValue' => $formattedNgnValue,
    //     ]);
    // }

    // public function handleIncomingTransaction(Request $request)
    // {
    //     $currency = $request->input('currency');
    //     $amount = $request->input('amount');
    //     $accountId = $request->input('accountId');

    //     return response()->json([
    //         Log::info('Handle Incoming Transaction')
    //     ]);
    // }

    // public function handleIncomingTransaction(Request $request)
    // {
    //     // Log the entire request
    //     Log::info($request->all());

    //     // Process the request (add your logic here)

    //     return response()->json(['message' => 'Transaction handled successfully.'], 200);
    // }

    // public function createWebhook()
    // {
    //     $url = config('services.tatum.url') . '/subscription';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'type' => 'ACCOUNT_INCOMING_BLOCKCHAIN_TRANSACTION',
    //             'attr' => [
    //                 'id' => '6664e1415d17586b38ca9ca9',
    //                 'url' => env('WEBHOOK') . '/handle-transaction'
    //             ]
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }

    // public function generatePrivateKey()
    // {
    //     $url = config('services.tatum.url') . '/bitcoin/wallet/priv';

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'mnemonic' => 'used sketch liar music ankle hollow abandon butter neutral disease shoulder salute tide embark region arena inhale silly below pelican cushion immune hire example',
    //             'index' => 0,
    //             'testnet' => true
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }


    // public function sendTestnetAsset()
    // {
    //     $url = config('services.tatum.url') . "/bitcoin/transaction";

    //     $client = new Client();
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'x-api-key' => config('services.tatum.api_key'),
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => [
    //             'fromPrivateKey' => 'cV1MvDKKuvXxn5245jLFBjw56bJcGF2tEq9az4kv8eihtE4rnBgj',
    //             'to' => 'tb1qmsl0gxhydpl4feg5vpkw8mxyvja98xa2350ayn',
    //             'amount' => 0.20,
    //         ]
    //     ]);

    //     return json_decode($response->getBody(), true);
    // }

    // public function sendTestnetAsset()
    // {
    //     // Set the API URL
    //     $url = config('services.tatum.url') . "/bitcoin/transaction";

    //     // Create a new Guzzle HTTP client
    //     $client = new Client();

    //     // Define the request payload
    //     $payload = [
    //         'fromAddress' => [
    //             [
    //                 'address' => 'tb1q9vhflwhv7z0vtvlgarkx6ave0fg78wv8v2sjmg',
    //                 'privateKey' => 'cV1MvDKKuvXxn5245jLFBjw56bJcGF2tEq9az4kv8eihtE4rnBgj'
    //             ]
    //         ],
    //         'to' => [
    //             [
    //                 'address' => 'tb1qmsl0gxhydpl4feg5vpkw8mxyvja98xa2350ayn',
    //                 'value' => 0.02969944
    //             ]
    //         ]
    //     ];

    //     // Send the POST request to the Tatum API
    //     $response = $client->post($url, [
    //         'headers' => [
    //             'accept' => 'application/json',
    //             'content-type' => 'application/json',
    //             'x-api-key' => config('services.tatum.api_key'),
    //         ],
    //         'json' => $payload
    //     ]);

    //     // Return the response body as an array
    //     return json_decode($response->getBody(), true);
    // }
}
