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
    private function sendInsufficientBalance($number, $balance)
    {
        sendWhatsAppMessage($number, view('template.whatsapp.insufficient', ['walletBalance' => $balance])->render());
        WhatsappApi::where('whatsappNumber', $number)->delete();
    }

    private function handleTransactionResult($data, $user, $number, $wallet, $price, $transactionType, $recipient, $whatsappTemplate, $mailTemplate)
    {
        $transcriptId = Str::random(10);

        if (!isset($data) || empty($data)) {
            $status = 'Cancelled';
            $mailTemplateType = 'fail';
        } elseif ((isset($data['statuscode']) && $data['statuscode'] == '100') || (isset($data['message']) && $data['message'] == 'success')) {
            $status = 'Processing';
            $wallet->decrement('current_balance', $price);
            $mailTemplateType = $mailTemplate;
        } else {
            $status = 'Failed';
            $mailTemplateType = 'fail';
        }

        Transaction::create([
            'order_id' => $transcriptId,
            'user_id' => $user->id,
            'email' => $user->email,
            'status' => $status,
            'amount' => $price,
            'channel' => 'whatsapp',
            'type' => $transactionType,
            'customer' => $recipient,
            'paid_at' => now(),
            'reference' => $data['content']['transactions']['transactionId'] ?? $data['details']['trans_id'] ?? null,
        ]);

        WhatsappApi::where('whatsappNumber', $number)->delete();

        $mailData = [
            'transact' => $transcriptId,
            'network' => $data['network'] ?? null,
            'datasize' => $data['datasize'] ?? null,
            'provider' => $data['provider'] ?? null,
            'number' => $recipient,
            'amount' => $price,
            'token' => $data['token'] ?? null,
            'transactionType' => $transactionType,
        ];

        Mail::to($user->email)->send(new Mailer($mailData, "template.$mailTemplateType", $transactionType . " $status"));
        sendWhatsAppMessage($number, view("template.whatsapp.$whatsappTemplate", compact('mailData'))->render());
    }

    public function whatsapp(Request $request)
    {
        $value = $request->input('entry.0.changes.0.value');

        if (!$value || !isset($value['messages'][0])) {
            return response()->json(['status' => 'ignored'], 200);
        }

        $data = $value['messages'][0];

        $number = $data['from'] ?? null;
        $type   = $data['type'] ?? null;

        if (!$number || $type !== 'text') {
            return response()->json(['status' => 'ignored'], 200);
        }

        $message = trim($data['text']['body'] ?? '');
        $messageLength = strlen($message);

        $whatsappuser = User::where('whatsappNumber', $number)->first();
        $whatsappapi  = WhatsappApi::where('whatsappNumber', $number)->first();

        /* ================= HELLO ================= */

        if (strtolower($message) === 'hello') {

            WhatsappApi::where('whatsappNumber', $number)->delete();

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['initial_greeting' => 'hello']
            );

            if ($whatsappuser) {
                $response = view('template.whatsapp.first', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'referral'  => env('APP_URL') . '/auth/signup/' . $whatsappuser->referral
                ])->render();
            } else {
                $response = view('template.whatsapp.nonuser')->render();
            }

            sendWhatsAppMessage($number, $response);
            return response()->json(['status' => 'ok'], 200);
        }

        /* ================= MENU OPTION 1 ================= */

        if (
            $message === '1' &&
            $whatsappapi &&
            $whatsappapi->initial_greeting === 'hello' &&
            $whatsappapi->response === null
        ) {

            if (!$whatsappuser) {
                sendWhatsAppMessage($number, 'Account not found.');
                return response()->json(['status' => 'ok'], 200);
            }

            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            if (!$wallet || $wallet->current_balance < 100) {
                sendWhatsAppMessage(
                    $number,
                    view('template.whatsapp.lowbalance', [
                        'walletBalance' => $wallet->current_balance ?? 0
                    ])->render()
                );
                WhatsappApi::where('whatsappNumber', $number)->delete();
                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'airtime', 'response' => '1']
            );

            sendWhatsAppMessage($number, view('template.whatsapp.airtime')->render());
            return response()->json(['status' => 'ok'], 200);
        }

        /* ================= SELF AIRTIME ================= */

        if ($message === '7' && $whatsappapi && $whatsappapi->type === 'airtime') {

            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['responseChoice' => 'self', 'choice' => '7']
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.selfairtime', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'walletBalance' => $wallet->current_balance
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        }

        /* ================= AMOUNT ================= */

        if (
            is_numeric($message) &&
            $messageLength >= 3 &&
            $messageLength <= 5 &&
            $whatsappapi &&
            $whatsappapi->responseChoice === 'self'
        ) {

            $amount = (float) $message;

            if ($amount < 100 || $amount > 10000) {
                sendWhatsAppMessage($number, 'Amount must be between ₦100 and ₦10,000.');
                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['amount' => $amount]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.selfairtimeamount', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'amount' => $amount
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        }

        /* ================= FALLBACK ================= */

        sendWhatsAppMessage($number, "Please reply *HELLO* to start.");
        return response()->json(['status' => 'ok'], 200);
    }


    public function whatsAppHandle(Request $request)
    {
        $value = $request->input('entry.0.changes.0.value');

        if (!$value || !isset($value['messages'][0])) {
            return response()->json(['status' => 'ignored'], 200);
        }

        $data = $value['messages'][0];

        $number = $data['from'] ?? null;
        $type   = $data['type'] ?? null;

        if (!$number || $type !== 'text') {
            return response()->json(['status' => 'ignored'], 200);
        }

        $message = trim($data['text']['body'] ?? '');
        $messageLength = strlen($message);

        $whatsappuser = User::where('whatsappNumber', $number)->first();
        $whatsappapi  = WhatsappApi::where('whatsappNumber', $number)->first();

        if (strtolower($message) === 'hello') {

            WhatsappApi::where('whatsappNumber', $number)->delete();

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['initial_greeting' => 'hello']
            );

            if ($whatsappuser) {
                $responseMessage = view('template.whatsapp.first', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'referral' => env('APP_URL') . '/auth/signup/' . $whatsappuser->referral
                ])->render();
            } else {
                $responseMessage = view('template.whatsapp.nonuser')->render();
            }

            sendWhatsAppMessage($number, $responseMessage);

            return response()->json(['status' => 'ok'], 200);
        } elseif ($message === '1' && $whatsappapi && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->response === null) {

            if (!$whatsappuser) {
                sendWhatsAppMessage($number, "No wallet attached to this number");
                return response()->json(['status' => 'ok'], 200);
            }

            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            if (!$wallet || $wallet->current_balance < 100) {
                $walletBalance = $wallet->current_balance ?? 0;

                sendWhatsAppMessage(
                    $number,
                    view('template.whatsapp.lowbalance', compact('walletBalance'))->render()
                );

                WhatsappApi::where('whatsappNumber', $number)->delete();

                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'airtime', 'response' => '1']
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.airtime')->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif ($message === '7' && $whatsappapi && $whatsappapi->type === 'airtime' && $whatsappapi->response === '1') {

            if (!$whatsappuser) {
                sendWhatsAppMessage($number, "No wallet attached to this number");
                return response()->json(['status' => 'ok'], 200);
            }

            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            if (!$wallet) {
                sendWhatsAppMessage($number, "Wallet not found");
                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['responseChoice' => 'self', 'choice' => '7']
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.selfairtime', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'walletBalance' => $wallet->current_balance
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif (is_numeric($message) && strlen($message) >= 3 && strlen($message) <= 5 && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->type === 'airtime' && $whatsappapi->response === '1' && $whatsappapi->responseChoice === 'self' && $whatsappapi->choice === '7') {

            if (!$whatsappuser) {
                sendWhatsAppMessage($number, "No wallet attached to this number");
                return response()->json(['status' => 'ok'], 200);
            }

            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            if (!$wallet) {
                sendWhatsAppMessage($number, "Wallet not found");
                return response()->json(['status' => 'ok'], 200);
            }

            $amount = (int) $message;

            if ($amount < 100 || $amount > 10000) {
                sendWhatsAppMessage(
                    $number,
                    "❌ Invalid amount.\n\nEnter an amount between *₦100 – ₦10,000*"
                );
                return response()->json(['status' => 'ok'], 200);
            }

            if ($wallet->current_balance < $amount) {
                sendWhatsAppMessage(
                    $number,
                    "❌ Insufficient balance.\n\nWallet Balance: ₦" . number_format($wallet->current_balance)
                );
                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['amount' => $amount]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.selfairtimeamount', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName' => ucfirst($whatsappuser->lName),
                    'amount' => number_format($amount),
                    'walletBalance' => number_format($wallet->current_balance)
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif (in_array($message, ['9', '10', '11', '12']) && $whatsappapi && !empty($whatsappapi->amount) && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'airtime') {
            // Map message input to network name
            $networks = [
                '9'  => 'MTN',
                '10' => 'Airtel',
                '11' => 'Glo',
                '12' => '9 Mobile',
            ];

            $networkName = $networks[$message] ?? null;

            if (!$networkName) {
                sendWhatsAppMessage($number, "Invalid network selection. Please try again.");
                return response()->json(['status' => 'ok'], 200);
            }

            // Fetch network service info safely
            $networkData = Airtimeprice::where('network', $networkName)->first();

            if (!$networkData) {
                sendWhatsAppMessage($number, "Service data not found for $networkName. Please contact support.");
                return response()->json(['status' => 'ok'], 200);
            }

            // Update the session for this WhatsApp number
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'network' => $networkName,
                    'service_id' => $networkData->service_id,
                    'requestType' => $networkData->service_type,
                ]
            );

            // Send confirmation message to user
            $responseMessage = view('template.whatsapp.selfconfirm', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
                'network'   => $networkName,
                'amount'    => $whatsappapi->amount,
            ])->render();

            sendWhatsAppMessage($number, $responseMessage);

            return response()->json(['status' => 'ok'], 200);
        } elseif ($message === '8' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'airtime', 'response' => $message]
            );

            $responseMessage = view('template.whatsapp.thirdairtime', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render();

            sendWhatsAppMessage($number, $responseMessage);

            return response()->json(['status' => 'ok'], 200);
        } elseif (is_numeric($message) && strlen($message) === 11 && $whatsappapi && $whatsappapi->type === 'airtime' && $whatsappapi->response === '8') {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'responseChoice' => 'third',
                    'thirdnumber'    => $message
                ]
            );

            $responseMessage = view('template.whatsapp.thirdairtimenetwork', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render();

            sendWhatsAppMessage($number, $responseMessage);

            return response()->json(['status' => 'ok'], 200);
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

            $networkData = Airtimeprice::where('network', $networkName)->first();

            if ($networkData) {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    [
                        'network'     => $networkName,
                        'service_id'  => $networkData->service_id,
                        'requestType' => $networkData->service_type
                    ]
                );

                $responseMessage = view('template.whatsapp.thirdairtimeamount', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                ])->render();

                sendWhatsAppMessage($number, $responseMessage);
            }

            return response()->json(['status' => 'ok'], 200);
        } elseif (is_numeric($message) && ($messageLength >= 3 && $messageLength <= 5) && $whatsappapi && $whatsappapi->network && $whatsappapi->thirdnumber && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'airtime' && $whatsappapi->responseChoice === 'third') {
            $amount = (float)$message;

            if ($amount >= 100 && $amount <= 10000) {
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['amount' => $amount]
                );

                $responseMessage = view('template.whatsapp.thirdconfirm', [
                    'firstName'       => ucfirst($whatsappuser->fName),
                    'lastName'        => ucfirst($whatsappuser->lName),
                    'amount'          => $amount,
                    'selectedNetwork' => $whatsappapi->network,
                ])->render();

                sendWhatsAppMessage($number, $responseMessage);
            } else {
                sendWhatsAppMessage($number, 'The amount must be between 100 and 10000.');
            }

            return response()->json(['status' => 'ok'], 200);
        } elseif ($message === '2' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->response === null) {
            // Safety check: user must exist
            if (! $whatsappuser) {
                sendWhatsAppMessage($number, "Please register to continue.");
                return response()->json(['status' => 'ok'], 200);
            }

            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            if (! $wallet) {
                sendWhatsAppMessage($number, "No wallet attached to this number.");
                return response()->json(['status' => 'ok'], 200);
            }

            if ($wallet->current_balance < 100) {
                $walletBalance = $wallet->current_balance;

                sendWhatsAppMessage(
                    $number,
                    view('template.whatsapp.lowbalance', compact('walletBalance'))->render()
                );

                // End session
                WhatsappApi::where('whatsappNumber', $number)->delete();

                return response()->json(['status' => 'ok'], 200);
            }

            // Update session → DATA flow
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'type'     => 'data',
                    'response' => $message
                ]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.data')->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif ($message === '17' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
            // Safety check
            if (! $whatsappuser) {
                sendWhatsAppMessage($number, "Please register to continue.");
                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'responseChoice' => 'self',
                    'choice'         => $message
                ]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.selfdata', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif (in_array($message, ['19', '20', '21', '22'], true) && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'self') {
            if (! $whatsappuser) {
                sendWhatsAppMessage($number, "Please register to continue.");
                return response()->json(['status' => 'ok'], 200);
            }

            if ($message === '19') {
                $networkName = 'MTN';
            } elseif ($message === '20') {
                $networkName = 'Airtel';
            } elseif ($message === '21') {
                $networkName = 'Glo';
            } else {
                $networkName = '9 Mobile';
            }

            $networkData = Dataprice::where('network', $networkName)->get();
            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            if ($networkData->isEmpty() || ! $wallet) {
                sendWhatsAppMessage($number, "Unable to fetch data plans. Try again later.");
                return response()->json(['status' => 'ok'], 200);
            }

            $listMessage = '';
            $walletBalance = $wallet->current_balance;

            foreach ($networkData as $index => $data) {
                $price = ($whatsappuser->role === '007')
                    ? $data->agentPrice
                    : $data->price;

                $listMessage .= ($index + 23) . ". *{$data->datasize} - {$data->validity} NGN {$price}*\n";

                $serviceId = $data->service_id;
                $requestType = $data->requestType;
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'network'     => $networkName,
                    'service_id'  => $serviceId,
                    'requestType' => $requestType
                ]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.selfdatanetwork', [
                    'message'       => $listMessage,
                    'network'       => $networkName,
                    'walletBalance' => $walletBalance
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif (in_array($message, ['23', '24', '25', '26', '27', '28', '29', '30', '31', '32'], true) && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'self') {
            if (! $whatsappuser) {
                sendWhatsAppMessage($number, "Please register to continue.");
                return response()->json(['status' => 'ok'], 200);
            }

            $networkLimits = [
                'MTN'      => 6,
                'Airtel'   => 7,
                'Glo'      => 6,
                '9 Mobile' => 10,
            ];

            $network = $whatsappapi->network;

            if (! isset($networkLimits[$network])) {
                sendWhatsAppMessage($number, "Invalid network selection.");
                return response()->json(['status' => 'ok'], 200);
            }

            $maxOption = 22 + $networkLimits[$network];

            if ((int) $message < 23 || (int) $message > $maxOption) {
                sendWhatsAppMessage($number, "Invalid option selected.");
                return response()->json(['status' => 'ok'], 200);
            }

            $optionIndex = (int) $message - 23;

            $selectedData = Dataprice::where('network', $network)
                ->skip($optionIndex)
                ->first();

            if (! $selectedData) {
                sendWhatsAppMessage($number, "Invalid option selected.");
                return response()->json(['status' => 'ok'], 200);
            }

            $price = ($whatsappuser->role === '007')
                ? $selectedData->agentPrice
                : $selectedData->price;

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['productCode' => $selectedData->productCode]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.selfdataconfirm', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'amount'    => $price,
                    'datasize'  => $selectedData->datasize,
                    'validity'  => $selectedData->validity,
                    'network'   => $selectedData->network
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif ($message === '18' && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
            if (! $whatsappuser) {
                sendWhatsAppMessage($number, "Please register to continue.");
                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'responseChoice' => 'third',
                    'choice' => $message
                ]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.thirddata', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif (is_numeric($message) && strlen($message) === 11 && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2' && $whatsappapi->responseChoice === 'third') {
            if (! $whatsappuser) {
                sendWhatsAppMessage($number, "Please register to continue.");
                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['thirdnumber' => $message]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.thirddatanetwork', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif (in_array($message, ['33', '34', '35', '36']) && $whatsappapi && $whatsappapi->type === 'data' && $whatsappapi->response === '2' && $whatsappapi->responseChoice === 'third') {
            if (! $whatsappuser) {
                sendWhatsAppMessage($number, "Please register to continue.");
                return response()->json(['status' => 'ok'], 200);
            }

            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            if (! $wallet) {
                sendWhatsAppMessage($number, "No wallet attached to this account.");
                return response()->json(['status' => 'ok'], 200);
            }

            $networkMap = [
                '33' => 'MTN',
                '34' => 'Airtel',
                '35' => 'Glo',
                '36' => '9 Mobile',
            ];

            $networkName = $networkMap[$message];

            $networkData = Dataprice::where('network', $networkName)->get();

            if ($networkData->isEmpty()) {
                sendWhatsAppMessage($number, "No data plans available for this network.");
                return response()->json(['status' => 'ok'], 200);
            }

            $listMessage = '';
            foreach ($networkData as $key => $data) {
                $price = ($whatsappuser->role == 007)
                    ? $data->agentPrice
                    : $data->price;

                $listMessage .= ($key + 37) . ". *{$data->datasize} - {$data->validity} NGN {$price}*\n";
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'network'      => $networkName,
                    'service_id'   => $networkData->first()->service_id,
                    'requestType'  => $networkData->first()->requestType,
                ]
            );

            sendWhatsAppMessage(
                $number,
                view('template.whatsapp.thirdselectnetwork', [
                    'message'       => $listMessage,
                    'network'       => $networkName,
                    'walletBalance' => $wallet->current_balance,
                ])->render()
            );

            return response()->json(['status' => 'ok'], 200);
        } elseif (in_array($message, ['37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47']) && $whatsappapi && $whatsappapi->choice && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'data' && $whatsappapi->responseChoice === 'third') {

            $network = $whatsappapi->network;
            $startOption = 37;
            $option = (int)$message - $startOption;

            // Define allowed ranges per network
            $ranges = [
                'MTN'      => 42,
                'Airtel'   => 43,
                'Glo'      => 42,
                '9 Mobile' => 46,
            ];

            if (!isset($ranges[$network]) || $message > $ranges[$network]) {
                sendWhatsAppMessage($number, "Invalid option selected");
                return;
            }

            $selectedData = Dataprice::where('network', $network)
                ->orderBy('id')
                ->skip($option)
                ->first();

            if (!$selectedData) {
                sendWhatsAppMessage($number, "Invalid option selected");
                return;
            }

            // Correct role check
            $price = ($whatsappuser->role == '007')
                ? $selectedData->agentPrice
                : $selectedData->price;

            $responseMessage = view('template.whatsapp.thirddataconfirm', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
                'amount'    => $price,
                'datasize'  => $selectedData->datasize,
                'validity'  => $selectedData->validity,
                'network'   => $selectedData->network,
            ])->render();

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['productCode' => $selectedData->productCode]
            );

            sendWhatsAppMessage($number, $responseMessage);
        } elseif ($message === '3' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->response === null) {

            // Fetch all electricity providers, ordered by provider name
            $electricData = Electricity::orderBy('provider')->get();

            // Update WhatsApp API state
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'electric', 'response' => $message]
            );

            if ($electricData->isNotEmpty()) {
                $providerMessage = '';

                foreach ($electricData as $key => $data) {
                    $provider = $data->provider;
                    $region = $data->region;

                    $providerMessage .= ($key + 1) . '. *' . $provider . '* - _' . $region . "_\n";
                }

                $responseMessage = view('template.whatsapp.eletricselect', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'message'   => $providerMessage
                ])->render();

                // Send the list to the user
                sendWhatsAppMessage($number, $responseMessage);
            } else {
                // Handle case where no providers exist
                sendWhatsAppMessage($number, "Sorry, no electricity providers are available at the moment.");
            }
        } elseif (in_array($message, ['1', '2', '3', '4', '5']) && $whatsappapi && $whatsappapi->type == 'electric' && $whatsappapi->response == '3') {
            // Fetch all electricity providers in the same order as the list sent to the user
            $electricDataList = Electricity::orderBy('provider')->get();

            // Adjust index to start from 0
            $optionIndex = intval($message) - 1;

            if (isset($electricDataList[$optionIndex])) {
                $selectedElectric = $electricDataList[$optionIndex];

                // Update WhatsApp API with the selected service
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['service_id' => $selectedElectric->service_id]
                );

                // Prepare response for the selected provider
                $responseMessage = view('template.whatsapp.electric', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'provider'  => $selectedElectric->provider,
                    'region'    => $selectedElectric->region,
                ])->render();

                sendWhatsAppMessage($number, $responseMessage);
            } else {
                // Handle invalid selection
                sendWhatsAppMessage($number, 'Invalid option selected. Please check your options again.');
            }
        } elseif ($message && $whatsappapi && $whatsappapi->type === 'electric' && !$whatsappapi->requestType && !$whatsappapi->meterNumber) {
            // Remove any "hello" pattern from message
            $cleanMessage = trim(preg_replace('/\bhello\d*\b/i', '', $message));

            if (is_numeric($cleanMessage)) {
                $electricVent = getelect($cleanMessage, $whatsappapi->service_id);

                if ($electricVent['code'] === '000') {
                    $customerName = $electricVent['content']['Customer_Name'];

                    // Update WhatsApp API with meter number and customer name
                    WhatsappApi::updateOrCreate(
                        ['whatsappNumber' => $number],
                        [
                            'requestType' => $customerName,
                            'meterNumber' => $cleanMessage, // clearer name than thirdnumber
                        ]
                    );

                    $responseMessage = view('template.whatsapp.eletricamount', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName'  => ucfirst($whatsappuser->lName),
                        'customer'  => $customerName,
                    ])->render();

                    sendWhatsAppMessage($number, $responseMessage);
                } else {
                    sendWhatsAppMessage($number, 'Check your Meter Number');
                }
            } else {
                sendWhatsAppMessage($number, 'Only numeric meter number is allowed');
            }
        } elseif (is_numeric($message) && $whatsappapi && $whatsappapi->requestType && $whatsappapi->meterNumber && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'electric') {
            $amount = (float) $message;

            if ($amount >= 100) {
                // Save the amount
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['amount' => $amount]
                );

                // Fetch electricity provider details
                $elect = Electricity::where('service_id', $whatsappapi->service_id)->first();

                if ($elect) {
                    $responseMessage = view('template.whatsapp.electricconfirm', [
                        'firstName' => ucfirst($whatsappuser->fName),
                        'lastName'  => ucfirst($whatsappuser->lName),
                        'amount'    => $amount,
                        'provider'  => $elect->provider,
                    ])->render();

                    sendWhatsAppMessage($number, $responseMessage);
                } else {
                    sendWhatsAppMessage($number, 'Could not find electricity provider details. Please try again.');
                }
            } else {
                sendWhatsAppMessage($number, 'Amount needs to be greater than NGN *100* Naira');
            }
        } elseif ($message === '4' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello' && $whatsappapi->response === null) {
            // Fetch the user's wallet
            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();

            if (!$wallet) {
                // Handle case if wallet is not found
                sendWhatsAppMessage($number, 'Wallet not found. Please contact support.');
                return;
            }

            // Render the wallet info template
            $responseMessage = view('template.whatsapp.account', [
                'firstName'     => ucfirst($whatsappuser->fName),
                'lastName'      => ucfirst($whatsappuser->lName),
                'walletBalance' => $wallet->current_balance,
            ])->render();

            // Update WhatsApp API state
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'wallet', 'response' => $message]
            );

            // Send the message
            sendWhatsAppMessage($number, $responseMessage);
        } elseif ($message === '48' && $whatsappapi && $whatsappapi->type === 'wallet' && $whatsappapi->response === '4') {
            // Fetch user's virtual account
            $account = Account::where('user_id', $whatsappuser->id)->first();

            if ($account) {
                $responseMessage = view('template.whatsapp.virtualaccount', [
                    'firstName'     => ucfirst($whatsappuser->fName),
                    'lastName'      => ucfirst($whatsappuser->lName),
                    'accountNumber' => $account->account_number,
                    'accountName'   => $account->account_name,
                    'bankName'      => $account->bank_name,
                ])->render();
            } else {
                // User does not have a virtual account
                $responseMessage = view('template.whatsapp.nonvirtualaccount', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                ])->render();
            }

            // Clear the WhatsApp API session/state
            WhatsappApi::where('whatsappNumber', $number)->delete();

            // Send the message
            sendWhatsAppMessage($number, $responseMessage);
        } elseif ($message === '49' && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->initial_greeting === 'hello') {
            // Update or create WhatsApp session for transaction
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'type'     => 'transaction',
                    'response' => $message
                ]
            );

            // Render transaction menu/message
            $responseMessage = view('template.whatsapp.transact', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render();

            // Send message to user
            sendWhatsAppMessage($number, $responseMessage);
        } elseif ((filter_var($message, FILTER_VALIDATE_EMAIL)) || Str::length($message) === 10 && $whatsappapi && $whatsappapi->whatsappNumber === $number && $whatsappapi->type === 'transaction' && $whatsappapi->response === '49') {
            // Fetch transactions by email or order ID
            $transactions = Transaction::where(function ($query) use ($message) {
                $query->where('email', $message)
                    ->orWhere('order_id', $message);
            })->orderByDesc('created_at')
                ->take(10) // limit to 10 most recent
                ->get();

            // Clear session
            WhatsappApi::where('whatsappNumber', $number)->delete();

            if ($transactions->isNotEmpty()) {
                // Render transaction details view
                $responseMessage = view('template.whatsapp.transactview', compact('transactions'))->render();
            } else {
                // No transaction found message
                $responseMessage = 'No transaction found for this email or transaction ID. *00* or *0* to cancel';
            }

            // Send message to user
            sendWhatsAppMessage($number, $responseMessage);
        } elseif (strtolower($message) === 'confirm' && $whatsappapi && $whatsappapi->whatsappNumber === $number && ($whatsappapi->amount || $whatsappapi->network || $whatsappapi->productCode || $whatsappapi->thirdnumber)) {

            $transcriptId = Str::random(10);
            $wallet = Wallet::where('user_id', $whatsappuser->id)->first();
            $recipientNumber = $whatsappapi->responseChoice === 'self' ? $whatsappuser->number : $whatsappapi->thirdnumber;
            $network = $whatsappapi->network;

            if ($whatsappapi->type === 'airtime') {
                $price = $whatsappapi->amount;
                $transactionType = "$network Airtime Top Up";

                if ($wallet->current_balance < $price) {
                    $this->sendInsufficientBalance($number, $wallet->current_balance);
                    return;
                }

                $airtimeData = dataArtime("phoneNumber", $recipientNumber, $network, $price, $whatsappapi->service_id, $whatsappapi->requestType);
                $amountToStore = $whatsappuser->role == 007 ? $price * 0.985 : $price;

                if (!isset($airtimeData) || empty($airtimeData)) {
                    $status = 'Cancelled';
                    $mailTemplateType = 'fail';
                    $whatsappTemplate = 'fail';
                } elseif ((isset($airtimeData['message']) && $airtimeData['message'] == 'success')) {
                    $status = 'Successful';
                    $wallet->decrement('current_balance', $price);
                    $mailTemplateType = 'airtime';
                    $whatsappTemplate = 'airtimetopup';
                } else {
                    $status = 'Services Down';
                    $mailTemplateType = 'servicesdown';
                    $whatsappTemplate = 'servicesdown';
                }

                Transaction::create([
                    'order_id' => $transcriptId,
                    'user_id' => $whatsappuser->id,
                    'email' => $whatsappuser->email,
                    'status' => $status,
                    'amount' => $amountToStore,
                    'channel' => 'whatsapp',
                    'type' => $transactionType,
                    'reference' => $airtimeData['details']['trans_id'],
                    'customer' => $recipientNumber,
                    'paid_at' => now(),
                ]);

                // Update third-party wallet balance
                if (isset($airtimeBalance['details']['balance'])) {
                    ThirdWallet::query()->update([
                        'airtime' => $airtimeBalance['details']['balance'],
                        'airtime_date' => Carbon::now(),
                    ]);
                }

                // End user session
                WhatsappApi::where('whatsappNumber', $number)->delete();

                $mailData = [
                    'transact' => $transcriptId,
                    'network' => $network,
                    'number' => $recipientNumber,
                    'amount' => $amountToStore,
                ];

                Mail::to($whatsappuser->email)->send(new Mailer($mailData, "template.$mailTemplateType", $transactionType . " $status"));
                sendWhatsAppMessage($number, view("template.whatsapp.$whatsappTemplate", compact('mailData'))->render());
            } elseif ($whatsappapi->type === 'data') {
                $dataInfo = Dataprice::where('service_id', $whatsappapi->service_id)
                    ->where('productCode', $whatsappapi->productCode)
                    ->first();
                $price = $whatsappuser->role == 007 ? $dataInfo->agentPrice : $dataInfo->price;
                $transactionType = $dataInfo->datasize . ' ' . $whatsappapi->network . ' Data Top Up';

                if ($wallet->current_balance < $price) {
                    $this->sendInsufficientBalance($number, $wallet->current_balance);
                    return;
                }

                $data = getdata($whatsappapi->service_id, $whatsappapi->productCode, $recipientNumber);

                $transaction = Transaction::create([
                    'order_id' => $transcriptId,
                    'user_id' => $whatsappuser->id,
                    'email' => $whatsappuser->email,
                    'status' => $status,
                    'amount' => $price,
                    'channel' => 'whatsapp',
                    'type' => $transactionType,
                    'tracking' => $data['orderid'],
                    'customer' => $recipientNumber,
                    'paid_at' => now(),
                ]);

                if (empty($data) || !isset($data['statuscode'])) {
                    $status = 'Cancelled';
                    $mailTemplateType = 'fail';
                    $whatsappTemplate = 'fail';
                    $transaction;
                } elseif ((isset($data['statuscode']) && $data['statuscode'] == '100')) {
                    $status = 'Successful';
                    $wallet->decrement('current_balance', $price);
                    $mailTemplateType = 'data';
                    $whatsappTemplate = 'datatopup';
                    $transaction;
                } else {
                    $status = 'Services Down';
                    $mailTemplateType = 'servicesdown';
                    $whatsappTemplate = 'servicesdown';
                }

                // Update third-party wallet balance
                if (isset($data['walletbalance'])) {
                    ThirdWallet::query()->update([
                        'data' => $data['walletbalance'],
                        'data_date' => Carbon::now(),
                    ]);
                }

                $mailData = [
                    'transact' => $transcriptId,
                    'network' => $network,
                    'datasize' => $dataInfo->datasize,
                    'validity' => $dataInfo->validity,
                    'number' => $recipientNumber,
                    'amount' => $price,
                ];

                Mail::to($whatsappuser->email)->send(new Mailer($mailData, "template.$mailTemplateType", $transactionType . " $status"));
                sendWhatsAppMessage($number, view("template.whatsapp.$whatsappTemplate", compact('mailData'))->render());
            } elseif ($whatsappapi->type === 'electric') {
                $electricity = Electricity::where('service_id', $whatsappapi->service_id)->first();
                $price = $whatsappapi->amount;
                $transactionType = $electricity->provider . ' Electricity Top Up';

                if ($wallet->current_balance < $price) {
                    $this->sendInsufficientBalance($number, $wallet->current_balance);
                    return;
                }

                $electric = payelect($whatsappapi->service_id, $whatsappapi->thirdnumber, $price, $whatsappuser->number);
                $this->handleTransactionResult($electric, $whatsappuser, $number, $wallet, $price, $transactionType, $whatsappapi->thirdnumber, 'electrictopup', 'template.electricity');
            }
        } elseif (in_array(strtolower($message), ['0', '00', 'cancel'])) {
            WhatsappApi::where('whatsappNumber', $number)->delete();
            // $whatsAppService->whatsApp($number, "Thank you for using our service. Goodbye!");
            sendWhatsAppMessage($number, "Thank you for using our service. Goodbye!");
        } else {
            // Send error message
            // $whatsAppService->whatsApp($number, 'I\'m sorry, I didn\'t understand that. Do you want to transact? If yes, type "*Hello*"');
            sendWhatsAppMessage($number, 'I\'m sorry, I didn\'t understand that. Do you want to transact? If yes, type "*Hello*"');
        }

        // Return response
        return response()->json($data, 200);
    }



    public function verify(Request $request)
    {
        $verifyToken = env('WHATSAPP_VERIFY_TOKEN');

        if (
            $request->get('hub_mode') === 'subscribe' &&
            $request->get('hub_verify_token') === $verifyToken
        ) {
            return response($request->get('hub_challenge'), 200);
        }

        return response('Verification failed', 403);
    }

    /**
     * HANDLE incoming messages (POST)
     */

    public function handle(Request $request)
    {

        // Log::info('Call Webhook Payload', $request->all());

        $value = $request->input('entry.0.changes.0.value');

        if (!$value || !isset($value['messages'][0])) {
            return response()->json(['status' => 'ignored'], 200);
        }

        $message = $value['messages'][0];

        $from = $message['from'] ?? null;
        $type = $message['type'] = $message['text']['body'] ?? null;

        // Log only from and type
        Log::info('Incoming message simplified', [
            'from' => $from,
            'type' => $type,
        ]);

        // Handle based on type
        // switch ($type) {
        //     case 'text':
        //         $text = $message['text']['body'] ?? '';
        //         Log::info("Text message from {$from}: {$text}");
        //         break;

        //     case 'image':
        //         $imageId = $message['image']['id'] ?? '';
        //         Log::info("Image message from {$from}, media ID: {$imageId}");
        //         break;

        //     case 'audio':
        //         $audioId = $message['audio']['id'] ?? '';
        //         Log::info("Audio message from {$from}, media ID: {$audioId}");
        //         break;

        //     case 'video':
        //         $videoId = $message['video']['id'] ?? '';
        //         Log::info("Video message from {$from}, media ID: {$videoId}");
        //         break;

        //     case 'sticker':
        //         $stickerId = $message['sticker']['id'] ?? '';
        //         Log::info("Sticker message from {$from}, media ID: {$stickerId}");
        //         break;

        //     default:
        //         Log::info("Other message type from {$from}: {$type}");
        //         break;
        // }

        return response()->json(['status' => 'ok'], 200);
    }

    // public function handle(Request $request)
    // {
    //     $value = $request->input('entry.0.changes.0.value');

    //     if (!$value) {
    //         return response()->json(['status' => 'ignored'], 200);
    //     }

    //     // Handle messages
    //     if (isset($value['messages'][0])) {
    //         $message = $value['messages'][0];

    //         $from = $message['from'] ?? null;
    //         $type = $message['type'] ?? null; // Correctly get the type

    //         Log::info('Incoming message simplified', [
    //             'from' => $from,
    //             'type' => $type,
    //         ]);

    //         switch ($type) {
    //             case 'text':
    //                 $text = $message['text']['body'] ?? '';
    //                 Log::info("Text message from {$from}: {$text}");
    //                 break;

    //             case 'image':
    //                 $imageId = $message['image']['id'] ?? '';
    //                 Log::info("Image message from {$from}, media ID: {$imageId}");
    //                 break;

    //             case 'audio':
    //                 $audioId = $message['audio']['id'] ?? '';
    //                 Log::info("Audio message from {$from}, media ID: {$audioId}");
    //                 break;

    //             case 'video':
    //                 $videoId = $message['video']['id'] ?? '';
    //                 Log::info("Video message from {$from}, media ID: {$videoId}");
    //                 break;

    //             case 'sticker':
    //                 $stickerId = $message['sticker']['id'] ?? '';
    //                 Log::info("Sticker message from {$from}, media ID: {$stickerId}");
    //                 break;

    //             default:
    //                 Log::info("Other message type from {$from}: {$type}");
    //                 break;
    //         }
    //     }

    //     // Handle calls
    //     if (isset($value['calls'][0])) {
    //         $call = $value['calls'][0];

    //         $from = $call['from'] ?? null;
    //         $callType = $call['type'] ?? null; // 'voice', 'video', 'missed'

    //         Log::info("Incoming WhatsApp call from {$from}, type: {$callType}");
    //     }

    //     return response()->json(['status' => 'ok'], 200);
    // }


}
