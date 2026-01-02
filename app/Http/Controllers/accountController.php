<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\ThirdWallet;
use App\Models\Dataprice;
use App\Models\DataDial;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Mail\Mailer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\WhatsAppService;

class accountController extends Controller
{
    public function account()
    {
        // Check if user is authenticated
        if (Auth::check()) {
            $user = Auth::user();

            // Check if user status is inactive
            if ($user->status == 'inactive') {
                // Redirect to the OTP page or wherever appropriate
                return redirect()->route('viewing')->with('error', 'Your account is inactive. Please verify your email to activate your account.');
            } elseif ($user->whatsappNumber == null && $user->is_whatsapp_verified == null) {
                // Redirect to the OTP page or wherever appropriate
                // return redirect()->route('viewing')->with('error', 'Your account has been suspended. Please contact support for more information.');
                return redirect()->route('whatsapp')->with('error', 'Please verify your whatsapp number to activate your account.');
            }

            // Retrieve wallet data
            $walletData = $user->wallet;

            // View transactions
            $transactions = $user->transactions;

            // All users
            $allusers = User::all();

            // All Transactions
            $alltransactions = Transaction::all();

            // All Wallets
            $allwallets = Wallet::all();

            // Third Party Wallets
            $thirdwallets = ThirdWallet::all();

            // Transactions Count
            $dataprice = Dataprice::pluck('datasize')->toArray();
            $type = array_merge(
                ['Data Top Up', 'Airtime Top Up', 'PHED Electricity Top Up'],
                array_map(fn($size) => "$size MTN Data Top Up", $dataprice),
                array_map(fn($size) => "$size GLO Data Top Up", $dataprice),
                array_map(fn($size) => "$size Airtel Data Top Up", $dataprice),
                array_map(fn($size) => "$size 9 Mobile Data Top Up", $dataprice),
                ['MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up']
            );
            // $type = ['Data Top Up', 'MTN Data Top Up', 'GLO Data Top Up', 'Airtel Data Top Up', '9 Mobile Data Top Up', 'Airtime Top Up', 'MTN Airtime Top Up', 'GLO Airtime Top Up', 'Airtel Airtime Top Up', '9 Mobile Airtime Top Up', 'PHED Electricity Top Up'];

            // Retrieve Transactions associated with the user
            if (filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                // If it's an email address, retrieve Transactions by email
                // $transactions = Transaction::where('email', $user->email)->orderBy('created_at', 'desc')->get();
                $transactions = Transaction::where('email', $user->email)->orderBy('created_at', 'desc')->limit(5)->get();
                $transactionsCount = Transaction::where('email', $user->email)->whereIn('type', $type)->count();
            } else {
                // If it's not an email address, retrieve Transactions by user ID
                $transactions = Transaction::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
                $transactionsCount = Transaction::where('user_id', $user->id)->whereIn('type', $type)->count();
            }

            if ($user->role == 1) {
                $dataDial = DataDial::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
                return view('account.index', compact('walletData', 'transactions', 'transactionsCount', 'dataDial'));
            } elseif ($user->role == 2) {
                $dataDial = DataDial::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
                $alltransact = Transaction::where('status', 'Processing')->orderby('created_at', 'desc')->get();
                // $alltransact = Transaction::where('status', 'Approved')->orderby('created_at', 'desc')->get();
                return view('account.index', compact('walletData', 'transactions', 'transactionsCount', 'alltransact', 'allusers', 'alltransactions', 'allwallets', 'thirdwallets', 'dataDial'));
                // return view('account.index', compact('walletData', 'transactions', 'transactionsCount'));
            } elseif ($user->role == 7) {
                $dataDial = DataDial::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
                return view('account.index', compact('walletData', 'transactions', 'transactionsCount', 'dataDial'));
            } else {
                Auth::logout();
                return redirect()->route('signin')->with('error', 'Unauthorized access.');
            }
        } else {
            // User not authenticated, redirect to login or handle as needed
            return redirect()->route('signin')->with('error', 'Please log in to access your account.');
        }
    }

    public function accountProfile()
    {
        if (Auth::check()) {
            // DataDial
            $dataDial = DataDial::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();

            $dataprice = Cache::remember('dataprice', 60, function () {
                return Dataprice::all();
            });

            return view('account.profile', compact('dataDial', 'dataprice'));
        } else {
            return redirect()->route('signin')->with('error', 'Please log in to access your account.');
        }
    }

    public function accountFavorite()
    {
        return view('account.favorites');
    }

