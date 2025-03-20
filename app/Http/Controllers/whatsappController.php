<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhatsappApi;
use Illuminate\Support\Facades\Mail;
use App\Mail\Mailer;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Airtimeprice;
use App\Models\Dataprice;
use App\Models\Electricity;
use App\Models\ThirdWallet;
use App\Models\Wallet;
use App\Models\Account;
use Carbon\Carbon;
use App\Services\WhatsAppService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class whatsappController extends Controller
{
    public function whatsAppHandle(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'from' => 'required|string', // Assuming 'from' is required
            'message' => 'required|string' // Assuming 'message' is required
        ]);

        $whatsAppService = app(WhatsAppService::class);
        $data = $request->json()->all();
        $number = $data['from'];

        // Find user based on WhatsApp number
        $whatsappuser = User::where('whatsappNumber', $number)->first();
        $whatsappapi = WhatsappApi::where('whatsappNumber', $number)->first();
        // $transactions = Transaction::where('email', $whatsappuser->email)->get();

        if (isset($data['message'])) {
            $message = $data['message'];
            $messageLength = strlen($message);
            // $walletBalance = $wallet->current_balance;

            if (strtolower($message) === 'hello') {
                if ($whatsappuser) {
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    WhatsappApi::updateOrCreate([
                        'whatsappNumber' => $number,
                        'initial_greeting' => $message,
                    ]);
                    $responseMessage = view('template.whatsapp.first', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'referral' => env('APP_URL') . '/auth/signup/' . $whatsappuser->referral
                    ])->render();
                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    $whatsAppService->whatsApp($number, view('template.whatsapp.nonuser')->render());
                }
            } elseif ($message === '1' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->response === null) {
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

                if ($wallet) {
                    if ($wallet->current_balance < 100) {
                        $walletBalance = $wallet->current_balance;
                        $whatsAppService->whatsApp($number, view('template.whatsapp.lowbalance', compact('walletBalance'))->render());

                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                    } else {
                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            ['type' => 'airtime', 'response' => $message]
                        );
                        $whatsAppService->whatsApp($number, view('template.whatsapp.airtime')->render());
                    }
                } else {
                    $whatsAppService->whatsApp($number, "No wallet attached to this number");
                }
            } elseif ($message === '7' && $whatsappapi && $whatsappapi->type === 'airtime' && $whatsappapi->response === '1') {
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['responseChoice' => 'self', 'choice' => $message]
                );

                $responseMessage = view('template.whatsapp.selfairtime', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'walletBalance' => $wallet->current_balance,
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (is_numeric($message) && ($messageLength >= 3 && $messageLength <= 5) && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->type === 'airtime' && $whatsappapi->response === '1' && $whatsappapi->responseChoice === 'self' && $whatsappapi->choice === '7') {
                $amount = (float)$message;
                if ($amount >= 100 && $amount <= 10000) {
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        ['amount' => $amount]
                    );

                    $responseMessage = view('template.whatsapp.selfairtimeamount', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'amount' => $amount,
                    ])->render();
                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    // Send error message for amount out of range
                    $whatsAppService->whatsApp($number, 'The amount must be between 100 and 10000.');
                }
            } elseif (in_array($message, ['9', '10', '11', '12']) && $whatsappapi && $whatsappapi->amount && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'airtime') {

                if ($message == '9') {
                    $networkName = 'MTN';
                } elseif ($message == '10') {
                    $networkName = 'Airtel';
                } elseif ($message == '11') {
                    $networkName = 'Glo';
                } elseif ($message == '12') {
                    $networkName = '9 Mobile';
                }

                // Fetch data based on the selected network
                $networkData = Airtimeprice::where('network', $networkName)->first();

                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'network' => $networkName,
                        'service_id' => $networkData->service_id,
                        'requestType' => $networkData->service_type
                    ]
                );
                $responseMessage = view('template.whatsapp.selfconfirm', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'network' => $networkName,
                    'amount' => $whatsappapi->amount,
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif ($message == '8' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
                // $whatsAppService->whatsApp($number, 'working on the third part')->render();
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['type' => 'airtime', 'response' => $message]
                );
                $responseMessage = view('template.whatsapp.thirdairtime', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (is_numeric($message) && strlen($message) === 11 && $whatsappapi && $whatsappapi->type === 'airtime' && $whatsappapi->response === '8') {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['responseChoice' => 'third', 'thirdnumber' => $message,]
                );

                $responseMessage = view('template.whatsapp.thirdairtimenetwork', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (in_array($message, ['13', '14', '15', '16']) && $whatsappapi && $whatsappapi->thirdnumber && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'airtime' && $whatsappapi->responseChoice === 'third') {
                if ($message == '13') {
                    $networkName = 'MTN';
                } elseif ($message == '14') {
                    $networkName = 'Airtel';
                } elseif ($message == '15') {
                    $networkName = 'Glo';
                } elseif ($message == '16') {
                    $networkName = '9 Mobile';
                }

                // Fetch data based on the selected network
                $networkData = Airtimeprice::where('network', $networkName)->first();

                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'network' => $networkName,
                        'service_id' => $networkData->service_id,
                        'requestType' => $networkData->service_type
                    ]
                );

                $responseMessage = view('template.whatsapp.thirdairtimeamount', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (is_numeric($message) && ($messageLength >= 3 && $messageLength <= 5) && $whatsappapi && $whatsappapi->network && $whatsappapi->thirdnumber && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'airtime' && $whatsappapi->responseChoice === 'third') {
                $amount = (float)$message;
                // $whatsAppService->whatsApp($number, $amount);
                if ($amount >= 100 && $amount <= 10000) {
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        ['amount' => $amount]
                    );

                    $responseMessage = view('template.whatsapp.thirdconfirm', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'amount' => $amount,
                        'selectedNetwork' => $whatsappapi->network,
                    ])->render();
                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    // Send error message for amount out of range
                    $whatsAppService->whatsApp($number, 'The amount must be between 100 and 10000.');
                }
            } elseif ($message === '2' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->response === null) {
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

                if ($wallet) {
                    if ($wallet->current_balance < 100) {
                        $walletBalance = $wallet->current_balance;
                        $whatsAppService->whatsApp($number, view('template.whatsapp.lowbalance', compact('walletBalance'))->render());

                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                    } else {
                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            ['type' => 'data', 'response' => $message]
                        );
                        $whatsAppService->whatsApp($number, view('template.whatsapp.data')->render());
                    }
                } else {
                    $whatsAppService->whatsApp($number, "No wallet attached to this number");
                }
            } elseif ($message == '17' && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['responseChoice' => 'self', 'choice' => $message]
                );

                $responseMessage = view('template.whatsapp.selfdata', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (in_array($message, ['19', '20', '21', '22']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'self') {
                // Fetch all data associated with the MTN network
                // Check if the user chose MTN network (option 19)
                if ($message == '19') {
                    $networkName = 'MTN';
                } elseif ($message == '20') { // Check if the user chose Airtel network (option 20)
                    $networkName = 'Airtel';
                } elseif ($message == '21') { // Check if the user chose Glo network (option 21)
                    $networkName = 'Glo';
                } elseif ($message == '22') { // Check if the user chose 9mobile network (option 22)
                    $networkName = '9 Mobile';
                }

                // Fetch data based on the selected network
                $networkData = Dataprice::where('network', $networkName)->get();
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();


                // Check if data was found for the selected network
                if ($networkData->isNotEmpty()) {
                    // Initialize an empty string to hold the concatenated data
                    $message = '';

                    // Iterate over each record and concatenate the data
                    foreach ($networkData as $key => $data) {
                        // Access and use the data
                        $datasize = $data->datasize;
                        $validity = $data->validity;
                        if ($whatsappuser->role = 007) {
                            $price = $data->agentPrice;
                        } else {
                            $price = $data->price;
                        }
                        $network = $data->network;
                        $walletBalance = $wallet->current_balance;
                        $service_id = $data->service_id;
                        $requestType = $data->requestType;

                        // Concatenate the data with a label number
                        $message .= ($key + 23) . ". *$datasize - $validity NGN $price*\n";
                    }
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        [
                            'network' => $network,
                            'service_id' => $service_id,
                            'requestType' => $requestType
                        ]
                    );

                    // Send the concatenated message to the WhatsApp service
                    $whatsAppService->whatsApp($number, view('template.whatsapp.selfdatanetwork', compact('message', 'network', 'walletBalance'))->render());
                }
            } elseif (in_array($message, ['23', '24', '25', '26', '27', '28', '29', '30', '31', '32']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'self') {
                if ($whatsappapi->network === 'MTN') {
                    if ($message >= 23 && $message <= 28) {
                        // Calculate the index of the network data array
                        $option = $message - 23; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'MTN')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.selfdataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === 'Airtel') {
                    if ($message >= 23 && $message <= 29) {
                        // Calculate the index of the network data array
                        $option = $message - 23; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'Airtel')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.selfdataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === 'GLO') {
                    if ($message >= 23 && $message <= 28) {
                        // Calculate the index of the network data array
                        $option = $message - 23; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'GLO')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.selfdataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === '9 Mobile') { // Corrected network name
                    if ($message >= 23 && $message <= 32) {
                        // Calculate the index of the network data array
                        $option = $message - 23; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', '9 Mobile')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.selfdataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                }
            } elseif ($message == '18' && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
                // $whatsAppService->whatsApp($number, 'working for the third data');
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'responseChoice' => 'third',
                        'choice' => $message
                    ]
                );
                $responseMessage = view('template.whatsapp.thirddata', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (is_numeric($message) && strlen($message) === 11 && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'thirdnumber' => $message
                    ]
                );
                $responseMessage = view('template.whatsapp.thirddatanetwork', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif (in_array($message, ['33', '34', '35', '36']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'third') {
                // $whatsAppService->whatsApp($number, $message);
                if ($message == '33') {
                    $networkName = 'MTN';
                } elseif ($message == '34') { // Check if the user chose Airtel network (option 20)
                    $networkName = 'Airtel';
                } elseif ($message == '35') { // Check if the user chose Glo network (option 21)
                    $networkName = 'Glo';
                } elseif ($message == '36') { // Check if the user chose 9mobile network (option 22)
                    $networkName = '9 Mobile';
                }

                // Fetch data based on the selected network
                $networkData = Dataprice::where('network', $networkName)->get();
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();


                // Check if data was found for the selected network
                if ($networkData->isNotEmpty()) {
                    // Initialize an empty string to hold the concatenated data
                    $message = '';

                    // Iterate over each record and concatenate the data
                    foreach ($networkData as $key => $data) {
                        // Access and use the data
                        $datasize = $data->datasize;
                        $validity = $data->validity;
                        if ($whatsappuser->role == 007) {
                            $price = $data->agentPrice;
                        } else {
                            $price = $data->price;
                        }
                        $network = $data->network;
                        $walletBalance = $wallet->current_balance;
                        $service_id = $data->service_id;
                        $requestType = $data->requestType;

                        // Concatenate the data with a label number
                        $message .= ($key + 37) . ". *$datasize - $validity NGN $price*\n";
                    }
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        [
                            'network' => $network,
                            'service_id' => $service_id,
                            'requestType' => $requestType
                        ]
                    );

                    // Send the concatenated message to the WhatsApp service
                    $whatsAppService->whatsApp($number, view('template.whatsapp.thirdselectnetwork', compact('message', 'network', 'walletBalance'))->render());
                }
            } elseif (in_array($message, ['37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'third') {
                if ($whatsappapi->network === 'MTN') {
                    if ($message >= 37 && $message <= 42) {
                        // Calculate the index of the network data array
                        $option = $message - 37; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'MTN')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.thirddataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === 'Airtel') {
                    if ($message >= 37 && $message <= 43) {
                        // Calculate the index of the network data array
                        $option = $message - 37; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'Airtel')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.thirddataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === 'GLO') {
                    if ($message >= 37 && $message <= 42) {
                        // Calculate the index of the network data array
                        $option = $message - 37; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', 'GLO')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.thirddataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                } elseif ($whatsappapi->network === '9 Mobile') { // Corrected network name
                    if ($message >= 37 && $message <= 46) {
                        // Calculate the index of the network data array
                        $option = $message - 37; // Adjust the index to start from 0

                        // Fetch data for MTN network for the specific option
                        $selectedData = Dataprice::where('network', '9 Mobile')->skip($option)->firstOrFail();

                        // Extract the necessary information
                        $product = $selectedData->productCode;
                        if ($whatsappuser->role = 007) {
                            $prices = $selectedData->agentPrice;
                        } else {
                            $prices = $selectedData->price;
                        }
                        $datasize = $selectedData->datasize;
                        $validity = $selectedData->validity;
                        $network = $selectedData->network;

                        $responseMessage = view('template.whatsapp.thirddataconfirm', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'amount' => $prices,
                            'datasize' => $datasize,
                            'validity' => $validity,
                            'network' => $network

                        ])->render();

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'productCode' => $product
                            ]
                        );

                        // Send the message with the extracted data
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        // Handle the case if the message is not within the range of options
                        $whatsAppService->whatsApp($number, "Invalid option selected");
                        return;
                    }
                }
            } elseif ($message === '3' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->response === null) {
                $electricData = Electricity::all();

                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['type' => 'electric', 'response' => $message]
                );

                if ($electricData->isNotEmpty()) {
                    $message = '';

                    foreach ($electricData as $key => $data) {
                        $provider = $data->provider;
                        $region = $data->region;

                        $message .= ($key + 1) . '. ' . '*' . $provider . '*' . ' - ' . '_' . $region . '_' . "\n";
                    }

                    $responseMessage = view('template.whatsapp.eletricselect', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'message' => $message
                    ])->render();

                    $whatsAppService->whatsApp($number, $responseMessage);
                }
            } elseif (in_array($message, ['1', '2', '3', '4', '5']) && $whatsappapi && $whatsappapi->type == 'electric' && $whatsappapi->response == '3') {
                // Find the electricity data based on the user's choice
                $electricData = Electricity::find($message);

                if ($electricData) {
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        ['service_id' => $electricData->service_id]
                    );
                    // Send the response back to the user with the selected provider's information
                    $responseMessage = view('template.whatsapp.electric', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                    ])->render();

                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    // Handle the case where the data is not found
                    $whatsAppService->whatsApp($number, 'Invalid option selected. Check your Options again.');
                }
            } elseif ($message && preg_replace('/\b(hello\d*)\b/i', '', $message) && $whatsappapi && $whatsappapi->type === 'electric' && !$whatsappapi->requestType && !$whatsappapi->thirdnumber) {
                if (is_numeric($message)) {
                    $electricVent = getelect($message, $whatsappapi->service_id);
                    if ($electricVent['code'] == '000') {
                        $customerName = $electricVent['content']['Customer_Name'];

                        WhatsappApi::updateOrCreate(
                            ['whatsappNumber' => $number],
                            [
                                'requestType' => $customerName,
                                'thirdnumber' => $message,
                            ]
                        );

                        $responseMessage = view('template.whatsapp.eletricamount', [
                            'firstName' => ucfirst($whatsappuser->fName),
                            'lastName' => ucfirst($whatsappuser->lName),
                            'customer' => $customerName,
                        ])->render();
                        $whatsAppService->whatsApp($number, $responseMessage);
                    } else {
                        $whatsAppService->whatsApp($number, 'Check your Meter Number');
                    }
                } else {
                    $whatsAppService->whatsApp($number, 'Only meter number is allowed');
                }
            } elseif (is_numeric($message) && $whatsappapi && $whatsappapi->requestType && $whatsappapi->thirdnumber && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'electric') {
                $amount = (float)$message;

                if ($amount >= 100) {
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        ['amount' => $amount]
                    );

                    $elect = Electricity::where('service_id', $whatsappapi->service_id)->first();

                    $responseMessage = view('template.whatsapp.electricconfirm', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'amount' => $amount,
                        'provider' => $elect->provider,
                    ])->render();
                    $whatsAppService->whatsApp($number, $responseMessage);
                    return;
                } else {
                    $whatsAppService->whatsApp($number, 'Amount need to be greater than NGN *100* Naira');
                }
            } elseif ($message === '4' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->response === null) {
                $wallet = Wallet::where('user_id', $whatsappuser->id)->first();
                $responseMessage = view('template.whatsapp.account', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'walletBalance' => $wallet->current_balance,
                ])->render();
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['type' => 'wallet', 'response' => $message]
                );
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif ($message === '48' && $whatsappapi && $whatsappapi->type === 'wallet' && $whatsappapi->response === '4') {
                $account = Account::where('user_id', $whatsappuser->id)->first();
                if ($account) {
                    $responseMessage = view('template.whatsapp.virtualaccount', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                        'accountNumber' => $account->account_number,
                        'accountName' => $account->account_name,
                        'bankName' => $account->bank_name,
                    ])->render();
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    $whatsAppService->whatsApp($number, $responseMessage);
                } else {
                    // Handle case where account is not found
                    // For example, send a message indicating the user doesn't have an account
                    $responseMessage = view('template.whatsapp.nonvirtualaccount', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName' => ucfirst($whatsappuser->lName),
                    ])->render();
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    $whatsAppService->whatsApp($number, $responseMessage);
                }
            } elseif ($message === '49' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['type' => 'transaction', 'response' => $message]
                );
                $responseMessage = view('template.whatsapp.transact', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                ])->render();
                $whatsAppService->whatsApp($number, $responseMessage);
            } elseif ((filter_var($message, FILTER_VALIDATE_EMAIL) || Str::length($message) === 10) && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'transaction' && $whatsappapi->response === '47') {
                $transactions = Transaction::where(function ($query) use ($message) {
                    $query->where('email', $message)
                        ->orWhere('order_id', $message);
                })->orderByDesc('created_at')->get();

                if ($transactions->isNotEmpty()) {
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    $whatsAppService->whatsApp($number, view('template.whatsapp.transactview', compact('transactions'))->render());
                } else {
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    $whatsAppService->whatsApp($number, 'No transaction found for this email or transaction ID. *00* or *0* to cancel');
                }
            } elseif (strtolower($message) === 'confirm' && $whatsappapi && $whatsappapi->whatsappNumber === $number && ($whatsappapi->amount || $whatsappapi->network || $whatsappapi->productCode || $whatsappapi->thirdnumber)) {

                if ($whatsappapi->type == 'airtime') {
                    $networkData = Airtimeprice::where('network', $whatsappapi->network)->first();
                    $service_id = $whatsappapi->service_id;
                    $serviceType = $whatsappapi->requestType;
                    $network = $whatsappapi->network;
                    $price = $whatsappapi->amount;
                    $transactionType = $network . ' Airtime Top Up';
                    $wallet = Wallet::where('user_id', $whatsappuser->id)->first();



                    // Determine the recipient number based on the response choice
                    if ($whatsappapi->responseChoice == 'self') {
                        $recipientNumber = $whatsappuser->number;
                    } elseif ($whatsappapi->responseChoice == 'third') {
                        $recipientNumber = $whatsappapi->thirdnumber;
                    }

                    // if (!$networkData || !$wallet) {
                    //     return; // Handle missing data or wallet
                    // }

                    if ($wallet->current_balance < $price) {
                        $walletBalance = $wallet->current_balance;
                        $whatsAppService->whatsApp($number, view('template.whatsapp.insufficient', compact('walletBalance'))->render());

                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                    } else {
                        $airtimedata = dataArtime("phoneNumber", $recipientNumber, $network, $price, $service_id, $serviceType);
                        // Log::info('Airtime Respond', $airtimedata);
                        Log::info('Airtime Respond' . json_encode($airtimedata));
                        Log::info($recipientNumber . ' ' . $network . ' ' . $price . ' ' . $service_id . ' ' . $serviceType);
                        $transcriptId = Str::random(10);
                        $amountToStore = $whatsappuser->role == 007 ? $price * 0.985 : $price;

                        if (isset($airtimedata['message']) && $airtimedata['message'] == 'success' && isset($airtimedata['details']['status']) && $airtimedata['details']['status']) {
                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => $airtimedata['details']['status'],
                                'amount' => $amountToStore,
                                'channel' => 'whatsapp',
                                'type' => $transactionType,
                                'reference' => $airtimedata['details']['trans_id'],
                                'customer' => $recipientNumber,
                                'paid_at' => now(),
                            ]);

                            $wallet->decrement('current_balance', $amountToStore);
                            $airtimeBalance = airtimeBalance();

                            // Update third-party wallet balance
                            if (isset($airtimeBalance['details']['balance'])) {
                                ThirdWallet::query()->update([
                                    'airtime' => $airtimeBalance['details']['balance'],
                                    'airtime_date' => Carbon::now(),
                                ]);
                            }

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $network,
                                'number' => $recipientNumber,
                                'amount' => $amountToStore,
                            ];

                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.airtime', $transactionType . ' Successful'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.airtimetopup', compact('mailData'))->render());

                            // Check if the number starts with "0" and its length is 11
                            // if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                            //     // Replace the "0" with "234" to get the international format
                            //     $internationalNumber = "234" . substr($recipientNumber, 1);
                            // } else {
                            //     // If the number is not in the expected format, use the original number
                            //     $internationalNumber = $recipientNumber;
                            // }

                            // Send WhatsApp message
                            // if ($whatsappapi->responseChoice == 'third') {
                            //     $numbers = [$number, $internationalNumber];
                            //     $whatsAppService->whatsApp($numbers, view('template.whatsapp.airtimetopup', compact('mailData'))->render());
                            // } else {
                            //     $whatsAppService->whatsApp($number, view('template.whatsapp.airtimetopup', compact('mailData'))->render());
                            // }
                        } elseif (isset($airtimedata['message']) && $airtimedata['message'] == 'failure' && isset($airtimedata['details']['status']) && $airtimedata['details']['status']) {

                            // Example transaction type
                            // $transactionType = 'Airtime Purchase'; // Ensure this is defined according to your application logic

                            // Wallet balance added on a failure
                            // $wallet->increment('current_balance', $amountToStore);


                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => $airtimedata['details']['status'],
                                'amount' => $amountToStore,
                                'channel' => 'whatsapp',
                                'type' => $transactionType,
                                'reference' => $airtimedata['details']['trans_id'],
                                'customer' => $recipientNumber,
                                'paid_at' => now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $network,
                                'number' => $recipientNumber,
                                'amount' => $amountToStore,
                                'transactionType' => $transactionType
                            ];

                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.fail', $mailData['transactionType'] . ' Failed'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());

                            // Check if the number starts with "0" and its length is 11
                            // if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                            //     // Replace the "0" with "234" to get the international format
                            //     $internationalNumber = "234" . substr($recipientNumber, 1);
                            // } else {
                            //     // If the number is not in the expected format, use the original number
                            //     $internationalNumber = $recipientNumber;
                            // }

                            // Send WhatsApp message
                            // if ($whatsappapi->responseChoice == 'third') {
                            //     $numbers = [$number, $internationalNumber];
                            //     $whatsAppService->whatsApp($numbers, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            // } else {
                            //     $whatsAppService->whatsApp($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            // }
                        } else {
                            // Wallet Increase
                            // $wallet->increment('current_balance', $amountToStore);
                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            Mail::to($whatsappuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.servicesdown')->render());
                        }
                    }
                } elseif ($whatsappapi->type == 'data') {
                    // $networkData = Dataprice::where('service_id', $whatsappapi->service_id)->first();
                    $networkData = Dataprice::where('service_id', $whatsappapi->service_id)->where('productCode', $whatsappapi->productCode)->first();
                    $originalAmount = $networkData->originalPrice;
                    $service_id = $networkData->service_id;
                    $requestType = $networkData->requestType;
                    $network = $whatsappapi->network;
                    $transactionType = $networkData->datasize . ' ' . $network . ' Data Top Up';
                    $wallet = Wallet::where('user_id', $whatsappuser->id)->first();



                    if ($whatsappuser->role == 007) {
                        $price = $networkData->agentPrice;
                    } else {
                        $price = $networkData->price;
                    }

                    // Define recipient number based on response choice
                    if ($whatsappapi->responseChoice == 'self') {
                        $recipientNumber = $whatsappuser->number;
                    } elseif ($whatsappapi->responseChoice == 'third') {
                        $recipientNumber = $whatsappapi->thirdnumber;
                    }

                    // Check wallet balance
                    if ($wallet->current_balance < $price) {
                        $walletBalance = $wallet->current_balance;
                        $whatsAppService->whatsApp($number, view('template.whatsapp.insufficient', compact('walletBalance'))->render());

                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                    } else {
                        // $data = dataArtime("beneficiary", $recipientNumber, $whatsappapi->productCode, $originalAmount, $service_id, $requestType);
                        $data = getdata($whatsappapi->service_id, $whatsappapi->productCode, $recipientNumber);
                        $transcriptId = Str::random(10);

                        if (isset($data['statuscode']) && $data['statuscode'] == '100') {
                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => 'Processing',
                                'amount' => $price,
                                'channel' => 'whatsapp',
                                'type' => $transactionType,
                                'tracking' => $data['orderid'],
                                'customer' => $recipientNumber,
                                'paid_at' => now(),
                            ]);

                            $wallet->decrement('current_balance', $price);

                            // Update third-party wallet balance
                            if (isset($data['walletbalance'])) {
                                ThirdWallet::query()->update([
                                    'data' => $data['walletbalance'],
                                    'data_date' => Carbon::now(),
                                ]);
                            }

                            if ($whatsappapi->responseChoice == 'third' && $whatsappuser->role == 007) {
                                $mailData = [
                                    'transact' => $transcriptId,
                                    'network' => $network,
                                    'datasize' => $networkData->datasize,
                                    'validity' => $networkData->validity,
                                    'number' => $recipientNumber,
                                    'amount' => $price,
                                ];
                            } else {
                                $mailData = [
                                    'transact' => $transcriptId,
                                    'network' => $network,
                                    'datasize' => $networkData->datasize,
                                    'validity' => $networkData->validity,
                                    'number' => $recipientNumber,
                                    'amount' => $price,
                                ];
                            }

                            //End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.data', $transactionType . ' Successful'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.datatopup', compact('mailData'))->render());

                            // Check if the number starts with "0" and its length is 11
                            // if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                            //     // Replace the "0" with "234" to get the international format
                            //     $internationalNumber = "234" . substr($recipientNumber, 1);
                            // } else {
                            //     // If the number is not in the expected format, use the original number
                            //     $internationalNumber = $recipientNumber;
                            // }

                            // Send WhatsApp message
                            // if ($whatsappapi->responseChoice == 'third') {
                            //     $numbers = [$number, $internationalNumber];
                            //     $whatsAppService->whatsApp($numbers, view('template.whatsapp.datatopup', compact('mailData'))->render());
                            // } else {
                            //     $whatsAppService->whatsApp($number, view('template.whatsapp.datatopup', compact('mailData'))->render());
                            // }
                        } elseif (empty($data) || !isset($data['statuscode'])) {
                            // Wallet balance added on a failure
                            // $wallet->increment('current_balance', $price);


                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => 'Cancelled',
                                'amount' => $price,
                                'channel' => 'whatsapp',
                                'type' => $transactionType,
                                // 'reference' => $data['details']['trans_id'],
                                'customer' => $recipientNumber,
                                'paid_at' => now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $network,
                                'number' => $recipientNumber,
                                'amount' => $price,
                                'transactionType' => $transactionType
                            ];

                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.fail', $mailData['transactionType'] . ' Failed'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());

                            // Check if the number starts with "0" and its length is 11
                            // if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                            //     // Replace the "0" with "234" to get the international format
                            //     $internationalNumber = "234" . substr($recipientNumber, 1);
                            // } else {
                            //     // If the number is not in the expected format, use the original number
                            //     $internationalNumber = $recipientNumber;
                            // }

                            // Send WhatsApp message
                            // if ($whatsappapi->responseChoice == 'third') {
                            //     $numbers = [$number, $internationalNumber];
                            //     $whatsAppService->whatsApp($numbers, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            // } else {
                            //     $whatsAppService->whatsApp($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                            // }
                        } elseif (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                            // Wallet Increase
                            // $wallet->increment('current_balance', $price);
                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            Mail::to($whatsappuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.servicesdown')->render());
                        } else {
                            // Wallet Increase
                            // $wallet->increment('current_balance', $price);
                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            Mail::to($whatsappuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.servicesdown')->render());
                        }
                    }
                } elseif ($whatsappapi->type == 'electric') {
                    $electricity = Electricity::where('service_id', $whatsappapi->service_id)->first();
                    $price = $whatsappapi->amount;
                    $transactionType = $electricity->provider . ' Electricity Top Up';
                    $wallet = Wallet::where('user_id', $whatsappuser->id)->first();


                    if ($wallet->current_balance < $price) {
                        $walletBalance = $wallet->current_balance;
                        $whatsAppService->whatsApp($number, view('template.whatsapp.insufficient', compact('walletBalance'))->render());

                        // End user session
                        WhatsappApi::where('whatsappNumber', $number)->delete();
                    } else {

                        $transcriptId = Str::random(10);
                        // $electric = electricity($whatsappapi->service_id, $whatsappapi->thirdnumber, $price, $whatsappuser->email, $whatsappuser->number, $transcriptId, $whatsappapi->requestType);
                        $electric = payelect($whatsappapi->service_id, $whatsappapi->thirdnumber, $price, $whatsappuser->number);

                        if (isset($electric['code']) && $electric['code'] == '000' && isset($electric['content']['transactions']['status']) && $electric['content']['transactions']['status']) {
                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => $electric['content']['transactions']['status'] ?? null,
                                'amount' => $price,
                                'channel' => 'whatsapp',
                                'type' => $transactionType,
                                'reference' => $electric['content']['transactions']['transactionId'],
                                'customer' => $whatsappapi->thirdnumber,
                                'paid_at' => now(),
                            ]);

                            $wallet->decrement('current_balance', $price);

                            $vtpass = getBalance();
                            ThirdWallet::query()->update([
                                'electricity' => $vtpass['contents']['balance'],
                                'electricity_date' => Carbon::now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'provider' => $electricity->provider,
                                'number' => $whatsappapi->thirdnumber,
                                'amount' => $price,
                                'token' => $electric['token'],
                            ];

                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.electricity', $transactionType . ' Successful'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.electrictopup', compact('mailData'))->render());
                        } elseif (isset($electric['code']) && $electric['code'] == '016') {

                            // Wallet balance added on a failure
                            // $wallet->increment('current_balance', $price);


                            Transaction::create([
                                'order_id' => $transcriptId,
                                'user_id' => $whatsappuser->id,
                                'email' => $whatsappuser->email,
                                'status' => $electric['content']['transactions']['status'],
                                'amount' => $price,
                                'channel' => 'whatsapp',
                                'type' => $transactionType,
                                'reference' => $electric['content']['transactions']['transactionId'],
                                'customer' => $whatsappapi->thirdnumber,
                                'paid_at' => now(),
                            ]);

                            $mailData = [
                                'transact' => $transcriptId,
                                'network' => $electricity->provider,
                                'number' => $whatsappapi->thirdnumber,
                                'amount' => $price,
                                'transactionType' => $transactionType
                            ];

                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            // Send Mail to user
                            Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.fail', $mailData['transactionType'] . ' Failed'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                        } else {
                            // Wallet Increase
                            // $wallet->increment('current_balance', $price);
                            // End user session
                            WhatsappApi::where('whatsappNumber', $number)->delete();

                            Mail::to($whatsappuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                            $whatsAppService->whatsApp($number, view('template.whatsapp.servicesdown')->render());
                        }
                    }
                }
            } elseif (in_array($message, ['0', '00', 'cancel'])) {
                WhatsappApi::where('whatsappNumber', $number)->delete();
                $whatsAppService->whatsApp($number, "Thank you for using our service. Goodbye!");
            } else {
                // Send error message
                $whatsAppService->whatsApp($number, 'I\'m sorry, I didn\'t understand that. Do you want to transact? If yes, type "*Hello*"');
            }
        }

        // Return response
        return response()->json($data, 200);
    }
}
