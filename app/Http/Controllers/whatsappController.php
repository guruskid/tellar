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
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Services\BotAiService;
use App\Services\BotTransactionConcierge;

class whatsappController extends Controller
{
    /**
     * Verify the Meta/WhatsApp webhook subscription request.
     */
    public function verify(Request $request)
    {
        $verifyToken = config('services.whatsapp.verify_token');

        if (
            $request->get('hub_mode') === 'subscribe' &&
            $verifyToken &&
            hash_equals((string) $verifyToken, (string) $request->get('hub_verify_token'))
        ) {
            return response($request->get('hub_challenge'), 200);
        }

        return response('Verification failed', 403);
    }

    public function whatsAppHandle(Request $request)
    {
        $appSecret = (string) config('services.whatsapp.app_secret', '');
        $signature = (string) $request->header('X-Hub-Signature-256', '');

        if ($appSecret === '') {
            Log::critical('WhatsApp webhook app secret is not configured');

            return response()->json(['status' => 'webhook_not_configured'], 503);
        }

        $expectedSignature = 'sha256='.hash_hmac('sha256', $request->getContent(), $appSecret);
        if (! hash_equals($expectedSignature, $signature)) {
            return response()->json(['status' => 'invalid_signature'], 403);
        }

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

        // FIX: message and messageLength are extracted here at the top and used throughout —
        // no inner isset($data['message']) block needed.
        $rawMessage    = trim($data['text']['body'] ?? '');
        $message       = strtolower($rawMessage);
        $messageLength = strlen($message);

        // ── Lookup DB records ─────────────────────────────────────────────────────
        $whatsappuser = User::where('whatsappNumber', $number)->first();
        $whatsappapi  = WhatsappApi::where('whatsappNumber', $number)->first();

        // ── Cancel / exit ─────────────────────────────────────────────────────────
        if (in_array($message, ['0', '00', 'cancel'])) {
            WhatsappApi::where('whatsappNumber', $number)->delete();
            sendWhatsAppMessage($number, "Thank you for using our service. Goodbye!");
            return response()->json(['status' => 'ok'], 200);
        }

        // ── "hello" greeting ──────────────────────────────────────────────────────
        if ($message === 'hello') {
            if ($whatsappuser) {
                WhatsappApi::where('whatsappNumber', $number)->delete();
                // FIX: initial_greeting goes in the VALUES array, not the search key array
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['initial_greeting' => $message]
                );
                sendWhatsAppMessage($number, view('template.whatsapp.first', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'referral'  => config('app.url') . '/auth/signup/' . $whatsappuser->referral,
                ])->render());
            } else {
                sendWhatsAppMessage($number, view('template.whatsapp.nonuser')->render());
            }
            return response()->json(['status' => 'ok'], 200);
        }

        // ── Guard: user must exist and have said hello ────────────────────────────
        if (!$whatsappuser || !$whatsappapi || $whatsappapi->initial_greeting !== 'hello') {
            $reply = app(BotAiService::class)->reply($rawMessage, 'whatsapp', $number);
            sendWhatsAppMessage($number, $reply ?? "I'm sorry, I didn't understand that. Do you want to transact? If yes, type *Hello*");
            return response()->json(['status' => 'ok'], 200);
        }

        // ── Wallet reference (used in many places) ────────────────────────────────
        $wallet  = Wallet::where('user_id', $whatsappuser->id)->first();
        $isAgent = ($whatsappuser->isAgent());

        // ════════════════════════════════════════════════════════════════════════════
        // MAIN MENU
        // ════════════════════════════════════════════════════════════════════════════

        // ── Option 1 – Airtime ────────────────────────────────────────────────────
        if ($message === '1' && $whatsappapi->response === null) {
            if (!$wallet) {
                sendWhatsAppMessage($number, "No wallet attached to this number.");
                return response()->json(['status' => 'ok'], 200);
            }
            if ($wallet->current_balance < 100) {
                $walletBalance = $wallet->current_balance;
                sendWhatsAppMessage($number, view('template.whatsapp.lowbalance', compact('walletBalance'))->render());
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

        // ── Option 2 – Data ───────────────────────────────────────────────────────
        if ($message === '2' && $whatsappapi->response === null) {
            if (!$wallet) {
                sendWhatsAppMessage($number, "No wallet attached to this number.");
                return response()->json(['status' => 'ok'], 200);
            }
            if ($wallet->current_balance < 100) {
                $walletBalance = $wallet->current_balance;
                sendWhatsAppMessage($number, view('template.whatsapp.lowbalance', compact('walletBalance'))->render());
                WhatsappApi::where('whatsappNumber', $number)->delete();
                return response()->json(['status' => 'ok'], 200);
            }
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'data', 'response' => '2']
            );
            sendWhatsAppMessage($number, view('template.whatsapp.data')->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // ── Option 3 – Electricity ────────────────────────────────────────────────
        if ($message === '3' && $whatsappapi->response === null) {
            $electricData = Electricity::all();
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'electric', 'response' => '3']
            );
            if ($electricData->isNotEmpty()) {
                // FIX: use separate variable, not $message
                $listText = '';
                foreach ($electricData as $key => $data) {
                    $listText .= ($key + 1) . '. *' . $data->provider . '* - _' . $data->region . "_\n";
                }
                sendWhatsAppMessage($number, view('template.whatsapp.eletricselect', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'message'   => $listText,
                ])->render());
            }
            return response()->json(['status' => 'ok'], 200);
        }

        // ── Option 4 – Wallet / Account ───────────────────────────────────────────
        if ($message === '4' && $whatsappapi->response === null) {
            if (!$wallet) {
                sendWhatsAppMessage($number, "No wallet found. Please complete your profile.");
                return response()->json(['status' => 'ok'], 200);
            }
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'wallet', 'response' => '4']
            );
            sendWhatsAppMessage($number, view('template.whatsapp.account', [
                'firstName'     => ucfirst($whatsappuser->fName),
                'lastName'      => ucfirst($whatsappuser->lName),
                'walletBalance' => $wallet->current_balance,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // AIRTIME FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // 7 – Buy for self
        if ($message === '7' && $whatsappapi->type === 'airtime' && $whatsappapi->response === '1') {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['responseChoice' => 'self', 'choice' => '7']
            );
            sendWhatsAppMessage($number, view('template.whatsapp.selfairtime', [
                'firstName'     => ucfirst($whatsappuser->fName),
                'lastName'      => ucfirst($whatsappuser->lName),
                'walletBalance' => $wallet ? $wallet->current_balance : 0,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Amount for self airtime
        if (
            is_numeric($message)
            && $messageLength >= 3
            && $messageLength <= 5
            && $whatsappapi->type === 'airtime'
            && $whatsappapi->response === '1'
            && $whatsappapi->responseChoice === 'self'
            && $whatsappapi->choice === '7'
            && $whatsappapi->amount === null
        ) {
            $amount = (float) $message;
            if ($amount < 100 || $amount > 10000) {
                sendWhatsAppMessage($number, 'The amount must be between 100 and 10,000.');
                return response()->json(['status' => 'ok'], 200);
            }
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['amount' => $amount]
            );
            sendWhatsAppMessage($number, view('template.whatsapp.selfairtimeamount', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
                'amount'    => $amount,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Network selection – self airtime (9–12)
        if (
            in_array($message, ['9', '10', '11', '12'])
            && $whatsappapi->type === 'airtime'
            && $whatsappapi->amount !== null
            && $whatsappapi->responseChoice === 'self'
        ) {
            $networkMap  = ['9' => 'MTN', '10' => 'Airtel', '11' => 'GLO', '12' => '9 Mobile'];
            $networkName = $networkMap[$message];
            $networkData = Airtimeprice::where('network', $networkName)->first();
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'network'     => $networkName,
                    'service_id'  => $networkData->service_id,
                    'requestType' => $networkData->service_type,
                ]
            );
            sendWhatsAppMessage($number, view('template.whatsapp.selfconfirm', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
                'network'   => $networkName,
                'amount'    => $whatsappapi->amount,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // 8 – Buy for third party
        if ($message === '8' && $whatsappapi->type === 'airtime' && $whatsappapi->response === '1') {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['response' => '8']
            );
            sendWhatsAppMessage($number, view('template.whatsapp.thirdairtime', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Phone number for third-party airtime
        if (
            is_numeric($message)
            && strlen($message) === 11
            && $whatsappapi->type === 'airtime'
            && $whatsappapi->response === '8'
        ) {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['responseChoice' => 'third', 'thirdnumber' => $message]
            );
            sendWhatsAppMessage($number, view('template.whatsapp.thirdairtimenetwork', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Network selection – third-party airtime (13–16)
        if (
            in_array($message, ['13', '14', '15', '16'])
            && $whatsappapi->type === 'airtime'
            && $whatsappapi->responseChoice === 'third'
            && $whatsappapi->thirdnumber
        ) {
            $networkMap  = ['13' => 'MTN', '14' => 'Airtel', '15' => 'GLO', '16' => '9 Mobile'];
            $networkName = $networkMap[$message];
            $networkData = Airtimeprice::where('network', $networkName)->first();
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                [
                    'network'     => $networkName,
                    'service_id'  => $networkData->service_id,
                    'requestType' => $networkData->service_type,
                ]
            );
            sendWhatsAppMessage($number, view('template.whatsapp.thirdairtimeamount', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Amount for third-party airtime
        if (
            is_numeric($message)
            && $messageLength >= 3
            && $messageLength <= 5
            && $whatsappapi->type === 'airtime'
            && $whatsappapi->responseChoice === 'third'
            && $whatsappapi->network
            && $whatsappapi->thirdnumber
            && $whatsappapi->amount === null
        ) {
            $amount = (float) $message;
            if ($amount < 100 || $amount > 10000) {
                sendWhatsAppMessage($number, 'The amount must be between 100 and 10,000.');
                return response()->json(['status' => 'ok'], 200);
            }
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['amount' => $amount]
            );
            sendWhatsAppMessage($number, view('template.whatsapp.thirdconfirm', [
                'firstName'       => ucfirst($whatsappuser->fName),
                'lastName'        => ucfirst($whatsappuser->lName),
                'amount'          => $amount,
                'selectedNetwork' => $whatsappapi->network,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // DATA FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // 17 – Self data
        if ($message === '17' && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['responseChoice' => 'self', 'choice' => '17']
            );
            sendWhatsAppMessage($number, view('template.whatsapp.selfdata', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // 18 – Third-party data
        if ($message === '18' && $whatsappapi->type === 'data' && $whatsappapi->response === '2') {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['responseChoice' => 'third', 'choice' => '18']
            );
            sendWhatsAppMessage($number, view('template.whatsapp.thirddata', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Network selection – self data (19–22)
        if (
            in_array($message, ['19', '20', '21', '22'])
            && $whatsappapi->type === 'data'
            && $whatsappapi->responseChoice === 'self'
        ) {
            $networkMap  = ['19' => 'MTN', '20' => 'Airtel', '21' => 'GLO', '22' => '9 Mobile'];
            $networkName = $networkMap[$message];
            $networkData = Dataprice::where('network', $networkName)->get();

            if ($networkData->isEmpty()) {
                sendWhatsAppMessage($number, 'No data plans found for this network.');
                return response()->json(['status' => 'ok'], 200);
            }

            // FIX: build list in separate variable, never overwrite $message
            $listText      = '';
            $service_id    = null;
            $requestType   = null;
            $walletBalance = $wallet ? $wallet->current_balance : 0;

            foreach ($networkData as $key => $data) {
                $price       = $isAgent ? $data->agentPrice : $data->price;
                $service_id  = $data->service_id;
                $requestType = $data->requestType;
                $listText   .= ($key + 23) . ". *{$data->datasize} - {$data->validity} NGN {$price}*\n";
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['network' => $networkName, 'service_id' => $service_id, 'requestType' => $requestType]
            );

            sendWhatsAppMessage($number, view('template.whatsapp.selfdatanetwork', [
                'message'       => $listText,
                'network'       => $networkName,
                'walletBalance' => $walletBalance,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Data plan selection – self data (23–32)
        if (
            is_numeric($message)
            && (int) $message >= 23
            && (int) $message <= 32
            && $whatsappapi->type === 'data'
            && $whatsappapi->responseChoice === 'self'
            && $whatsappapi->network
        ) {
            $option       = (int) $message - 23;
            $selectedData = Dataprice::where('network', $whatsappapi->network)->skip($option)->first();

            if (!$selectedData) {
                sendWhatsAppMessage($number, "Invalid option selected. Check your options again.");
                return response()->json(['status' => 'ok'], 200);
            }

            $prices = $isAgent ? $selectedData->agentPrice : $selectedData->price;

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['productCode' => $selectedData->productCode]
            );

            sendWhatsAppMessage($number, view('template.whatsapp.selfdataconfirm', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
                'amount'    => $prices,
                'datasize'  => $selectedData->datasize,
                'validity'  => $selectedData->validity,
                'network'   => $selectedData->network,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Phone number for third-party data
        if (
            is_numeric($message)
            && strlen($message) === 11
            && $whatsappapi->type === 'data'
            && $whatsappapi->responseChoice === 'third'
            && empty($whatsappapi->thirdnumber)
        ) {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['thirdnumber' => $message]
            );
            sendWhatsAppMessage($number, view('template.whatsapp.thirddatanetwork', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Network selection – third-party data (33–36)
        if (
            in_array($message, ['33', '34', '35', '36'])
            && $whatsappapi->type === 'data'
            && $whatsappapi->responseChoice === 'third'
            && $whatsappapi->thirdnumber
        ) {
            $networkMap  = ['33' => 'MTN', '34' => 'Airtel', '35' => 'GLO', '36' => '9 Mobile'];
            $networkName = $networkMap[$message];
            $networkData = Dataprice::where('network', $networkName)->get();

            if ($networkData->isEmpty()) {
                sendWhatsAppMessage($number, 'No data plans found for this network.');
                return response()->json(['status' => 'ok'], 200);
            }

            $listText      = '';
            $service_id    = null;
            $requestType   = null;
            $walletBalance = $wallet ? $wallet->current_balance : 0;

            foreach ($networkData as $key => $data) {
                $price       = $isAgent ? $data->agentPrice : $data->price;
                $service_id  = $data->service_id;
                $requestType = $data->requestType;
                $listText   .= ($key + 37) . ". *{$data->datasize} - {$data->validity} NGN {$price}*\n";
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['network' => $networkName, 'service_id' => $service_id, 'requestType' => $requestType]
            );

            sendWhatsAppMessage($number, view('template.whatsapp.thirdselectnetwork', [
                'message'       => $listText,
                'network'       => $networkName,
                'walletBalance' => $walletBalance,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Data plan selection – third-party data (37–47)
        if (
            is_numeric($message)
            && (int) $message >= 37
            && (int) $message <= 47
            && $whatsappapi->type === 'data'
            && $whatsappapi->responseChoice === 'third'
            && $whatsappapi->network
        ) {
            $option       = (int) $message - 37;
            $selectedData = Dataprice::where('network', $whatsappapi->network)->skip($option)->first();

            if (!$selectedData) {
                sendWhatsAppMessage($number, "Invalid option selected. Check your options again.");
                return response()->json(['status' => 'ok'], 200);
            }

            $prices = $isAgent ? $selectedData->agentPrice : $selectedData->price;

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['productCode' => $selectedData->productCode]
            );

            sendWhatsAppMessage($number, view('template.whatsapp.thirddataconfirm', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
                'amount'    => $prices,
                'datasize'  => $selectedData->datasize,
                'validity'  => $selectedData->validity,
                'network'   => $selectedData->network,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // ELECTRICITY FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // Provider selection (1–5) after choosing option 3
        if (
            in_array($message, ['1', '2', '3', '4', '5'])
            && $whatsappapi->type === 'electric'
            && $whatsappapi->response === '3'
        ) {
            // FIX: use sequential index instead of PK lookup
            $electricData = Electricity::all()->values()->get((int) $message - 1);

            if (!$electricData) {
                sendWhatsAppMessage($number, 'Invalid option selected. Check your options again.');
                return response()->json(['status' => 'ok'], 200);
            }

            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['service_id' => $electricData->service_id]
            );

            sendWhatsAppMessage($number, view('template.whatsapp.electric', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Meter number entry
        if (
            $whatsappapi->type === 'electric'
            && $whatsappapi->service_id
            && empty($whatsappapi->requestType)
            && empty($whatsappapi->thirdnumber)
        ) {
            if (!is_numeric($message)) {
                sendWhatsAppMessage($number, 'Only meter number is allowed.');
                return response()->json(['status' => 'ok'], 200);
            }

            $electricVent = getelect($message, $whatsappapi->service_id);

            if (isset($electricVent['code']) && $electricVent['code'] === '000') {
                $customerName = $electricVent['content']['Customer_Name'];
                WhatsappApi::updateOrCreate(
                    ['whatsappNumber' => $number],
                    ['requestType' => $customerName, 'thirdnumber' => $message]
                );
                sendWhatsAppMessage($number, view('template.whatsapp.eletricamount', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                    'customer'  => $customerName,
                ])->render());
            } else {
                sendWhatsAppMessage($number, 'Invalid meter number. Please check and try again.');
            }
            return response()->json(['status' => 'ok'], 200);
        }

        // Electricity amount
        if (
            is_numeric($message)
            && $whatsappapi->type === 'electric'
            && $whatsappapi->requestType
            && $whatsappapi->thirdnumber
            && $whatsappapi->amount === null
        ) {
            $amount = (float) $message;
            if ($amount < 100) {
                sendWhatsAppMessage($number, 'Amount must be greater than NGN *100* Naira.');
                return response()->json(['status' => 'ok'], 200);
            }
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['amount' => $amount]
            );
            $elect = Electricity::where('service_id', $whatsappapi->service_id)->first();
            sendWhatsAppMessage($number, view('template.whatsapp.electricconfirm', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
                'amount'    => $amount,
                'provider'  => $elect->provider,
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // WALLET FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // 48 – View virtual account
        if ($message === '48' && $whatsappapi->type === 'wallet' && $whatsappapi->response === '4') {
            $account = Account::where('user_id', $whatsappuser->id)->first();
            if ($account) {
                sendWhatsAppMessage($number, view('template.whatsapp.virtualaccount', [
                    'firstName'     => ucfirst($whatsappuser->fName),
                    'lastName'      => ucfirst($whatsappuser->lName),
                    'accountNumber' => $account->account_number,
                    'accountName'   => $account->account_name,
                    'bankName'      => $account->bank_name,
                ])->render());
            } else {
                sendWhatsAppMessage($number, view('template.whatsapp.nonvirtualaccount', [
                    'firstName' => ucfirst($whatsappuser->fName),
                    'lastName'  => ucfirst($whatsappuser->lName),
                ])->render());
            }
            WhatsappApi::where('whatsappNumber', $number)->delete();
            return response()->json(['status' => 'ok'], 200);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // TRANSACTION LOOKUP FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // 49 – Check transaction
        if ($message === '49' && $whatsappapi->initial_greeting === 'hello') {
            WhatsappApi::updateOrCreate(
                ['whatsappNumber' => $number],
                ['type' => 'transaction', 'response' => '49']
            );
            sendWhatsAppMessage($number, view('template.whatsapp.transact', [
                'firstName' => ucfirst($whatsappuser->fName),
                'lastName'  => ucfirst($whatsappuser->lName),
            ])->render());
            return response()->json(['status' => 'ok'], 200);
        }

        // Email or order ID lookup
        // FIX: response check corrected from '47' to '49'
        if ((filter_var($message, FILTER_VALIDATE_EMAIL) || Str::length($message) === 10)
            && $whatsappapi->type === 'transaction'
            && $whatsappapi->response === '49'
        ) {
            $transactions = Transaction::where(function ($query) use ($message) {
                $query->where('email', $message)->orWhere('order_id', $message);
            })->orderByDesc('created_at')->get();

            WhatsappApi::where('whatsappNumber', $number)->delete();

            if ($transactions->isNotEmpty()) {
                sendWhatsAppMessage($number, view('template.whatsapp.transactview', compact('transactions'))->render());
            } else {
                sendWhatsAppMessage($number, 'No transaction found for this email or transaction ID. Type *00* to cancel.');
            }
            return response()->json(['status' => 'ok'], 200);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // CONFIRM – finalise purchase
        // ════════════════════════════════════════════════════════════════════════════

        if (
            strtolower($message) === 'confirm'
            && $whatsappapi
            && $whatsappapi->response !== 'processing'
            && ($whatsappapi->amount || $whatsappapi->network || $whatsappapi->productCode || $whatsappapi->thirdnumber)
        ) {
            // Atomically claim this conversation before asking the vendor to fulfil it.
            $claim = WhatsappApi::whereKey($whatsappapi->id)->where('response', $whatsappapi->response)->update(['response' => 'processing']);
            if (!$claim) {
                sendWhatsAppMessage($number, 'This purchase is already being processed. Please wait for its result.');
                return response()->json(['status' => 'ok'], 200);
            }
            $whatsappapi->response = 'processing';

            // ── Airtime purchase ─────────────────────────────────────────────────
            if ($whatsappapi->type === 'airtime') {
                $networkData     = Airtimeprice::where('network', $whatsappapi->network)->first();
                $price           = $whatsappapi->amount;
                $transactionType = $whatsappapi->network . ' Airtime Top Up';
                $recipientNumber = $whatsappapi->responseChoice === 'self'
                    ? $whatsappuser->number
                    : $whatsappapi->thirdnumber;
                $amountToStore   = $isAgent ? $price * 0.985 : $price;

                if (!$wallet || $wallet->current_balance < $price) {
                    $walletBalance = $wallet ? $wallet->current_balance : 0;
                    sendWhatsAppMessage($number, view('template.whatsapp.insufficient', compact('walletBalance'))->render());
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    return response()->json(['status' => 'ok'], 200);
                }

                $airtimedata  = dataArtime('phoneNumber', $recipientNumber, $whatsappapi->network, $price, $networkData->service_id, $networkData->service_type);
                $transcriptId = Str::random(10);

                if (
                    isset($airtimedata['message']) && $airtimedata['message'] === 'success'
                    && isset($airtimedata['details']['status']) && $airtimedata['details']['status']
                ) {
                    Transaction::create([
                        'order_id'  => $transcriptId,
                        'user_id'   => $whatsappuser->id,
                        'email'     => $whatsappuser->email,
                        'status'    => $airtimedata['details']['status'],
                        'amount'    => $amountToStore,
                        'channel'   => 'whatsapp',
                        'type'      => $transactionType,
                        'reference' => $airtimedata['details']['trans_id'],
                        'customer'  => $recipientNumber,
                        'paid_at'   => now(),
                    ]);
                    $wallet->decrement('current_balance', $amountToStore);

                    $airtimeBalance = airtimeBalance();
                    if (isset($airtimeBalance['details']['balance'])) {
                        ThirdWallet::query()->update([
                            'airtime'      => $airtimeBalance['details']['balance'],
                            'airtime_date' => Carbon::now(),
                        ]);
                    }

                    $mailData = [
                        'transact' => $transcriptId,
                        'network'  => $whatsappapi->network,
                        'number'   => $recipientNumber,
                        'amount'   => $amountToStore,
                    ];

                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.airtime', $transactionType . ' Successful'));
                    sendWhatsAppMessage($number, view('template.whatsapp.airtimetopup', compact('mailData'))->render());
                } elseif (
                    isset($airtimedata['message']) && $airtimedata['message'] === 'failure'
                    && isset($airtimedata['details']['status']) && $airtimedata['details']['status']
                ) {
                    Transaction::create([
                        'order_id'  => $transcriptId,
                        'user_id'   => $whatsappuser->id,
                        'email'     => $whatsappuser->email,
                        'status'    => $airtimedata['details']['status'],
                        'amount'    => $amountToStore,
                        'channel'   => 'whatsapp',
                        'type'      => $transactionType,
                        'reference' => $airtimedata['details']['trans_id'],
                        'customer'  => $recipientNumber,
                        'paid_at'   => now(),
                    ]);

                    $mailData = [
                        'transact'        => $transcriptId,
                        'network'         => $whatsappapi->network,
                        'number'          => $recipientNumber,
                        'amount'          => $amountToStore,
                        'transactionType' => $transactionType,
                    ];

                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.fail', $transactionType . ' Failed'));
                    sendWhatsAppMessage($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                } else {
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                    sendWhatsAppMessage($number, view('template.whatsapp.servicesdown')->render());
                }

                return response()->json(['status' => 'ok'], 200);
            }

            // ── Data purchase ────────────────────────────────────────────────────
            if ($whatsappapi->type === 'data') {
                $networkData     = Dataprice::where('service_id', $whatsappapi->service_id)
                    ->where('productCode', $whatsappapi->productCode)
                    ->first();
                $price           = $isAgent ? $networkData->agentPrice : $networkData->price;
                $transactionType = $networkData->datasize . ' ' . $whatsappapi->network . ' Data Top Up';
                $recipientNumber = $whatsappapi->responseChoice === 'self'
                    ? $whatsappuser->number
                    : $whatsappapi->thirdnumber;

                if (!$wallet || $wallet->current_balance < $price) {
                    $walletBalance = $wallet ? $wallet->current_balance : 0;
                    sendWhatsAppMessage($number, view('template.whatsapp.insufficient', compact('walletBalance'))->render());
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    return response()->json(['status' => 'ok'], 200);
                }

                $data         = getdata($whatsappapi->service_id, $whatsappapi->productCode, $recipientNumber);
                $transcriptId = Str::random(10);

                if (isset($data['statuscode']) && $data['statuscode'] == '100') {
                    $wallet->decrement('current_balance', $price);

                    Transaction::create([
                        'order_id' => $transcriptId,
                        'user_id'  => $whatsappuser->id,
                        'email'    => $whatsappuser->email,
                        'status'   => 'Processing',
                        'amount'   => $price,
                        'channel'  => 'whatsapp',
                        'type'     => $transactionType,
                        'tracking' => $data['orderid'],
                        'customer' => $recipientNumber,
                        'paid_at'  => now(),
                    ]);

                    if (isset($data['walletbalance'])) {
                        ThirdWallet::query()->update([
                            'data'      => $data['walletbalance'],
                            'data_date' => Carbon::now(),
                        ]);
                    }

                    // FIX: agent third-party orders show retail price to recipient
                    $displayAmount = ($whatsappapi->responseChoice === 'third' && $isAgent)
                        ? $networkData->price
                        : $price;

                    $mailData = [
                        'transact'  => $transcriptId,
                        'network'   => $whatsappapi->network,
                        'datasize'  => $networkData->datasize,
                        'validity'  => $networkData->validity,
                        'number'    => $recipientNumber,
                        'amount'    => $displayAmount,
                    ];

                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.data', $transactionType . ' Successful'));
                    sendWhatsAppMessage($number, view('template.whatsapp.datatopup', compact('mailData'))->render());
                } elseif (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                    sendWhatsAppMessage($number, view('template.whatsapp.servicesdown')->render());
                } else {
                    Transaction::create([
                        'order_id' => $transcriptId,
                        'user_id'  => $whatsappuser->id,
                        'email'    => $whatsappuser->email,
                        'status'   => 'Cancelled',
                        'amount'   => $price,
                        'channel'  => 'whatsapp',
                        'type'     => $transactionType,
                        'customer' => $recipientNumber,
                        'paid_at'  => now(),
                    ]);

                    $mailData = [
                        'transact'        => $transcriptId,
                        'network'         => $whatsappapi->network,
                        'number'          => $recipientNumber,
                        'amount'          => $price,
                        'transactionType' => $transactionType,
                    ];

                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.fail', $transactionType . ' Failed'));
                    sendWhatsAppMessage($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                }

                return response()->json(['status' => 'ok'], 200);
            }

            // ── Electricity purchase ─────────────────────────────────────────────
            if ($whatsappapi->type === 'electric') {
                $electricity     = Electricity::where('service_id', $whatsappapi->service_id)->first();
                $price           = $whatsappapi->amount;
                $transactionType = $electricity->provider . ' Electricity Top Up';

                if (!$wallet || $wallet->current_balance < $price) {
                    $walletBalance = $wallet ? $wallet->current_balance : 0;
                    sendWhatsAppMessage($number, view('template.whatsapp.insufficient', compact('walletBalance'))->render());
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    return response()->json(['status' => 'ok'], 200);
                }

                $transcriptId = Str::random(10);
                $electric     = payelect($whatsappapi->service_id, $whatsappapi->thirdnumber, $price, $whatsappuser->number);

                if (
                    isset($electric['code']) && $electric['code'] === '000'
                    && isset($electric['content']['transactions']['status'])
                    && $electric['content']['transactions']['status']
                ) {
                    $wallet->decrement('current_balance', $price);

                    Transaction::create([
                        'order_id'  => $transcriptId,
                        'user_id'   => $whatsappuser->id,
                        'email'     => $whatsappuser->email,
                        'status'    => $electric['content']['transactions']['status'] ?? null,
                        'amount'    => $price,
                        'channel'   => 'whatsapp',
                        'type'      => $transactionType,
                        'reference' => $electric['content']['transactions']['transactionId'],
                        'customer'  => $whatsappapi->thirdnumber,
                        'paid_at'   => now(),
                    ]);

                    $vtpass = getBalance();
                    ThirdWallet::query()->update([
                        'electricity'      => $vtpass['contents']['balance'],
                        'electricity_date' => Carbon::now(),
                    ]);

                    $mailData = [
                        'transact' => $transcriptId,
                        'provider' => $electricity->provider,
                        'number'   => $whatsappapi->thirdnumber,
                        'amount'   => $price,
                        'token'    => $electric['token'],
                    ];

                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.electricity', $transactionType . ' Successful'));
                    sendWhatsAppMessage($number, view('template.whatsapp.electrictopup', compact('mailData'))->render());
                } elseif (isset($electric['code']) && $electric['code'] === '016') {
                    Transaction::create([
                        'order_id'  => $transcriptId,
                        'user_id'   => $whatsappuser->id,
                        'email'     => $whatsappuser->email,
                        'status'    => $electric['content']['transactions']['status'],
                        'amount'    => $price,
                        'channel'   => 'whatsapp',
                        'type'      => $transactionType,
                        'reference' => $electric['content']['transactions']['transactionId'],
                        'customer'  => $whatsappapi->thirdnumber,
                        'paid_at'   => now(),
                    ]);

                    $mailData = [
                        'transact'        => $transcriptId,
                        'network'         => $electricity->provider,
                        'number'          => $whatsappapi->thirdnumber,
                        'amount'          => $price,
                        'transactionType' => $transactionType,
                    ];

                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer($mailData, 'template.fail', $transactionType . ' Failed'));
                    sendWhatsAppMessage($number, view('template.whatsapp.fail', compact('mailData', 'transactionType'))->render());
                } else {
                    WhatsappApi::where('whatsappNumber', $number)->delete();
                    Mail::to($whatsappuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                    sendWhatsAppMessage($number, view('template.whatsapp.servicesdown')->render());
                }

                return response()->json(['status' => 'ok'], 200);
            }
        }

        // ── Fallback ──────────────────────────────────────────────────────────────
        $isIdle = $whatsappapi->response === null
            && empty($whatsappapi->type)
            && empty($whatsappapi->responseChoice)
            && empty($whatsappapi->choice);
        $reply = null;
        if ($isIdle && $whatsappuser && $whatsappuser->is_whatsapp_verified) {
            $reply = app(BotTransactionConcierge::class)->reply($whatsappuser, $rawMessage);
        }
        if ($isIdle && $reply === null) {
            $reply = app(BotAiService::class)->reply($rawMessage, 'whatsapp', $number);
        }

        sendWhatsAppMessage($number, $reply ?? "I'm sorry, I didn't understand that. Do you want to transact? If yes, type *Hello*");
        return response()->json(['status' => 'ok'], 200);
    }
}
