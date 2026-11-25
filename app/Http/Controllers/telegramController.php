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
use App\Services\BotAiService;
use App\Models\TelegramLinkChallenge;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\DB;
use App\Services\BotTransactionConcierge;
use App\Models\TelegramConversation;
use App\Models\TelegramMessage;

class telegramController extends Controller
{
    public function setWebhook()
    {
        $telegramToken = config('services.telegram.bots.Tellarngbot.token');
        $webhookSecret = (string) config('services.telegram.bots.Tellarngbot.webhook_secret', '');

        if (! preg_match('/^[A-Za-z0-9_-]{1,256}$/', $webhookSecret)) {
            return response()->json(['status' => 'Webhook secret is not configured correctly'], 503);
        }

        $webhookUrl = config('app.url') . '/chat/telegram';

        $response = Http::post("https://api.telegram.org/bot{$telegramToken}/setWebhook", [
            'url' => $webhookUrl,
            'secret_token' => $webhookSecret,
        ]);

        if ($response->successful()) {
            return response()->json(['status' => 'Webhook set successfully']);
        } else {
            return response()->json(['status' => 'Failed to set webhook', 'response' => $response->body()]);
        }
    }

    public function webhook(Request $request)
    {
        $webhookSecret = (string) config('services.telegram.bots.Tellarngbot.webhook_secret', '');
        if (! preg_match('/^[A-Za-z0-9_-]{1,256}$/', $webhookSecret)) {
            Log::critical('Telegram webhook secret is not configured correctly');

            return response()->json(['status' => 'webhook_not_configured'], 503);
        }

        $providedSecret = (string) $request->header('X-Telegram-Bot-Api-Secret-Token', '');
        if (! hash_equals($webhookSecret, $providedSecret)) {
            return response()->json(['status' => 'unauthorized'], 403);
        }

        $update = Telegram::commandsHandler(true);

        if (!$update) {
            return response()->json(['status' => 'ok']);
        }

        $message       = $update->getMessage();
        $callbackQuery = $update->getCallbackQuery();

        // ── Resolve chat ID and username ──────────────────────────────────────────
        if ($message) {
            $chatId     = $message->getChat()->getId();
            $identifier = $message->getChat()->getUsername();
            $username   = $identifier ?: $chatId;
            $rawText    = trim($message->getText() ?? '');
            $text       = strtolower($rawText);

            if ($message->getChat()->getType() === 'private' && $rawText !== '') {
                $linkedUser = User::where('telegram_id', (string) $chatId)->first()
                    ?? ($identifier ? User::where('telegram_username', $identifier)->first() : null);
                $conversation = TelegramConversation::updateOrCreate(
                    ['chat_id' => (string) $chatId],
                    [
                        'username' => $identifier,
                        'last_message_at' => now(),
                    ]
                );
                if ($linkedUser && $conversation->user_id !== $linkedUser->id) {
                    $conversation->update(['user_id' => $linkedUser->id]);
                }
                $messageAttributes = [
                    'conversation_id' => $conversation->id,
                    'direction' => 'customer',
                    'body' => preg_match('/^\d{6}$/D', $rawText)
                        ? '[One-time verification code omitted]'
                        : $rawText,
                ];
                $updateId = $request->input('update_id');
                if ($updateId !== null) {
                    TelegramMessage::firstOrCreate(['telegram_update_id' => (string) $updateId], $messageAttributes);
                } else {
                    TelegramMessage::create($messageAttributes);
                }
            }
        } elseif ($callbackQuery) {
            $chatId   = $callbackQuery->getMessage()->getChat()->getId();
            $identifier = $callbackQuery->getMessage()->getChat()->getUsername();
            $username = $identifier ?: $chatId;
            $text     = '';
        } else {
            return response()->json(['status' => 'ok']);
        }

        // ── Shared keyboard markups ───────────────────────────────────────────────
        $buttonUrl = config('app.url') . '/auth/signup/';

        $keyboard = json_encode([
            'inline_keyboard' => [[
                ['text' => 'Get Account with US', 'url' => $buttonUrl],
                ['text' => 'Existing Account?',   'callback_data' => 'exist_account'],
            ]],
        ]);

        $firstButtonKeyboard = json_encode([
            'inline_keyboard' => [[
                ['text' => 'Get Account with US', 'url' => $buttonUrl],
            ]],
        ]);

        // ── Lookup DB records ─────────────────────────────────────────────────────
        $telegramuser = User::where('telegram_username', $username)->first();
        $telegramapi  = TelegramApi::where('telegram_username', $username)->first();

        // ── /start command ────────────────────────────────────────────────────────
        if ($message && $text === '/start') {
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.start')->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ── Callback query handler ────────────────────────────────────────────────
        if ($callbackQuery) {
            if ($callbackQuery->getData() === 'exist_account') {
                TelegramApi::updateOrCreate(
                    ['telegram_username' => $username],
                    ['response' => 'exist_account']
                );
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.olduser')->render(),
                ]);
            }
            return response()->json(['status' => 'ok']);
        }

