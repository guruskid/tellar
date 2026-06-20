<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Models\TelegramApi;
use App\Models\Wallet;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Str;
use App\Models\Dataprice;
use App\Models\Airtimeprice;
use App\Models\Electricity;
use App\Models\ThirdWallet;
use Carbon\Carbon;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
// use App\Services\WhatsAppService;


class telegramController extends Controller
{

    public function setWebhook()
    {
        $telegramToken = env('TELEGRAM_BOT_TOKEN');
        $webhookUrl = env('APP_URL') . '/chat/telegram'; // Replace with your actual webhook URL
        // $webhookUrl = env('TELLARBOT') . '/chat/telegram'; // Replace with your actual webhook URL

        $response = Http::post("https://api.telegram.org/bot{$telegramToken}/setWebhook", [
            'url' => $webhookUrl
        ]);

        if ($response->successful()) {
            return response()->json(['status' => 'Webhook set successfully']);
        } else {
            return response()->json(['status' => 'Failed to set webhook', 'response' => $response->body()]);
        }
    }
    public function webhook(Request $request)
    {
        // Define validation rules
        // $rules = [
        //     'message.chat.username' => 'required|string',
        //     'message.text' => 'required|string',
        // ];

        // // Validate the request
        // $validatedData = $request->validate($rules);

        $update = Telegram::commandsHandler(true);
        // $whatsAppService = app(WhatsAppService::class);

        // Log::info($update);

        // Process the update
        if ($update) {
            $message = $update->getMessage();
            $callbackQuery = $update->getCallbackQuery();

            if ($message) {
                $chatId = $message->getChat()->getId();
                $text = strtolower($message->getText());
                // $username = $message->getChat()->getUsername(); // Get the username
                $identifier = $message->getChat()->getUsername();

                // Use chat ID if username is not available
                $username = $identifier ? $identifier : $chatId;

                $buttonText = 'Get Account with US';
                $buttonUrl = env('APP_URL') . '/auth/signup/';

                // Create inline keyboard markup
                $keyboard = json_encode([
                    'inline_keyboard' => [
                        [
                            [
                                'text' => $buttonText,
                                'url' => $buttonUrl
                            ],
                            [
                                'text' => 'Existing Account?',
                                'callback_data' => 'exist_account'
                            ],
                        ]
                    ]
                ]);

                // Create a new keyboard array with only the first button
                $firstButtonKeyboard = json_encode([
                    'inline_keyboard' => [
                        [
                            [
                                'text' => $buttonText,
                                'url' => $buttonUrl
                            ],
                        ]
                    ]
                ]);

                // Find User
                $telegramuser = User::where('telegram_username', $username)->first();
                $telegramapi = TelegramApi::where('telegram_username', $username)->first();
                // $walletBalance = $wallet->current_balance;

                if ($text == '/start') {
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.start')->render(),
                    ]);
                } elseif ($text == 'hello') {
                    if ($telegramuser) {
                        TelegramApi::where('telegram_username', $username)->delete();
                        TelegramApi::updateOrCreate([
                            'telegram_username' => $username,
                        ], [
                            'initial_greeting' => $text,
                        ]);
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.first', [
                                'firstName' => ucfirst($telegramuser->fName),
                                'lastName' => ucfirst($telegramuser->lName),
                                'referral' => env('APP_URL') . '/auth/signup/' . $telegramuser->referral
                            ])->render(),
                        ]);
                    } else {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.nonuser')->render(),
                            'reply_markup' => $keyboard,
                        ]);
                    }
                } elseif ($callbackQuery) {
                    if ($callbackQuery->getData() == 'exist_account') {
                        TelegramApi::updateOrCreate([
                            'telegram_username' => $username,
                        ], [
                            'response' => 'exist_account',
                        ]);
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.olduser')->render(),
                        ]);
                    }
                } elseif (filter_var($text, FILTER_VALIDATE_EMAIL) && $telegramapi && $telegramapi->response === 'exist_account') {
                    $checkdb = User::where('email', $text)->first();
                    if ($checkdb) {
                        if ($checkdb->telegram_id && $checkdb->telegram_username && $checkdb->is_telegram_verified !== null) {
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => 'This account has been linked to another user, meaning you can\'t link another account to it',
                            ]);
                        } else {
                            $checkdb->update([
                                'telegram_id' => $chatId,
                                'telegram_username' => $username,
                                'is_telegram_verified' => now(),
                            ]);

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.link')->render(),
                            ]);

                            TelegramApi::where('telegram_username', $username)->delete();
                        }
                    } else {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => "We couldn't find any account with this email.",
                            'reply_markup' => $firstButtonKeyboard,
                        ]);

                        TelegramApi::where('telegram_username', $username)->delete();
                    }
                } elseif ($text == '1' && $telegramapi && $telegramapi->initial_greeting === 'hello' && $telegramapi->response === null) {

                    $wallet = Wallet::where('user_id', $telegramuser->id)->first();
                    $walletBalance = $wallet->current_balance;

                    if ($wallet) {
                        if ($wallet->current_balance < 100) {

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.lowbalance', compact('walletBalance'))->render(),
                            ]);

                            // End user session
                            TelegramApi::where('telegram_username', $username)->delete();
                        } else {
                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                ['type' => 'airtime', 'response' => $text]
                            );

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.airtime')->render(),
                            ]);
                        }
                    } else {
                        // End user session
                        TelegramApi::where('telegram_username', $username)->delete();
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => "No wallet attached to this account. Login to your dashboard and complete your profile.",
                        ]);
                    }
                } elseif ($text === '7' && $telegramapi && $telegramapi->type === 'airtime' && $telegramapi->response === '1') {

                    $wallet = Wallet::where('user_id', $telegramuser->id)->first();

                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        ['responseChoice' => 'self', 'choice' => $text]
                    );

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.selfairtime', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                            'walletBalance' => $wallet->current_balance,
                        ])->render(),
                    ]);
                } elseif (is_numeric($text) && (strlen($text) >= 3 && strlen($text) <= 5) && $telegramapi && $telegramapi->telegram_username === $username && $telegramapi->initial_greeting === 'hello' && $telegramapi->type === 'airtime' && $telegramapi->response === '1' && $telegramapi->responseChoice === 'self' && $telegramapi->choice === '7') {
                    $amount = (float)$text;
                    if ($amount >= 100 && $amount <= 10000) {
                        TelegramApi::updateOrCreate(
                            ['telegram_username' => $username],
                            ['amount' => $amount]
                        );

                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.selfairtimeamount', [
                                'firstName' => ucfirst($telegramuser->fName),
                                'lastName' => ucfirst($telegramuser->lName),
                                'amount' => $amount,
                            ])->render(),
                        ]);
                    } else {
                        // Send error message for amount out of range
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => 'The amount must be between 100 and 10000.',
                        ]);
                    }
                } elseif (in_array($text, ['9', '10', '11', '12']) && $telegramapi && $telegramapi->amount && $telegramapi->telegram_username === $username && $telegramapi->type === 'airtime') {
                    if ($text == '9') {
                        $networkName = 'MTN';
                    } elseif ($text == '10') {
                        $networkName = 'Airtel';
                    } elseif ($text == '11') {
                        $networkName = 'Glo';
                    } elseif ($text == '12') {
                        $networkName = '9 Mobile';
                    }

                    // Fetch data based on the selected network
                    $networkData = Airtimeprice::where('network', $networkName)->first();

                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        [
                            'network' => $networkName,
                            'service_id' => $networkData->service_id,
                            'requestType' => $networkData->service_type
                        ]
                    );

                    // Send response to the user
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.selfconfirm', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                            'network' => $networkName,
                            'amount' => $telegramuser->amount,
                        ])->render(),
                    ]);
                } elseif ($text == '8' && $telegramapi && $telegramapi->telegram_username === $username && $telegramapi->initial_greeting === 'hello') {
                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        ['type' => 'airtime', 'response' => $text]
                    );

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.thirdairtime', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                        ])->render(),
                    ]);
                } elseif (is_numeric($text) && strlen($text) === 11 && $telegramapi && $telegramapi->type === 'airtime' && $telegramapi->response === '8') {

                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        ['responseChoice' => 'third', 'thirdnumber' => $text,]
                    );

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.thirdairtimenetwork', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                        ])->render(),
                    ]);
                } elseif (in_array($text, ['13', '14', '15', '16']) && $telegramapi && $telegramapi->thirdnumber && $telegramapi->telegram_username === $username && $telegramapi->type === 'airtime' && $telegramapi->responseChoice === 'third') {

                    if ($text == '13') {
                        $networkName = 'MTN';
                    } elseif ($text == '14') {
                        $networkName = 'Airtel';
                    } elseif ($text == '15') {
                        $networkName = 'Glo';
                    } elseif ($text == '16') {
                        $networkName = '9 Mobile';
                    }

                    // Fetch data based on the selected network
                    $networkData = Airtimeprice::where('network', $networkName)->first();

                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        [
                            'network' => $networkName,
                            'service_id' => $networkData->service_id,
                            'requestType' => $networkData->service_type
                        ]
                    );

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.thirdairtimeamount', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                        ])->render(),
                    ]);
                } elseif (is_numeric($text) && (strlen($text) >= 3 && strlen($text) <= 5) && $telegramapi && $telegramapi->network && $telegramapi->thirdnumber && $telegramapi->telegram_username === $username && $telegramapi->type === 'airtime' && $telegramapi->responseChoice === 'third') {
                    $amount = (float)$text;
                    if ($amount >= 100 && $amount <= 10000) {

                        TelegramApi::updateOrCreate(
                            ['telegram_username' => $username],
                            ['amount' => $amount]
                        );

                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.thirdconfirm', [
                                'firstName' => ucfirst($telegramuser->fName),
                                'lastName' => ucfirst($telegramuser->lName),
                                'amount' => $amount,
                                'selectedNetwork' => $telegramapi->network,
                            ])->render(),
                        ]);
                    } else {
                        // Send error message for amount out of range
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => 'The amount must be between 100 and 10000.',
                        ]);
                    }
                } elseif ($text == '2' && $telegramapi && $telegramapi->initial_greeting === 'hello' && $telegramapi->response === null) {

                    $wallet = Wallet::where('user_id', $telegramuser->id)->first();

                    if ($wallet) {
                        if ($wallet->current_balance < 100) {

                            $walletBalance = $wallet->current_balance;

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.lowbalance', compact('walletBalance'))->render(),
                            ]);

                            // End user session
                            TelegramApi::where('telegram_username', $username)->delete();
                        } else {
                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                ['type' => 'data', 'response' => $text]
                            );

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.data')->render(),
                            ]);
                        }
                    } else {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => 'No wallet attached to this account. Login to your dashboard and complete your profile.',
                        ]);
                    }
                } elseif ($text == '17' && $telegramapi && $telegramapi->type === 'data' && $telegramapi->response === '2') {

                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        ['responseChoice' => 'self', 'choice' => $text]
                    );

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.selfdata', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                        ])->render(),
                    ]);
                } elseif (in_array($text, ['19', '20', '21', '22']) && $telegramapi && $telegramapi->choice && $telegramapi->telegram_username === $username && $telegramapi->type === 'data' && $telegramapi->responseChoice === 'self') {
                    if ($text == '19') {
                        $networkName = 'MTN';
                    } elseif ($text == '20') { // Check if the user chose Airtel network (option 20)
                        $networkName = 'Airtel';
                    } elseif ($text == '21') { // Check if the user chose Glo network (option 21)
                        $networkName = 'Glo';
                    } elseif ($text == '22') { // Check if the user chose 9mobile network (option 22)
                        $networkName = '9 Mobile';
                    }

                    // Fetch data based on the selected network
                    $networkData = Dataprice::where('network', $networkName)->get();
                    $wallet = Wallet::where('user_id', $telegramuser->id)->first();

                    // Check if data was found for the selected network
                    if ($networkData->isNotEmpty()) {
                        // Initialize an empty string to hold the concatenated data
                        $text = '';

                        // Iterate over each record and concatenate the data
                        foreach ($networkData as $key => $data) {
                            // Access and use the data
                            $datasize = $data->datasize;
                            $validity = $data->validity;
                            if ($telegramuser->role = 007) {
                                $price = $data->agentPrice;
                            } else {
                                $price = $data->price;
                            }
                            $network = $data->network;
                            $walletBalance = $wallet->current_balance;
                            $service_id = $data->service_id;
                            $requestType = $data->requestType;

                            // Concatenate the data with a label number
                            $text .= ($key + 23) . ". $datasize - $validity NGN $price\n";
                        }

                        TelegramApi::updateOrCreate(
                            ['telegram_username' => $username],
                            [
                                'network' => $network,
                                'service_id' => $service_id,
                                'requestType' => $requestType
                            ]
                        );

                        // Send the concatenated message to the WhatsApp service
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.selfdatanetwork', compact('text', 'network', 'walletBalance'))->render(),
                        ]);
                    }
                } elseif (in_array($text, ['23', '24', '25', '26', '27', '28', '29', '30', '31', '32']) && $telegramapi && $telegramapi->choice && $telegramapi->telegram_username === $username && $telegramapi->type === 'data' && $telegramapi->responseChoice === 'self') {
                    if ($telegramapi->network === 'MTN') {
                        if ($text >= 23 && $text <= 27) {
                            // Calculate the index of the network data array
                            $option = $text - 23; // Adjust the index to start from 0

                            // Fetch data for MTN network for the specific option
                            $selectedData = Dataprice::where('network', 'MTN')->skip($option)->firstOrFail();

                            // Extract the necessary information
                            $product = $selectedData->productCode;
                            if ($telegramuser->role = 007) {
                                $prices = $selectedData->agentPrice;
                            } else {
                                $prices = $selectedData->price;
                            }
                            $datasize = $selectedData->datasize;
                            $validity = $selectedData->validity;
                            $network = $selectedData->network;


                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'productCode' => $product
                                ]
                            );

                            // Send the message with the extracted data
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.selfdataconfirm', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'amount' => $prices,
                                    'datasize' => $datasize,
                                    'validity' => $validity,
                                    'network' => $network

                                ])->render(),
                            ]);
                        } else {
                            // Handle the case if the message is not within the range of options
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => "Invalid option selected. Check your Options again.",
                            ]);
                            return;
                        }
                    } elseif ($telegramapi->network === 'Airtel') {
                        if ($text >= 23 && $text <= 28) {
                            // Calculate the index of the network data array
                            $option = $text - 23; // Adjust the index to start from 0

                            // Fetch data for MTN network for the specific option
                            $selectedData = Dataprice::where('network', 'Airtel')->skip($option)->firstOrFail();

                            // Extract the necessary information
                            $product = $selectedData->productCode;
                            if ($telegramuser->role = 007) {
                                $prices = $selectedData->agentPrice;
                            } else {
                                $prices = $selectedData->price;
                            }
                            $datasize = $selectedData->datasize;
                            $validity = $selectedData->validity;
                            $network = $selectedData->network;


                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'productCode' => $product
                                ]
                            );

                            // Send the message with the extracted data
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.selfdataconfirm', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'amount' => $prices,
                                    'datasize' => $datasize,
                                    'validity' => $validity,
                                    'network' => $network

                                ])->render(),
                            ]);
                        } else {
                            // Handle the case if the message is not within the range of options
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => "Invalid option selected. Check your Options again.",
                            ]);
                            return;
                        }
                    } elseif ($telegramapi->network === 'GLO') {
                        if ($text >= 23 && $text <= 27) {
                            // Calculate the index of the network data array
                            $option = $text - 23; // Adjust the index to start from 0

                            // Fetch data for MTN network for the specific option
                            $selectedData = Dataprice::where('network', 'GLO')->skip($option)->firstOrFail();

                            // Extract the necessary information
                            $product = $selectedData->productCode;
                            if ($telegramuser->role = 007) {
                                $prices = $selectedData->agentPrice;
                            } else {
                                $prices = $selectedData->price;
                            }
                            $datasize = $selectedData->datasize;
                            $validity = $selectedData->validity;
                            $network = $selectedData->network;

                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'productCode' => $product
                                ]
                            );

                            // Send the message with the extracted data
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.selfdataconfirm', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'amount' => $prices,
                                    'datasize' => $datasize,
                                    'validity' => $validity,
                                    'network' => $network

                                ])->render(),
                            ]);
                        } else {
                            // Handle the case if the message is not within the range of options
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => "Invalid option selected. Check your Options again.",
                            ]);
                            return;
                        }
                    } elseif ($telegramapi->network === '9 Mobile') { // Corrected network name
                        if ($text >= 23 && $text <= 31) {
                            // Calculate the index of the network data array
                            $option = $text - 23; // Adjust the index to start from 0

                            // Fetch data for MTN network for the specific option
                            $selectedData = Dataprice::where('network', '9 Mobile')->skip($option)->firstOrFail();

                            // Extract the necessary information
                            $product = $selectedData->productCode;
                            if ($telegramuser->role = 007) {
                                $prices = $selectedData->agentPrice;
                            } else {
                                $prices = $selectedData->price;
                            }
                            $datasize = $selectedData->datasize;
                            $validity = $selectedData->validity;
                            $network = $selectedData->network;

                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'productCode' => $product
                                ]
                            );

                            // Send the message with the extracted data
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.selfdataconfirm', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'amount' => $prices,
                                    'datasize' => $datasize,
                                    'validity' => $validity,
                                    'network' => $network

                                ])->render(),
                            ]);
                        } else {
                            // Handle the case if the message is not within the range of options
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => "Invalid option selected. Check your Options again.",
                            ]);
                            return;
                        }
                    }
                } elseif ($text == '18' && $telegramapi && $telegramapi->type === 'data' && $telegramapi->response === '2') {

                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        [
                            'responseChoice' => 'third',
                            'choice' => $text
                        ]
                    );

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.thirddata', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                        ])->render(),
                    ]);
                } elseif (is_numeric($text) && strlen($text) === 11 && $telegramapi && $telegramapi->type === 'data' && $telegramapi->response === '2') {

                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        [
                            'thirdnumber' => $text
                        ]
                    );

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.thirddatanetwork', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                        ])->render(),
                    ]);
                } elseif (in_array($text, ['33', '34', '35', '36']) && $telegramapi && $telegramapi->choice && $telegramapi->telegram_username === $username && $telegramapi->type === 'data' && $telegramapi->responseChoice === 'third') {
                    if ($text == '33') {
                        $networkName = 'MTN';
                    } elseif ($text == '34') { // Check if the user chose Airtel network (option 20)
                        $networkName = 'Airtel';
                    } elseif ($text == '35') { // Check if the user chose Glo network (option 21)
                        $networkName = 'Glo';
                    } elseif ($text == '36') { // Check if the user chose 9mobile network (option 22)
                        $networkName = '9 Mobile';
                    }

                    // Fetch data based on the selected network
                    $networkData = Dataprice::where('network', $networkName)->get();
                    $wallet = Wallet::where('user_id', $telegramuser->id)->first();

                    // Check if data was found for the selected network
                    if ($networkData->isNotEmpty()) {
                        // Initialize an empty string to hold the concatenated data
                        $text = '';

                        // Iterate over each record and concatenate the data
                        foreach ($networkData as $key => $data) {
                            // Access and use the data
                            $datasize = $data->datasize;
                            $validity = $data->validity;
                            if ($telegramuser->role == 007) {
                                $price = $data->agentPrice;
                            } else {
                                $price = $data->price;
                            }
                            $network = $data->network;
                            $walletBalance = $wallet->current_balance;
                            $service_id = $data->service_id;
                            $requestType = $data->requestType;

                            // Concatenate the data with a label number
                            $text .= ($key + 37) . ". $datasize - $validity NGN $price\n";
                        }

                        TelegramApi::updateOrCreate(
                            ['telegram_username' => $username],
                            [
                                'network' => $network,
                                'service_id' => $service_id,
                                'requestType' => $requestType
                            ]
                        );

                        // Send the concatenated message to the WhatsApp service
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.thirdselectnetwork', compact('text', 'network', 'walletBalance'))->render(),
                        ]);
                    }
                } elseif (in_array($text, ['37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47']) && $telegramapi && $telegramapi->choice && $telegramapi->telegram_username === $username && $telegramapi->type === 'data' && $telegramapi->responseChoice === 'third') {
                    if ($telegramapi->network === 'MTN') {
                        if ($text >= 37 && $text <= 42) {
                            // Calculate the index of the network data array
                            $option = $text - 37; // Adjust the index to start from 0

                            // Fetch data for MTN network for the specific option
                            $selectedData = Dataprice::where('network', 'MTN')->skip($option)->firstOrFail();

                            // Extract the necessary information
                            $product = $selectedData->productCode;
                            if ($telegramuser->role = 007) {
                                $prices = $selectedData->agentPrice;
                            } else {
                                $prices = $selectedData->price;
                            }
                            $datasize = $selectedData->datasize;
                            $validity = $selectedData->validity;
                            $network = $selectedData->network;

                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'productCode' => $product
                                ]
                            );

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.thirddataconfirm', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'amount' => $prices,
                                    'datasize' => $datasize,
                                    'validity' => $validity,
                                    'network' => $network

                                ])->render(),
                            ]);
                        } else {
                            // Handle the case if the message is not within the range of options
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => "Invalid option selected. Check your Options again.",
                            ]);
                            return;
                        }
                    } elseif ($telegramapi->network === 'Airtel') {
                        if ($text >= 37 && $text <= 43) {
                            // Calculate the index of the network data array
                            $option = $text - 37; // Adjust the index to start from 0

                            // Fetch data for MTN network for the specific option
                            $selectedData = Dataprice::where('network', 'Airtel')->skip($option)->firstOrFail();

                            // Extract the necessary information
                            $product = $selectedData->productCode;
                            if ($telegramuser->role = 007) {
                                $prices = $selectedData->agentPrice;
                            } else {
                                $prices = $selectedData->price;
                            }
                            $datasize = $selectedData->datasize;
                            $validity = $selectedData->validity;
                            $network = $selectedData->network;

                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'productCode' => $product
                                ]
                            );

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.thirddataconfirm', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'amount' => $prices,
                                    'datasize' => $datasize,
                                    'validity' => $validity,
                                    'network' => $network

                                ])->render(),
                            ]);
                        } else {
                            // Handle the case if the message is not within the range of options
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => "Invalid option selected. Check your Options again.",
                            ]);
                            return;
                        }
                    } elseif ($telegramapi->network === 'GLO') {
                        if ($text >= 37 && $text <= 42) {
                            // Calculate the index of the network data array
                            $option = $text - 37; // Adjust the index to start from 0

                            // Fetch data for MTN network for the specific option
                            $selectedData = Dataprice::where('network', 'GLO')->skip($option)->firstOrFail();

                            // Extract the necessary information
                            $product = $selectedData->productCode;
                            if ($telegramuser->role = 007) {
                                $prices = $selectedData->agentPrice;
                            } else {
                                $prices = $selectedData->price;
                            }
                            $datasize = $selectedData->datasize;
                            $validity = $selectedData->validity;
                            $network = $selectedData->network;

                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'productCode' => $product
                                ]
                            );

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.thirddataconfirm', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'amount' => $prices,
                                    'datasize' => $datasize,
                                    'validity' => $validity,
                                    'network' => $network

                                ])->render(),
                            ]);
                        } else {
                            // Handle the case if the message is not within the range of options
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => "Invalid option selected. Check your Options again.",
                            ]);
                            return;
                        }
                    } elseif ($telegramapi->network === '9 Mobile') { // Corrected network name
                        if ($text >= 37 && $text <= 46) {
                            // Calculate the index of the network data array
                            $option = $text - 37; // Adjust the index to start from 0

                            // Fetch data for MTN network for the specific option
                            $selectedData = Dataprice::where('network', '9 Mobile')->skip($option)->firstOrFail();

                            // Extract the necessary information
                            $product = $selectedData->productCode;
                            if ($telegramuser->role = 007) {
                                $prices = $selectedData->agentPrice;
                            } else {
                                $prices = $selectedData->price;
                            }
                            $datasize = $selectedData->datasize;
                            $validity = $selectedData->validity;
                            $network = $selectedData->network;

                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'productCode' => $product
                                ]
                            );

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.thirddataconfirm', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'amount' => $prices,
                                    'datasize' => $datasize,
                                    'validity' => $validity,
                                    'network' => $network

                                ])->render(),
                            ]);
                        } else {
                            // Handle the case if the message is not within the range of options
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => "Invalid option selected. Check your Options again.",
                            ]);
                            return;
                        }
                    }
                } elseif ($text == '3' && $telegramapi && $telegramapi->initial_greeting === 'hello' && $telegramapi->response === null) {
                    $electricData = Electricity::all();

                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        ['type' => 'electric', 'response' => $text]
                    );

                    if ($electricData->isNotEmpty()) {
                        $text = '';

                        foreach ($electricData as $key => $data) {
                            $provider = $data->provider;
                            $region = $data->region;

                            $text .= ($key + 1) . '. ' .  $provider . ' - ' . $region . "\n";
                        }

                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.eletricselect', [
                                'firstName' => ucfirst($telegramuser->fName),
                                'lastName' => ucfirst($telegramuser->lName),
                                'message' => $text
                            ])->render(),
                        ]);
                    }
                } elseif (in_array($text, ['1', '2', '3', '4', '5']) && $telegramapi && $telegramapi->type == 'electric' && $telegramapi->response == '3') {
                    $electricData = Electricity::find($text);

                    if ($electricData) {
                        TelegramApi::updateOrCreate(
                            ['telegram_username' => $username],
                            ['service_id' => $electricData->service_id]
                        );

                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.electric', [
                                'firstName' => ucfirst($telegramuser->fName),
                                'lastName' => ucfirst($telegramuser->lName),
                            ])->render(),
                        ]);
                    } else {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => "Invalid option selected. Check your Options again.",
                        ]);
                    }
                } elseif ($text && preg_replace('/\(hello\d*\)\b/i', '', $text) && $telegramapi && $telegramapi->type === 'electric' && !$telegramapi->requestType && !$telegramapi->thirdnumber) {
                    if (is_numeric($text)) {
                        // $electricVent = electricity_vent($telegramapi->service_id, $text);
                        $electricVent = getelect($text, $telegramapi->service_id);

                        if ($electricVent['code'] == '000') {
                            $customerName = $electricVent['content']['Customer_Name'];

                            TelegramApi::updateOrCreate(
                                ['telegram_username' => $username],
                                [
                                    'requestType' => $customerName,
                                    'thirdnumber' => $text,
                                ]
                            );

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.eletricamount', [
                                    'firstName' => ucfirst($telegramuser->fName),
                                    'lastName' => ucfirst($telegramuser->lName),
                                    'customer' => $customerName
                                ])
                            ]);
                        } else {
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => 'Check your Meter Number',
                            ]);
                        }
                    } else {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => 'Only meter number is allowed',
                        ]);
                    }
                } elseif (is_numeric($text) && $telegramapi && $telegramapi->type === 'electric' && $telegramapi->requestType && $telegramapi->thirdnumber) {
                    $amount = (float)$text;

                    if ($amount >= 100) {
                        TelegramApi::updateOrCreate(
                            ['telegram_username' => $username],
                            ['amount' => $amount]
                        );

                        $elect = Electricity::where('service_id', $telegramapi->service_id)->first();

                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.electricconfirm', [
                                'firstName' => ucfirst($telegramuser->fName),
                                'lastName' => ucfirst($telegramuser->lName),
                                'amount' => $amount,
                                'provider' => $elect->provider,
                            ])->render(),
                        ]);
                    } else {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => 'Amount must be greater than NGN *100* Naira',
                        ]);
                    }
                } elseif ($text == '4' && $telegramapi && $telegramapi->initial_greeting === 'hello' && $telegramapi->response === null) {

                    $wallet = Wallet::where('user_id', $telegramuser->id)->first();

                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.account', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                            'walletBalance' => $wallet->current_balance,
                        ])->render(),
                    ]);
                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        ['type' => 'wallet', 'response' => $text]
                    );
                } elseif ($text === '48' && $telegramapi && $telegramapi->type === 'wallet' && $telegramapi->response === '4') {
                    $account = Account::where('user_id', $telegramuser->id)->first();
                    if ($account) {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.virtualaccount', [
                                'firstName' => ucfirst($telegramuser->fName),
                                'lastName' => ucfirst($telegramuser->lName),
                                'accountNumber' => $account->account_number,
                                'accountName' => $account->account_name,
                                'bankName' => $account->bank_name,
                            ])->render(),
                        ]);
                        TelegramApi::where('telegram_username', $username)->delete();
                    } else {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.nonvirtualaccount', [
                                'firstName' => ucfirst($telegramuser->fName),
                                'lastName' => ucfirst($telegramuser->lName),
                            ])->render(),
                        ]);
                        TelegramApi::where('telegram_username', $username)->delete();
                    }
                } elseif ($text == '49' && $telegramapi && $telegramapi->initial_greeting === 'hello') {
                    TelegramApi::updateOrCreate(
                        ['telegram_username' => $username],
                        ['type' => 'transaction', 'response' => $text]
                    );
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => view('template.telegram.transact', [
                            'firstName' => ucfirst($telegramuser->fName),
                            'lastName' => ucfirst($telegramuser->lName),
                        ])->render(),
                    ]);
                } elseif ((filter_var($text, FILTER_VALIDATE_EMAIL) || Str::length($text) === 10) && $telegramapi && $telegramapi->telegram_username === $username && $telegramapi->type === 'transaction' && $telegramapi->response === '49') {
                    $transactions = Transaction::where(function ($query) use ($text) {
                        $query->where('email', $text)
                            ->orWhere('order_id', $text);
                    })->orderByDesc('created_at')->get();

                    if ($transactions->isNotEmpty()) {
                        TelegramApi::where('telegram_username', $username)->delete();
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => view('template.telegram.transactview', compact('transactions'))->render(),
                        ]);
                    } else {
                        Telegram::sendMessage([
                            'chat_id' => $chatId,
                            'text' => "No transaction found for this email or transaction ID.",
                        ]);
                        TelegramApi::where('telegram_username', $username)->delete();
                    }
                } elseif (strtolower($text) === 'confirm' && $telegramapi && $telegramapi->telegram_username === $username && ($telegramapi->network || $telegramapi->productCode || $telegramapi->amount || $telegramapi->thirdnumber)) {
                    if ($telegramapi->type == 'airtime') {
                        $networkData = Airtimeprice::where('network', $telegramapi->network)->first();
                        $service_id = $networkData->service_id;
                        $serviceType = $networkData->service_type;
                        $network = $telegramapi->network;
                        $price = $telegramapi->amount;
                        $transactionType = $network . ' Airtime Top Up';
                        $wallet = Wallet::where('user_id', $telegramuser->id)->first();

                        // Determine the recipient number based on the response choice
                        if ($telegramapi->responseChoice == 'self') {
                            $recipientNumber = $telegramuser->number;
                        } elseif ($telegramapi->responseChoice == 'third') {
                            $recipientNumber = $telegramapi->thirdnumber;
                        }

                        if (!$networkData || !$wallet) {
                            return; // Handle missing data or wallet
                        }

                        if ($wallet->current_balance < $price) {

                            $walletBalance = $wallet->current_balance;

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.insufficient', compact('walletBalance'))->render(),
                            ]);
                            // End user session
                            TelegramApi::where('telegram_username', $username)->delete();
                        } else {
                            $amountToStore = $telegramuser->role == 007 ? $price * 0.985 : $price;
                            $airtimedata = dataArtime("phoneNumber", $recipientNumber, $network, $price, $service_id, $serviceType);
                            $transcriptId = Str::random(10);

                            if (isset($airtimedata['message']) && $airtimedata['message'] == 'success' && isset($airtimedata['details']['status']) && $airtimedata['details']['status']) {
                                Transaction::create([
                                    'order_id' => $transcriptId,
                                    'user_id' => $telegramuser->id,
                                    'email' => $telegramuser->email,
                                    'status' => $airtimedata['details']['status'],
                                    'amount' => $amountToStore,
                                    'channel' => 'telegram',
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
                                TelegramApi::where('telegram_username', $username)->delete();

                                // Send Mail to user
                                Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.airtime', $transactionType . ' Successful'));

                                // Check if the number starts with "0" and its length is 11
                                // if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                                //     // Replace the "0" with "234" to get the international format
                                //     $internationalNumber = "234" . substr($recipientNumber, 1);
                                // } else {
                                //     // If the number is not in the expected format, use the original number
                                //     $internationalNumber = $recipientNumber;
                                // }

                                // Send WhatsApp message
                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.airtimetopup', compact('mailData'))->render(),
                                ]);
                                // if ($telegramapi->responseChoice == 'third') {
                                //     $numbers = [$telegramuser->whatsappNumber, $internationalNumber];
                                //     Telegram::sendMessage([
                                //         'chat_id' => $chatId,
                                //         'text' => view('template.telegram.airtimetopup', compact('mailData'))->render(),
                                //     ]);
                                //     $whatsAppService->whatsApp($numbers, view('template.whatsapp.airtimetopup', compact('mailData'))->render());
                                // } else {
                                //     Telegram::sendMessage([
                                //         'chat_id' => $chatId,
                                //         'text' => view('template.telegram.airtimetopup', compact('mailData'))->render(),
                                //     ]);
                                //     $whatsAppService->whatsApp($telegramuser->whatsappNumber, view('template.whatsapp.airtimetopup', compact('mailData'))->render());
                                // }
                            } elseif (isset($airtimedata['message']) && $airtimedata['message'] == 'failure' && isset($airtimedata['details']['status']) && $airtimedata['details']['status']) {

                                // Example transaction type
                                // $transactionType = 'Airtime Purchase'; // Ensure this is defined according to your application logic


                                // Wallet balance added on a failure
                                // $wallet->increment('current_balance', $price);


                                Transaction::create([
                                    'order_id' => $transcriptId,
                                    'user_id' => $telegramuser->id,
                                    'email' => $telegramuser->email,
                                    'status' => $airtimedata['details']['status'],
                                    'amount' => $amountToStore,
                                    'channel' => 'telegram',
                                    'type' => $transactionType,
                                    'reference' => $airtimedata['details']['trans_id'],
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
                                TelegramApi::where('telegram_username', $username)->delete();

                                // Send Mail to user
                                Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.fail', $mailData['transactionType'] . ' Failed'));

                                // Check if the number starts with "0" and its length is 11
                                // if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                                //     // Replace the "0" with "234" to get the international format
                                //     $internationalNumber = "234" . substr($recipientNumber, 1);
                                // } else {
                                //     // If the number is not in the expected format, use the original number
                                //     $internationalNumber = $recipientNumber;
                                // }

                                // Send WhatsApp message
                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                                ]);
                                // if ($telegramapi->responseChoice == 'third') {
                                //     $numbers = [$telegramuser->whatsappNumber, $internationalNumber];
                                //     Telegram::sendMessage([
                                //         'chat_id' => $chatId,
                                //         'text' => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                                //     ]);
                                //     $whatsAppService->whatsApp($numbers, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                                // } else {
                                //     Telegram::sendMessage([
                                //         'chat_id' => $chatId,
                                //         'text' => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                                //     ]);
                                //     $whatsAppService->whatsApp($telegramuser->whatsappNumber, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                                // }
                            } else {
                                TelegramApi::where('telegram_username', $username)->delete();

                                Mail::to($telegramuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));

                                // Send WhatsApp message
                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.servicesdown')->render(),
                                ]);
                            }
                        }
                    } elseif ($telegramapi->type == 'data') {
                        // $networkData = Dataprice::where('service_id', $telegramapi->service_id)->first();
                        $networkData = Dataprice::where('service_id', $telegramapi->service_id)->where('productCode', $telegramapi->productCode)->first();
                        $originalAmount = $networkData->originalPrice;
                        $service_id = $networkData->service_id;
                        $requestType = $networkData->requestType;
                        $network = $telegramapi->network;
                        $transactionType = $networkData->datasize . ' ' . $network . ' Data Top Up';
                        $wallet = Wallet::where('user_id', $telegramuser->id)->first();


                        if ($telegramuser->role == 007) {
                            $price = $networkData->agentPrice;
                        } else {
                            $price = $networkData->price;
                        }

                        // Define recipient number based on response choice
                        if ($telegramapi->responseChoice == 'self') {
                            $recipientNumber = $telegramuser->number;
                        } elseif ($telegramapi->responseChoice == 'third') {
                            $recipientNumber = $telegramapi->thirdnumber;
                        }

                        // Check wallet balance
                        if ($wallet->current_balance < $price) {
                            $walletBalance = $wallet->current_balance;
                            // End user session
                            TelegramApi::where('telegram_username', $username)->delete();

                            // If wallet balance is less than the transaction amount, show an error message
                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.insufficient', compact('walletBalance'))->render(),
                            ]);
                        } else {

                            // $data = dataArtime("beneficiary", $recipientNumber, $telegramapi->productCode, $originalAmount, $service_id, $requestType);
                            $data = getdata($telegramapi->service_id, $telegramapi->productCode, $recipientNumber);
                            $transcriptId = Str::random(10);

                            if (isset($data['statuscode']) && $data['statuscode'] == '100') {

                                $wallet->decrement('current_balance', $price);

                                Transaction::create([
                                    'order_id' => $transcriptId,
                                    'user_id' => $telegramuser->id,
                                    'email' => $telegramuser->email,
                                    'status' => 'Processing',
                                    'amount' => $price,
                                    'channel' => 'telegram',
                                    'type' => $transactionType,
                                    'tracking' => $data['orderid'],
                                    'customer' => $recipientNumber,
                                    'paid_at' => now(),
                                ]);

                                // Update third-party wallet balance
                                if (isset($data['walletbalance'])) {
                                    ThirdWallet::query()->update([
                                        'data' => $data['walletbalance'],
                                        'data_date' => Carbon::now(),
                                    ]);
                                }

                                if ($telegramapi->responseChoice == 'third' && $telegramuser->role == 007) {
                                    $mailData = [
                                        'transact' => $transcriptId,
                                        'network' => $network,
                                        'datasize' => $networkData->datasize,
                                        'validity' => $networkData->validity,
                                        'number' => $recipientNumber,
                                        'amount' => $networkData->price,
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
                                TelegramApi::where('telegram_username', $username)->delete();

                                // Send Mail to user
                                Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.data', $transactionType . ' Successful'));

                                // Check if the number starts with "0" and its length is 11
                                // if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                                //     // Replace the "0" with "234" to get the international format
                                //     $internationalNumber = "234" . substr($recipientNumber, 1);
                                // } else {
                                //     // If the number is not in the expected format, use the original number
                                //     $internationalNumber = $recipientNumber;
                                // }

                                // Send WhatsApp message
                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.datatopup', compact('mailData'))->render(),
                                ]);
                                // if ($telegramapi->responseChoice == 'third') {
                                //     $numbers = [$telegramuser->whatsappNumber, $internationalNumber];
                                //     Telegram::sendMessage([
                                //         'chat_id' => $chatId,
                                //         'text' => view('template.telegram.datatopup', compact('mailData'))->render(),
                                //     ]);
                                //     $whatsAppService->whatsApp($numbers, view('template.whatsapp.datatopup', compact('mailData'))->render());
                                // } else {
                                //     Telegram::sendMessage([
                                //         'chat_id' => $chatId,
                                //         'text' => view('template.telegram.datatopup', compact('mailData'))->render(),
                                //     ]);
                                //     $whatsAppService->whatsApp($telegramuser->whatsappNumber, view('template.whatsapp.datatopup', compact('mailData'))->render());
                                // }
                            } elseif (empty($data) || !isset($data['statuscode'])) {
                                // Wallet balance added on a failure
                                // $wallet->increment('current_balance', $price);


                                Transaction::create([
                                    'order_id' => $transcriptId,
                                    'user_id' => $telegramuser->id,
                                    'email' => $telegramuser->email,
                                    'status' => 'Cancelled',
                                    'amount' => $price,
                                    'channel' => 'telegram',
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
                                    'transactionType' => $transactionType,
                                ];

                                // End user session
                                TelegramApi::where('telegram_username', $username)->delete();

                                // Send Mail to user
                                Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.fail', $mailData['transactionType'] . ' Failed'));

                                // Check if the number starts with "0" and its length is 11
                                // if (substr($recipientNumber, 0, 1) === "0" && strlen($recipientNumber) === 11) {
                                //     // Replace the "0" with "234" to get the international format
                                //     $internationalNumber = "234" . substr($recipientNumber, 1);
                                // } else {
                                //     // If the number is not in the expected format, use the original number
                                //     $internationalNumber = $recipientNumber;
                                // }

                                // Send WhatsApp message
                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                                ]);
                                // if ($telegramapi->responseChoice == 'third') {
                                //     $numbers = [$telegramuser->whatsappNumber, $internationalNumber];
                                //     Telegram::sendMessage([
                                //         'chat_id' => $chatId,
                                //         'text' => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                                //     ]);
                                //     $whatsAppService->whatsApp($numbers, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                                // } else {
                                //     Telegram::sendMessage([
                                //         'chat_id' => $chatId,
                                //         'text' => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                                //     ]);
                                //     $whatsAppService->whatsApp($telegramuser->whatsappNumber, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                                // }
                            } elseif (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                                // Wallet Increase
                                // $wallet->increment('current_balance', $price);
                                // End user session
                                TelegramApi::where('telegram_username', $username)->delete();

                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.servicesdown')->render(),
                                ]);
                                // $whatsAppService->whatsApp($telegramuser->whatsappNumber, view('template.whatsapp.servicesdown')->render());
                                sendWhatsAppMessage($telegramuser->whatsappNumber, view("template.whatsapp.servicesdown")->render());
                            } else {
                                // Wallet Increase
                                // $wallet->increment('current_balance', $price);
                                // End user session
                                TelegramApi::where('telegram_username', $username)->delete();

                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.servicesdown')->render(),
                                ]);
                                // $whatsAppService->whatsApp($telegramuser->whatsappNumber, view('template.whatsapp.servicesdown')->render());
                                sendWhatsAppMessage($telegramuser->whatsappNumber, view("template.whatsapp.servicesdown")->render());
                            }
                        }
                    } elseif ($telegramapi->type == 'electric') {
                        $electricity = Electricity::where('service_id', $telegramapi->service_id)->first();
                        $price = $telegramapi->amount;
                        $transactionType = $electricity->provider . ' Electricity Top Up';
                        $wallet = Wallet::where('user_id', $telegramuser->id)->first();

                        if ($wallet->current_balance < $price) {
                            $walletBalance = $wallet->current_balance;

                            Telegram::sendMessage([
                                'chat_id' => $chatId,
                                'text' => view('template.telegram.insufficient', compact('walletBalance'))->render(),
                            ]);

                            //End user session
                            TelegramApi::where('telegram_username', $username)->delete();
                        } else {

                            $transcriptId = Str::random(10);

                            // $electric = electricity($telegramapi->service_id, $telegramapi->thirdnumber, $price, $telegramuser->email, $telegramuser->number, $transcriptId, $telegramapi->requestType);
                            $electric = payelect($telegramapi->service_id, $telegramapi->thirdnumber, $price, $telegramuser->number);

                            if (isset($electric['code']) && $electric['code'] == '000' && isset($electric['content']['transactions']['status']) && $electric['content']['transactions']['status']) {
                                $wallet->decrement('current_balance', $price);

                                Transaction::create([
                                    'order_id' => $transcriptId,
                                    'user_id' => $telegramuser->id,
                                    'email' => $telegramuser->email,
                                    'status' => $electric['content']['transactions']['status'] ?? null,
                                    'amount' => $price,
                                    'channel' => 'telegram',
                                    'type' => $transactionType,
                                    'reference' => $electric['content']['transactions']['transactionId'],
                                    'customer' => $telegramapi->thirdnumber,
                                    'paid_at' => now(),
                                ]);

                                $vtpass = getBalance();
                                ThirdWallet::query()->update([
                                    'electricity' => $vtpass['contents']['balance'],
                                    'electricity_date' => Carbon::now(),
                                ]);

                                $mailData = [
                                    'transact' => $transcriptId,
                                    'provider' => $electricity->provider,
                                    'number' => $telegramapi->thirdnumber,
                                    'amount' => $price,
                                    'token' => $electric['token'],
                                ];

                                //End user session
                                TelegramApi::where('telegram_username', $username)->delete();

                                // Send Mail to user
                                Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.electricity', $transactionType . ' Successful'));
                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.electrictopup', compact('mailData'))->render(),
                                ]);
                            } elseif (isset($electric['code']) && $electric['code'] == '016') {
                                // Wallet balance added on a failure
                                // $wallet->increment('current_balance', $price);

                                Transaction::create([
                                    'order_id' => $transcriptId,
                                    'user_id' => $telegramuser->id,
                                    'email' => $telegramuser->email,
                                    'status' => $electric['content']['transactions']['status'],
                                    'amount' => $price,
                                    'channel' => 'telegram',
                                    'type' => $transactionType,
                                    'reference' => $electric['content']['transactions']['transactionId'],
                                    'customer' => $telegramapi->thirdnumber,
                                    'paid_at' => now(),
                                ]);

                                $mailData = [
                                    'transact' => $transcriptId,
                                    'network' => $electricity->provider,
                                    'number' => $telegramapi->thirdnumber,
                                    'amount' => $price,
                                    'transactionType' => $transactionType
                                ];

                                //End user session
                                TelegramApi::where('telegram_username', $username)->delete();

                                Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.fail', $mailData['transactionType'] . ' Failed'));
                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                                ]);
                            } else {
                                // Wallet Increase
                                // $wallet->increment('current_balance', $price);

                                //End user session
                                TelegramApi::where('telegram_username', $username)->delete();

                                Telegram::sendMessage([
                                    'chat_id' => $chatId,
                                    'text' => view('template.telegram.servicesdown')->render(),
                                ]);
                            }
                        }
                    }
                } elseif (in_array($text, ['0', '00', 'cancel'])) {
                    TelegramApi::where('telegram_username', $username)->delete();
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => "Thank you for using our service. Goodbye!",
                    ]);
                } else {
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => "I'm sorry, I didn't understand. Do you want to transact? If yes, type 'Hello'.",
                    ]);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