    public function accountTransactions()
    {
        $alltransact = Transaction::orderBy('created_at', 'desc')->limit(10)->get();
        return view('account.transactions', compact('alltransact'));
    }

    public function accountTransactionsDetails($id)
    {
        $transaction = Transaction::findOrFail($id);
        return response()->json([
            'order_id' => $transaction->order_id,
            'type' => $transaction->type,
            'status' => $transaction->status,
            'created_at' => $transaction->created_at->format('M d, Y - h:i A'),
            'reference' => $transaction->reference ?? 'N/A',
            'trace_id' => $transaction->tracking ?? 'N/A',
            'amount' => number_format($transaction->amount, 2),
            'customer_id' => $transaction->customer,
            'email' => $transaction->email,
            'channel' => $transaction->channel
        ]);
    }

    public function accountTransactionsRefund($id)
    {
        try {
            $whatsAppService = app(WhatsAppService::class);
            $transaction = Transaction::findOrFail($id);

            // Ensure transaction is linked to a valid user
            if ($transaction->user_id != 0) {

                // Validate if user exists
                $user = User::find($transaction->user_id);
                if (!$user) {
                    return response()->json(['error' => 'User not found for this transaction'], 404);
                }

                // Validate wallet existence
                $wallet = Wallet::where('user_id', $transaction->user_id)->first();
                if (!$wallet) {
                    return response()->json(['error' => 'Wallet not found for this user'], 404);
                }

                // Refund process
                $wallet->increment('current_balance', $transaction->amount);
                Transaction::where('order_id', $transaction->order_id)->update([
                    'status' => 'Refunded',
                    'failed_count' => 1,
                    'updated_at' => now()
                ]);

                // Prepare message data
                $mailData = [
                    'type' => $transaction->type,
                    'amount' => $transaction->amount,
                    'reference' => $transaction->order_id,
                ];

                // Send WhatsApp message
                if (!empty($user->whatsappNumber)) {
                    $whatsAppService->whatsApp(
                        $user->whatsappNumber,
                        view('template.whatsapp.failed', compact('mailData'))->render()
                    );
                }

                // Send Email notification
                if (!empty($user->email)) {
                    Mail::to($user->email)->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));
                }

                // Send Telegram message
                if (!empty($user->telegram_id)) {
                    $telegramMessage = view('template.telegram.failed', compact('mailData'))->render();
                    Telegram::sendMessage([
                        'chat_id' => $user->telegram_id,
                        'text' => $telegramMessage,
                    ]);
                }

                return response()->json(['message' => 'Transaction refunded successfully']);
            } else {
                Transaction::where('order_id', $transaction->order_id)->update([
                    'status' => 'Refunded',
                    'failed_count' => 1,
                    'updated_at' => now(),
                ]);
                $mailData = [
                    'type' => $transaction->type,
                    'amount' => $transaction->amount,
                    'reference' => $transaction->order_id,
                ];
                Mail::to($transaction->email)->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));

                return response()->json(['message' => 'Transaction refunded successfully']);
            }

            return response()->json(['error' => 'Invalid transaction for refund'], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }


    public function accountDatapin()
    {
        return view('account.datapin');
    }

    public function accountHistory()
    {
        $transactions = Auth::user()->transactions->sortByDesc('created_at');
        return view('account.history', compact('transactions'));
    }

    public function uniqueAccount(Request $request)
    {
        $user = User::where('email', Auth::user()->email)->first();

        // Check if the user exists
        if (!$user) {
            return redirect('/account')->with('error', 'User not found');
        }

        $transaction = Transaction::where('email', $user->email)->first();

        if (!$transaction) {
            // Create customer if it doesn't exist
            $url = env('PAYSTACK_PAYMENT_URL') . "/customer";
            $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
            $contentType = "application/json";

            $createData = [
                "email" => $user->email,
                "first_name" => $user->fName,
                "last_name" => $user->lName,
                "phone" => $user->number,
            ];

            $createResponse = Http::withHeaders([
                'Authorization' => $authorization,
                'Content-Type' => $contentType,
            ])->post($url, $createData);

            $createResponseData = $createResponse->json();
            $customer = $createResponseData['data']['customer_code'];

            if ($createResponseData['status'] == true && $createResponseData['data']['phone'] == null) {
                // Update customer if phone number is null
                $url = env('PAYSTACK_PAYMENT_URL') . "/customer/{$customer}";
                $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
                $contentType = "application/json";


                $data = [
                    'phone' => $user->number,
                ];

                $response = Http::withHeaders([
                    'Authorization' => $authorization,
                    'Content-Type' => $contentType,
                ])->put($url, $data);

                $dataUpdate = $response->json();

                if (!$response->successful() || !$dataUpdate['status']) {
                    return redirect('/account')->with('error', 'Failed to update customer data');
                }
            }

            $virtualurl = env('PAYSTACK_PAYMENT_URL') . "/dedicated_account";
            $virtualdata = [
                'customer' => $customer,
                'preferred_bank' => env('PAYSTACK_BANK'),
            ];

            $response = Http::withHeaders([
                'Authorization' => $authorization,
                'Content-Type' => $contentType,
            ])->post($virtualurl, $virtualdata);

            $virtualAccount = $response->json();

            if (!$response->successful()) {
                return redirect('/account')->with('error', 'Failed to create virtual account');
            }

            // Save the account record
            Account::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'email' => $user->email,
                    'bank_name' => $virtualAccount['data']['bank']['name'],
                    'account_number' => $virtualAccount['data']['account_number'],
                    'account_name' => $virtualAccount['data']['account_name'],
                    'customer' => $customer,
                ]
            );

            return redirect('/account')->with('success', 'Account created successfully');
        } else {
            // Retrieve customer data
            $customer = $transaction->customer;
            $url = env('PAYSTACK_PAYMENT_URL') . "/customer/{$customer}";
            $authorization = "Bearer " . env('PAYSTACK_SECRET_KEY');
            $contentType = "application/json";

            $response = Http::withHeaders([
                'Authorization' => $authorization,
            ])->get($url);

            $responseData = $response->json();

            if (!$response->successful() || !$responseData['status']) {
                return redirect('/account')->with('error', 'Failed to retrieve customer data');
            }

            if ($responseData['data']['first_name'] === null && $responseData['data']['last_name'] === null) {
                // Update customer details
                $data = [
                    'first_name' => $user->fName,
                    'last_name' => $user->lName,
                ];

                $response = Http::withHeaders([
                    'Authorization' => $authorization,
                    'Content-Type' => $contentType,
                ])->put($url, $data);

                $dataUpdate = $response->json();

                if (!$response->successful() || !$dataUpdate['status']) {
                    return redirect('/account')->with('error', 'Failed to update customer data');
                }
            }

            // If everything is successful, create the virtual account
            $virtualurl = env('PAYSTACK_PAYMENT_URL') . "/dedicated_account";
            $virtualdata = [
                'customer' => $customer,
                'preferred_bank' => env('PAYSTACK_BANK'),
            ];

            $response = Http::withHeaders([
                'Authorization' => $authorization,
                'Content-Type' => $contentType,
            ])->post($virtualurl, $virtualdata);

            $virtualAccount = $response->json();

            if (!$response->successful()) {
                return redirect('/account')->with('error', 'Failed to create virtual account');
            }

            // Save the account record
            Account::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'email' => $user->email,
                    'bank_name' => $virtualAccount['data']['bank']['name'],
                    'account_number' => $virtualAccount['data']['account_number'],
                    'account_name' => $virtualAccount['data']['account_name'],
                    'customer' => $customer,
                ]
            );

            return redirect('/account')->with('success', 'Account created successfully');
        }
    }

    public function whatsapp()
    {
        return view('account.whatsapp');
    }

    public function whatsappOtp()
    {
        return view('account.whatsappOtp');
    }

    public function whatsappOtpHandle(Request $request)
    {
        $whatsAppService = app(WhatsAppService::class);

        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'OTP is required',
            'otp.digits' => 'OTP must be 6 digits',
        ]);

        $otp = $request->input('otp');

        if ($otp == session()->get('otp')) {
            $user = Auth::user();
            $user->whatsappNumber = session()->get('number');
            $user->is_whatsapp_verified = now(); // Set to current date/time
            $user->save();

            $message = "
My Boss,

Welcome back to *Tellar*! 🎉

Congratulations on verifying your WhatsApp number! You can now perform transactions seamlessly while chatting with us, without any hassle.

Just say *Hello* to get started.

Stay online without overspending – Tellar's cheap data plans have got you covered! 📱💸
";


            // $whatsAppService->whatsApp(session()->get('number'), $message);
            sendWhatsAppMessage(session()->get('number'), $message);

            session()->forget('otp', 'number', 'otp_time');

            return redirect('/account')->with('success', 'Whatsapp number verified successfully');
            // return redirect('/account')->with('success', 'OTP verified successfully');
        } else {
            return redirect('/account/whatsapp-otp')->with('error', 'Invalid OTP');
        }
    }
}