        // ── From here on we only deal with text messages ──────────────────────────
        if (!$message) {
            return response()->json(['status' => 'ok']);
        }

        // ── "hello" greeting ──────────────────────────────────────────────────────
        if ($text === 'hello') {
            if ($telegramuser) {
                TelegramApi::where('telegram_username', $username)->delete();
                TelegramApi::updateOrCreate(
                    ['telegram_username' => $username],
                    ['initial_greeting'  => $text]
                );
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.first', [
                        'firstName' => ucfirst($telegramuser->fName),
                        'lastName'  => ucfirst($telegramuser->lName),
                        'referral'  => config('app.url') . '/auth/signup/' . $telegramuser->referral,
                    ])->render(),
                ]);
            } else {
                Telegram::sendMessage([
                    'chat_id'      => $chatId,
                    'text'         => view('template.telegram.nonuser')->render(),
                    'reply_markup' => $keyboard,
                ]);
            }
            return response()->json(['status' => 'ok']);
        }

        // ── Link existing account via email ───────────────────────────────────────
        if (
            filter_var($text, FILTER_VALIDATE_EMAIL)
            && $telegramapi
            && $telegramapi->response === 'exist_account'
        ) {
            $checkdb = User::where('email', $text)->first();
            if ($checkdb) {
                if (!empty($checkdb->telegram_id) && (string) $checkdb->telegram_id !== (string) $chatId) {
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => 'This account has already been linked to another Telegram user.',
                    ]);
                } else {
                    $rateKey = 'telegram-link:' . hash('sha256', (string) $chatId);
                    if (RateLimiter::tooManyAttempts($rateKey, 3)) {
                        Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'Too many link-code requests. Try again in an hour.']);
                        return response()->json(['status' => 'ok']);
                    }
                    RateLimiter::hit($rateKey, 3600);

                    $code = (string) random_int(100000, 999999);
                    TelegramLinkChallenge::updateOrCreate(
                        ['chat_id' => (string) $chatId],
                        ['user_id' => $checkdb->id, 'code_hash' => hash('sha256', $code), 'attempts' => 0, 'expires_at' => now()->addMinutes(10)]
                    );
                    TelegramApi::updateOrCreate(['telegram_username' => $username], ['response' => 'verify_link']);
                    try {
                        Mail::to($checkdb->email)->send(new Mailer([
                            'name' => $checkdb->fName,
                            'code' => $code,
                        ], 'template.telegram-link-code', 'Your Tellar Telegram link code'));
                    } catch (\Throwable $exception) {
                        TelegramLinkChallenge::where('chat_id', (string) $chatId)->delete();
                        TelegramApi::where('telegram_username', $username)->delete();
                        Log::warning('Unable to send Telegram link verification code', ['exception' => $exception::class]);
                        Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'I could not send a verification code right now. Please try again later.']);
                        return response()->json(['status' => 'ok']);
                    }
                    Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'I sent a 6-digit verification code to your account email. Reply with the code within 10 minutes to link Telegram. Tellar will never ask you to send this code to a person.']);
                }
            } else {
                Telegram::sendMessage([
                    'chat_id'      => $chatId,
                    'text'         => "We couldn't find any account with this email.",
                    'reply_markup' => $firstButtonKeyboard,
                ]);
                TelegramApi::where('telegram_username', $username)->delete();
            }
            return response()->json(['status' => 'ok']);
        }

        if ($telegramapi?->response === 'verify_link') {
            $challenge = TelegramLinkChallenge::where('chat_id', (string) $chatId)->first();
            if (!$challenge || $challenge->expires_at->isPast() || $challenge->attempts >= 5) {
                TelegramLinkChallenge::where('chat_id', (string) $chatId)->delete();
                TelegramApi::where('telegram_username', $username)->delete();
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'That link code has expired. Start again with *Hello* and choose Existing Account.']);
                return response()->json(['status' => 'ok']);
            }

            if (!preg_match('/^\d{6}$/', $text) || !hash_equals($challenge->code_hash, hash('sha256', $text))) {
                $challenge->increment('attempts');
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'That code is not correct. Please check your email and try again.']);
                return response()->json(['status' => 'ok']);
            }

            DB::transaction(function () use ($challenge, $chatId, $username) {
                $lockedChallenge = TelegramLinkChallenge::whereKey($challenge->id)->lockForUpdate()->first();
                if (!$lockedChallenge) {
                    return;
                }
                $user = User::whereKey($lockedChallenge->user_id)->lockForUpdate()->first();
                if (!$user || $lockedChallenge->expires_at->isPast()
                    || (!empty($user->telegram_id) && (string) $user->telegram_id !== (string) $chatId)) {
                    return;
                }
                $user->update(['telegram_id' => $chatId, 'telegram_username' => $username, 'is_telegram_verified' => now()]);
                $lockedChallenge->delete();
            });
            TelegramApi::where('telegram_username', $username)->delete();
            Telegram::sendMessage(['chat_id' => $chatId, 'text' => view('template.telegram.link')->render()]);
            return response()->json(['status' => 'ok']);
        }

        // ── Cancel / exit ─────────────────────────────────────────────────────────
        if (in_array($text, ['0', '00', 'cancel'])) {
            TelegramApi::where('telegram_username', $username)->delete();
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => "Thank you for using our service. Goodbye!",
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ── Guard: user must exist and have said hello ────────────────────────────
        if (!$telegramuser || !$telegramapi || $telegramapi->initial_greeting !== 'hello') {
            $reply = $telegramapi?->response === 'exist_account'
                ? null
                : app(BotAiService::class)->reply($rawText, 'telegram', (string) $chatId);
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => $reply ?? "I'm sorry, I didn't understand. Do you want to transact? If yes, type 'Hello'.",
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ── Wallet guard helper (used in multiple places) ─────────────────────────
        $wallet = Wallet::where('user_id', $telegramuser->id)->first();

        // ── MAIN MENU ─────────────────────────────────────────────────────────────

        // ── Option 1 – Airtime ────────────────────────────────────────────────────
        if ($text === '1' && $telegramapi->response === null) {
            if (!$wallet) {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => 'No wallet attached to this account. Login to your dashboard and complete your profile.',
                ]);
                TelegramApi::where('telegram_username', $username)->delete();
                return response()->json(['status' => 'ok']);
            }
            if ($wallet->current_balance < 100) {
                $walletBalance = $wallet->current_balance;
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.lowbalance', compact('walletBalance'))->render(),
                ]);
                TelegramApi::where('telegram_username', $username)->delete();
                return response()->json(['status' => 'ok']);
            }
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['type' => 'airtime', 'response' => '1']
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.airtime')->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ── Option 2 – Data ───────────────────────────────────────────────────────
        if ($text === '2' && $telegramapi->response === null) {
            if (!$wallet) {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => 'No wallet attached to this account. Login to your dashboard and complete your profile.',
                ]);
                return response()->json(['status' => 'ok']);
            }
            if ($wallet->current_balance < 100) {
                $walletBalance = $wallet->current_balance;
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.lowbalance', compact('walletBalance'))->render(),
                ]);
                TelegramApi::where('telegram_username', $username)->delete();
                return response()->json(['status' => 'ok']);
            }
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['type' => 'data', 'response' => '2']
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.data')->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ── Option 3 – Electricity ────────────────────────────────────────────────
        if ($text === '3' && $telegramapi->response === null) {
            $electricData = Electricity::all();
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['type' => 'electric', 'response' => '3']
            );
            if ($electricData->isNotEmpty()) {
                $listText = '';
                foreach ($electricData as $key => $data) {
                    $listText .= ($key + 1) . '. ' . $data->provider . ' - ' . $data->region . "\n";
                }
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.eletricselect', [
                        'firstName' => ucfirst($telegramuser->fName),
                        'lastName'  => ucfirst($telegramuser->lName),
                        'message'   => $listText,
                    ])->render(),
                ]);
            }
            return response()->json(['status' => 'ok']);
        }

        // ── Option 4 – Wallet / Account ───────────────────────────────────────────
        if ($text === '4' && $telegramapi->response === null) {
            if (!$wallet) {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => 'No wallet found. Please complete your profile.',
                ]);
                return response()->json(['status' => 'ok']);
            }
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['type' => 'wallet', 'response' => '4']
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.account', [
                    'firstName'     => ucfirst($telegramuser->fName),
                    'lastName'      => ucfirst($telegramuser->lName),
                    'walletBalance' => $wallet->current_balance,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // AIRTIME FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // 7 – Buy for self
        if (
            $text === '7'
            && $telegramapi->type === 'airtime'
            && $telegramapi->response === '1'
        ) {
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['responseChoice' => 'self', 'choice' => '7']
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.selfairtime', [
                    'firstName'     => ucfirst($telegramuser->fName),
                    'lastName'      => ucfirst($telegramuser->lName),
                    'walletBalance' => $wallet ? $wallet->current_balance : 0,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Amount for self airtime
        if (
            is_numeric($text)
            && strlen($text) >= 3
            && strlen($text) <= 5
            && $telegramapi->type === 'airtime'
            && $telegramapi->response === '1'
            && $telegramapi->responseChoice === 'self'
            && $telegramapi->choice === '7'
            && $telegramapi->amount === null
        ) {
            $amount = (float) $text;
            if ($amount < 100 || $amount > 10000) {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => 'The amount must be between 100 and 10,000.',
                ]);
                return response()->json(['status' => 'ok']);
            }
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['amount' => $amount]
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.selfairtimeamount', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                    'amount'    => $amount,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Network selection for self airtime (9–12)
        if (
            in_array($text, ['9', '10', '11', '12'])
            && $telegramapi->type === 'airtime'
            && $telegramapi->amount !== null
            && $telegramapi->responseChoice === 'self'
        ) {
            $networkMap = ['9' => 'MTN', '10' => 'Airtel', '11' => 'GLO', '12' => '9 Mobile'];
            $networkName = $networkMap[$text];
            $networkData = Airtimeprice::where('network', $networkName)->first();
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                [
                    'network'     => $networkName,
                    'service_id'  => $networkData->service_id,
                    'requestType' => $networkData->service_type,
                ]
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.selfconfirm', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                    'network'   => $networkName,
                    'amount'    => $telegramapi->amount,   // FIX: was $telegramuser->amount
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // 8 – Buy for third party
        if (
            $text === '8'
            && $telegramapi->type === 'airtime'
            && $telegramapi->response === '1'
        ) {
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['response' => '8']
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.thirdairtime', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Phone number for third-party airtime
        if (
            is_numeric($text)
            && strlen($text) === 11
            && $telegramapi->type === 'airtime'
            && $telegramapi->response === '8'
        ) {
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['responseChoice' => 'third', 'thirdnumber' => $text]
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.thirdairtimenetwork', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Network selection for third-party airtime (13–16)
        if (
            in_array($text, ['13', '14', '15', '16'])
            && $telegramapi->type === 'airtime'
            && $telegramapi->responseChoice === 'third'
            && $telegramapi->thirdnumber
        ) {
            $networkMap  = ['13' => 'MTN', '14' => 'Airtel', '15' => 'GLO', '16' => '9 Mobile'];
            $networkName = $networkMap[$text];
            $networkData = Airtimeprice::where('network', $networkName)->first();
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                [
                    'network'     => $networkName,
                    'service_id'  => $networkData->service_id,
                    'requestType' => $networkData->service_type,
                ]
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.thirdairtimeamount', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Amount for third-party airtime
        if (
            is_numeric($text)
            && strlen($text) >= 3
            && strlen($text) <= 5
            && $telegramapi->type === 'airtime'
            && $telegramapi->responseChoice === 'third'
            && $telegramapi->network
            && $telegramapi->thirdnumber
            && $telegramapi->amount === null
        ) {
            $amount = (float) $text;
            if ($amount < 100 || $amount > 10000) {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => 'The amount must be between 100 and 10,000.',
                ]);
                return response()->json(['status' => 'ok']);
            }
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['amount' => $amount]
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.thirdconfirm', [
                    'firstName'       => ucfirst($telegramuser->fName),
                    'lastName'        => ucfirst($telegramuser->lName),
                    'amount'          => $amount,
                    'selectedNetwork' => $telegramapi->network,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // DATA FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // 17 – Self data
        if (
            $text === '17'
            && $telegramapi->type === 'data'
            && $telegramapi->response === '2'
        ) {
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['responseChoice' => 'self', 'choice' => '17']
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.selfdata', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // 18 – Third-party data
        if (
            $text === '18'
            && $telegramapi->type === 'data'
            && $telegramapi->response === '2'
        ) {
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['responseChoice' => 'third', 'choice' => '18']
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.thirddata', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Network selection – self data (19–22)
        if (
            in_array($text, ['19', '20', '21', '22'])
            && $telegramapi->type === 'data'
            && $telegramapi->responseChoice === 'self'
        ) {
            $networkMap  = ['19' => 'MTN', '20' => 'Airtel', '21' => 'GLO', '22' => '9 Mobile'];
            $networkName = $networkMap[$text];

            $networkData = Dataprice::where('network', $networkName)->get();

            if ($networkData->isEmpty()) {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'No data plans found for this network.']);
                return response()->json(['status' => 'ok']);
            }

            $listText      = '';
            $service_id    = null;
            $requestType   = null;
            $walletBalance = $wallet ? $wallet->current_balance : 0;
            $isAgent       = ($telegramuser->isAgent());

            foreach ($networkData as $key => $data) {
                $price      = $isAgent ? $data->agentPrice : $data->price;
                $service_id  = $data->service_id;
                $requestType = $data->requestType;
                $listText   .= ($key + 23) . ". {$data->datasize} - {$data->validity} NGN {$price}\n";
            }

            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                [
                    'network'     => $networkName,
                    'service_id'  => $service_id,
                    'requestType' => $requestType,
                ]
            );

            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.selfdatanetwork', [
                    'text'          => $listText,
                    'network'       => $networkName,
                    'walletBalance' => $walletBalance,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Data plan selection – self data (23–32)
        if (
            is_numeric($text)
            && (int) $text >= 23
            && (int) $text <= 32
            && $telegramapi->type === 'data'
            && $telegramapi->responseChoice === 'self'
            && $telegramapi->network
        ) {
            $option       = (int) $text - 23;
            $networkName  = $telegramapi->network;
            $selectedData = Dataprice::where('network', $networkName)->skip($option)->first();

            if (!$selectedData) {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'Invalid option selected. Check your options again.']);
                return response()->json(['status' => 'ok']);
            }

            $isAgent = ($telegramuser->isAgent());
            $prices  = $isAgent ? $selectedData->agentPrice : $selectedData->price;

            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['productCode' => $selectedData->productCode]
            );

            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.selfdataconfirm', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                    'amount'    => $prices,
                    'datasize'  => $selectedData->datasize,
                    'validity'  => $selectedData->validity,
                    'network'   => $selectedData->network,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Phone number for third-party data
        if (
            is_numeric($text)
            && strlen($text) === 11
            && $telegramapi->type === 'data'
            && $telegramapi->responseChoice === 'third'
            && empty($telegramapi->thirdnumber)
        ) {
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['thirdnumber' => $text]
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.thirddatanetwork', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Network selection – third-party data (33–36)
        if (
            in_array($text, ['33', '34', '35', '36'])
            && $telegramapi->type === 'data'
            && $telegramapi->responseChoice === 'third'
            && $telegramapi->thirdnumber
        ) {
            $networkMap  = ['33' => 'MTN', '34' => 'Airtel', '35' => 'GLO', '36' => '9 Mobile'];
            $networkName = $networkMap[$text];

            $networkData = Dataprice::where('network', $networkName)->get();

            if ($networkData->isEmpty()) {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'No data plans found for this network.']);
                return response()->json(['status' => 'ok']);
            }

            $listText      = '';
            $service_id    = null;
            $requestType   = null;
            $walletBalance = $wallet ? $wallet->current_balance : 0;
            $isAgent       = ($telegramuser->isAgent());

            foreach ($networkData as $key => $data) {
                $price      = $isAgent ? $data->agentPrice : $data->price;
                $service_id  = $data->service_id;
                $requestType = $data->requestType;
                $listText   .= ($key + 37) . ". {$data->datasize} - {$data->validity} NGN {$price}\n";
            }

            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                [
                    'network'     => $networkName,
                    'service_id'  => $service_id,
                    'requestType' => $requestType,
                ]
            );

            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.thirdselectnetwork', [
                    'text'          => $listText,
                    'network'       => $networkName,
                    'walletBalance' => $walletBalance,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Data plan selection – third-party data (37–47)
        if (
            is_numeric($text)
            && (int) $text >= 37
            && (int) $text <= 47
            && $telegramapi->type === 'data'
            && $telegramapi->responseChoice === 'third'
            && $telegramapi->network
        ) {
            $option       = (int) $text - 37;
            $networkName  = $telegramapi->network;
            $selectedData = Dataprice::where('network', $networkName)->skip($option)->first();

            if (!$selectedData) {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'Invalid option selected. Check your options again.']);
                return response()->json(['status' => 'ok']);
            }

            $isAgent = ($telegramuser->isAgent());
            $prices  = $isAgent ? $selectedData->agentPrice : $selectedData->price;

            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['productCode' => $selectedData->productCode]
            );

            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.thirddataconfirm', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                    'amount'    => $prices,
                    'datasize'  => $selectedData->datasize,
                    'validity'  => $selectedData->validity,
                    'network'   => $selectedData->network,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // ELECTRICITY FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // Provider selection (1–5) after choosing option 3
        if (
            in_array($text, ['1', '2', '3', '4', '5'])
            && $telegramapi->type === 'electric'
            && $telegramapi->response === '3'
        ) {
            // Use sequential index mapping rather than PK lookup
            $electricData = Electricity::all()->values()->get((int)$text - 1);

            if (!$electricData) {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'Invalid option selected. Check your options again.']);
                return response()->json(['status' => 'ok']);
            }

            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['service_id' => $electricData->service_id]
            );

            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.electric', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Meter number entry
        if (
            $telegramapi->type === 'electric'
            && $telegramapi->service_id
            && empty($telegramapi->requestType)
            && empty($telegramapi->thirdnumber)
        ) {
            if (!is_numeric($text)) {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'Only meter number is allowed.']);
                return response()->json(['status' => 'ok']);
            }

            $electricVent = getelect($text, $telegramapi->service_id);

            if (isset($electricVent['code']) && $electricVent['code'] === '000') {
                $customerName = $electricVent['content']['Customer_Name'];
                TelegramApi::updateOrCreate(
                    ['telegram_username' => $username],
                    ['requestType' => $customerName, 'thirdnumber' => $text]
                );
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.eletricamount', [
                        'firstName' => ucfirst($telegramuser->fName),
                        'lastName'  => ucfirst($telegramuser->lName),
                        'customer'  => $customerName,
                    ])->render(),
                ]);
            } else {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'Invalid meter number. Please check and try again.']);
            }
            return response()->json(['status' => 'ok']);
        }

        // Electricity amount
        if (
            is_numeric($text)
            && $telegramapi->type === 'electric'
            && $telegramapi->requestType
            && $telegramapi->thirdnumber
            && $telegramapi->amount === null
        ) {
            $amount = (float) $text;
            if ($amount < 100) {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'Amount must be at least NGN *100* Naira.']);
                return response()->json(['status' => 'ok']);
            }
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['amount' => $amount]
            );
            $elect = Electricity::where('service_id', $telegramapi->service_id)->first();
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.electricconfirm', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                    'amount'    => $amount,
                    'provider'  => $elect->provider,
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // WALLET FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // 48 – View virtual account
        if (
            $text === '48'
            && $telegramapi->type === 'wallet'
            && $telegramapi->response === '4'
        ) {
            $account = Account::where('user_id', $telegramuser->id)->first();
            if ($account) {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.virtualaccount', [
                        'firstName'     => ucfirst($telegramuser->fName),
                        'lastName'      => ucfirst($telegramuser->lName),
                        'accountNumber' => $account->account_number,
                        'accountName'   => $account->account_name,
                        'bankName'      => $account->bank_name,
                    ])->render(),
                ]);
            } else {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.nonvirtualaccount', [
                        'firstName' => ucfirst($telegramuser->fName),
                        'lastName'  => ucfirst($telegramuser->lName),
                    ])->render(),
                ]);
            }
            TelegramApi::where('telegram_username', $username)->delete();
            return response()->json(['status' => 'ok']);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // TRANSACTION LOOKUP FLOW
        // ════════════════════════════════════════════════════════════════════════════

        // 49 – Check transaction
        if ($text === '49' && $telegramapi->initial_greeting === 'hello') {
            TelegramApi::updateOrCreate(
                ['telegram_username' => $username],
                ['type' => 'transaction', 'response' => '49']
            );
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text'    => view('template.telegram.transact', [
                    'firstName' => ucfirst($telegramuser->fName),
                    'lastName'  => ucfirst($telegramuser->lName),
                ])->render(),
            ]);
            return response()->json(['status' => 'ok']);
        }

        // Email or order ID lookup
        if ((filter_var($text, FILTER_VALIDATE_EMAIL) || Str::length($text) === 10)
            && $telegramapi->type === 'transaction'
            && $telegramapi->response === '49'
        ) {
            $transactions = Transaction::where(function ($query) use ($text) {
                $query->where('email', $text)->orWhere('order_id', $text);
            })->orderByDesc('created_at')->get();

            TelegramApi::where('telegram_username', $username)->delete();

            if ($transactions->isNotEmpty()) {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => view('template.telegram.transactview', compact('transactions'))->render(),
                ]);
            } else {
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text'    => "No transaction found for this email or transaction ID.",
                ]);
            }
            return response()->json(['status' => 'ok']);
        }

        // ════════════════════════════════════════════════════════════════════════════
        // CONFIRM – finalise purchase
        // ════════════════════════════════════════════════════════════════════════════

        if (
            strtolower($text) === 'confirm'
            && $telegramapi
            && $telegramapi->response !== 'processing'
            && ($telegramapi->network || $telegramapi->productCode || $telegramapi->amount || $telegramapi->thirdnumber)
        ) {
            // Atomically claim this conversation before asking the vendor to fulfil it.
            $claim = TelegramApi::whereKey($telegramapi->id)->where('response', $telegramapi->response)->update(['response' => 'processing']);
            if (!$claim) {
                Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'This purchase is already being processed. Please wait for its result.']);
                return response()->json(['status' => 'ok']);
            }
            // Reload api state (may have been updated above)
            $telegramapi = TelegramApi::where('telegram_username', $username)->first();
            $wallet      = Wallet::where('user_id', $telegramuser->id)->first();
            $isAgent     = ($telegramuser->isAgent());  // FIX: == not =

            // ── Airtime purchase ─────────────────────────────────────────────────
            if ($telegramapi->type === 'airtime') {
                $networkData     = Airtimeprice::where('network', $telegramapi->network)->first();
                $price           = $telegramapi->amount;
                $transactionType = $telegramapi->network . ' Airtime Top Up';
                $recipientNumber = $telegramapi->responseChoice === 'self'
                    ? $telegramuser->number
                    : $telegramapi->thirdnumber;

                if (!$networkData || !$wallet) {
                    Telegram::sendMessage(['chat_id' => $chatId, 'text' => 'Something went wrong. Please try again.']);
                    TelegramApi::where('telegram_username', $username)->delete();
                    return response()->json(['status' => 'ok']);
                }

                if ($wallet->current_balance < $price) {
                    $walletBalance = $wallet->current_balance;
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.insufficient', compact('walletBalance'))->render(),
                    ]);
                    TelegramApi::where('telegram_username', $username)->delete();
                    return response()->json(['status' => 'ok']);
                }

                $amountToStore = $isAgent ? $price * 0.985 : $price;
                $airtimedata   = dataArtime('phoneNumber', $recipientNumber, $telegramapi->network, $price, $networkData->service_id, $networkData->service_type);
                $transcriptId  = Str::random(10);

                if (
                    isset($airtimedata['message']) && $airtimedata['message'] === 'success'
                    && isset($airtimedata['details']['status']) && $airtimedata['details']['status']
                ) {
                    Transaction::create([
                        'order_id'  => $transcriptId,
                        'user_id'   => $telegramuser->id,
                        'email'     => $telegramuser->email,
                        'status'    => $airtimedata['details']['status'],
                        'amount'    => $amountToStore,
                        'channel'   => 'telegram',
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
                        'network'  => $telegramapi->network,
                        'number'   => $recipientNumber,
                        'amount'   => $amountToStore,
                    ];

                    TelegramApi::where('telegram_username', $username)->delete();
                    Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.airtime', $transactionType . ' Successful'));
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.airtimetopup', compact('mailData'))->render(),
                    ]);
                } elseif (
                    isset($airtimedata['message']) && $airtimedata['message'] === 'failure'
                    && isset($airtimedata['details']['status']) && $airtimedata['details']['status']
                ) {
                    Transaction::create([
                        'order_id'  => $transcriptId,
                        'user_id'   => $telegramuser->id,
                        'email'     => $telegramuser->email,
                        'status'    => $airtimedata['details']['status'],
                        'amount'    => $amountToStore,
                        'channel'   => 'telegram',
                        'type'      => $transactionType,
                        'reference' => $airtimedata['details']['trans_id'],
                        'customer'  => $recipientNumber,
                        'paid_at'   => now(),
                    ]);

                    $mailData = [
                        'transact'         => $transcriptId,
                        'network'          => $telegramapi->network,
                        'number'           => $recipientNumber,
                        'amount'           => $price,
                        'transactionType'  => $transactionType,
                    ];

                    TelegramApi::where('telegram_username', $username)->delete();
                    Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.fail', $transactionType . ' Failed'));
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                    ]);
                } else {
                    TelegramApi::where('telegram_username', $username)->delete();
                    Mail::to($telegramuser->email)->send(new Mailer(null, 'template.servicesdown', 'Services Down'));
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.servicesdown')->render(),
                    ]);
                }

                return response()->json(['status' => 'ok']);
            }

            // ── Data purchase ────────────────────────────────────────────────────
            if ($telegramapi->type === 'data') {
                $networkData     = Dataprice::where('service_id', $telegramapi->service_id)
                    ->where('productCode', $telegramapi->productCode)
                    ->first();
                $price           = $isAgent ? $networkData->agentPrice : $networkData->price;
                $transactionType = $networkData->datasize . ' ' . $telegramapi->network . ' Data Top Up';
                $recipientNumber = $telegramapi->responseChoice === 'self'
                    ? $telegramuser->number
                    : $telegramapi->thirdnumber;

                if ($wallet->current_balance < $price) {
                    $walletBalance = $wallet->current_balance;
                    TelegramApi::where('telegram_username', $username)->delete();
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.insufficient', compact('walletBalance'))->render(),
                    ]);
                    return response()->json(['status' => 'ok']);
                }

                $data         = getdata($telegramapi->service_id, $telegramapi->productCode, $recipientNumber);
                $transcriptId = Str::random(10);

                if (isset($data['statuscode']) && $data['statuscode'] == '100') {
                    $wallet->decrement('current_balance', $price);

                    Transaction::create([
                        'order_id' => $transcriptId,
                        'user_id'  => $telegramuser->id,
                        'email'    => $telegramuser->email,
                        'status'   => 'Processing',
                        'amount'   => $price,
                        'channel'  => 'telegram',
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

                    // Show retail price to third-party agent orders
                    $displayAmount = ($telegramapi->responseChoice === 'third' && $isAgent)
                        ? $networkData->price
                        : $price;

                    $mailData = [
                        'transact'  => $transcriptId,
                        'network'   => $telegramapi->network,
                        'datasize'  => $networkData->datasize,
                        'validity'  => $networkData->validity,
                        'number'    => $recipientNumber,
                        'amount'    => $displayAmount,
                    ];

                    TelegramApi::where('telegram_username', $username)->delete();
                    Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.data', $transactionType . ' Successful'));
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.datatopup', compact('mailData'))->render(),
                    ]);
                } elseif (isset($data['error']) && str_contains($data['error'], 'cURL error 28')) {
                    TelegramApi::where('telegram_username', $username)->delete();
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.servicesdown')->render(),
                    ]);
                } else {
                    Transaction::create([
                        'order_id' => $transcriptId,
                        'user_id'  => $telegramuser->id,
                        'email'    => $telegramuser->email,
                        'status'   => 'Cancelled',
                        'amount'   => $price,
                        'channel'  => 'telegram',
                        'type'     => $transactionType,
                        'customer' => $recipientNumber,
                        'paid_at'  => now(),
                    ]);

                    $mailData = [
                        'transact'        => $transcriptId,
                        'network'         => $telegramapi->network,
                        'number'          => $recipientNumber,
                        'amount'          => $price,
                        'transactionType' => $transactionType,
                    ];

                    TelegramApi::where('telegram_username', $username)->delete();
                    Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.fail', $transactionType . ' Failed'));
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                    ]);
                }

                return response()->json(['status' => 'ok']);
            }

            // ── Electricity purchase ─────────────────────────────────────────────
            if ($telegramapi->type === 'electric') {
                $electricity     = Electricity::where('service_id', $telegramapi->service_id)->first();
                $price           = $telegramapi->amount;
                $transactionType = $electricity->provider . ' Electricity Top Up';

                if ($wallet->current_balance < $price) {
                    $walletBalance = $wallet->current_balance;
                    TelegramApi::where('telegram_username', $username)->delete();
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.insufficient', compact('walletBalance'))->render(),
                    ]);
                    return response()->json(['status' => 'ok']);
                }

                $transcriptId = Str::random(10);
                $electric     = payelect($telegramapi->service_id, $telegramapi->thirdnumber, $price, $telegramuser->number);

                if (
                    isset($electric['code']) && $electric['code'] === '000'
                    && isset($electric['content']['transactions']['status'])
                    && $electric['content']['transactions']['status']
                ) {
                    $wallet->decrement('current_balance', $price);

                    Transaction::create([
                        'order_id'  => $transcriptId,
                        'user_id'   => $telegramuser->id,
                        'email'     => $telegramuser->email,
                        'status'    => $electric['content']['transactions']['status'] ?? null,
                        'amount'    => $price,
                        'channel'   => 'telegram',
                        'type'      => $transactionType,
                        'reference' => $electric['content']['transactions']['transactionId'],
                        'customer'  => $telegramapi->thirdnumber,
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
                        'number'   => $telegramapi->thirdnumber,
                        'amount'   => $price,
                        'token'    => $electric['token'],
                    ];

                    TelegramApi::where('telegram_username', $username)->delete();
                    Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.electricity', $transactionType . ' Successful'));
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.electrictopup', compact('mailData'))->render(),
                    ]);
                } elseif (isset($electric['code']) && $electric['code'] === '016') {
                    Transaction::create([
                        'order_id'  => $transcriptId,
                        'user_id'   => $telegramuser->id,
                        'email'     => $telegramuser->email,
                        'status'    => $electric['content']['transactions']['status'],
                        'amount'    => $price,
                        'channel'   => 'telegram',
                        'type'      => $transactionType,
                        'reference' => $electric['content']['transactions']['transactionId'],
                        'customer'  => $telegramapi->thirdnumber,
                        'paid_at'   => now(),
                    ]);

                    $mailData = [
                        'transact'        => $transcriptId,
                        'network'         => $electricity->provider,
                        'number'          => $telegramapi->thirdnumber,
                        'amount'          => $price,
                        'transactionType' => $transactionType,
                    ];

                    TelegramApi::where('telegram_username', $username)->delete();
                    Mail::to($telegramuser->email)->send(new Mailer($mailData, 'template.fail', $transactionType . ' Failed'));
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.fail', compact('mailData', 'transactionType'))->render(),
                    ]);
                } else {
                    TelegramApi::where('telegram_username', $username)->delete();
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => view('template.telegram.servicesdown')->render(),
                    ]);
                }

                return response()->json(['status' => 'ok']);
            }
        }

        // ── Fallback ──────────────────────────────────────────────────────────────
        $isIdle = $telegramapi->response === null
            && empty($telegramapi->type)
            && empty($telegramapi->responseChoice)
            && empty($telegramapi->choice);
        $reply = null;
        if ($isIdle && $telegramuser && (string) $telegramuser->telegram_id === (string) $chatId && $telegramuser->is_telegram_verified) {
            $reply = app(BotTransactionConcierge::class)->reply($telegramuser, $rawText);
        }
        if ($isIdle && $reply === null) {
            $reply = app(BotAiService::class)->reply($rawText, 'telegram', (string) $chatId);
        }

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text'    => $reply ?? "I'm sorry, I didn't understand that. To transact, type 'Hello'.",
        ]);

        return response()->json(['status' => 'ok']);
    }
}
