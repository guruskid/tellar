<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\ThirdWallet;
use App\Models\Dataprice;
use App\Models\DataDial;
use App\Models\SavedRecipient;
use App\Models\ApiUsageLog;
use App\Models\Webhook;
use App\Models\KycSubmission;
use App\Models\SupportCase;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Mail\Mailer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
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
                $transactions = Transaction::where('email', $user->email)->orderBy('created_at', 'desc')->limit(10)->get();
                $transactionsCount = Transaction::where('email', $user->email)->whereIn('type', $type)->count();
            } else {
                // If it's not an email address, retrieve Transactions by user ID
                $transactions = Transaction::where('user_id', $user->id)->orderBy('created_at', 'desc')->limit(10)->get();
                $transactionsCount = Transaction::where('user_id', $user->id)->whereIn('type', $type)->count();
            }

            if ($user->role == 1) {
                $dataDial = DataDial::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
                return view('account.index', compact('walletData', 'transactions', 'transactionsCount', 'dataDial'));
            } elseif ($user->role == 2) {
                $allusers = User::all();
                $alltransactions = Transaction::all();
                $allwallets = Wallet::all();
                $thirdwallets = ThirdWallet::all();
                $dataDial = DataDial::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
                $alltransact = Transaction::latest('created_at')->limit(10)->get();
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
            $user = Auth::user();

            $tokens = $user->tokens()->latest()->get();
            $usage = ApiUsageLog::whereIn('token_id', $tokens->pluck('id'))
                ->selectRaw('token_id, COUNT(*) as hits, MAX(created_at) as last_hit')
                ->groupBy('token_id')
                ->get()
                ->keyBy('token_id');

            $webhooks = Webhook::where('user_id', $user->id)->latest()->get();
            $kycSubmission = KycSubmission::where('user_id', $user->id)->latest()->first();

            return view('account.profile', [
                'tokens' => $tokens,
                'usage' => $usage,
                'webhooks' => $webhooks,
                'kycSubmission' => $kycSubmission,
                'plainTextToken' => session('plain_text_token'),
            ]);
        } else {
            return redirect()->route('signin')->with('error', 'Please log in to access your account.');
        }
    }

    public function accountDatadial()
    {
        $entries = DataDial::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();

        $networks = ['MTN', 'Airtel', 'GLO', '9 Mobile'];
        $isAgent = (int) Auth::user()->role === 7;

        $dataprice = Cache::remember('dataprice', 60, function () {
            return Dataprice::all();
        });

        return view('account.datadial', compact('entries', 'networks', 'isAgent', 'dataprice'));
    }

    public function accountFavorite()
    {
        $savedRecipients = SavedRecipient::where('user_id', Auth::id())->latest()->get();

        return view('account.favorites', compact('savedRecipients'));
    }

    public function updateNotificationPreferences(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'notify_email' => 'nullable|boolean',
            'notify_whatsapp' => 'nullable|boolean',
            'notify_telegram' => 'nullable|boolean',
            'notify_low_balance' => 'nullable|boolean',
            'two_factor_enabled' => 'nullable|boolean',
        ]);

        $user->update([
            'notify_email' => (bool) ($data['notify_email'] ?? false),
            'notify_whatsapp' => (bool) ($data['notify_whatsapp'] ?? false),
            'notify_telegram' => (bool) ($data['notify_telegram'] ?? false),
            'notify_low_balance' => (bool) ($data['notify_low_balance'] ?? false),
            'two_factor_enabled' => (bool) ($data['two_factor_enabled'] ?? false),
        ]);

        return back()->with('status', 'Notification preferences updated.');
    }


    public function receipt($id)
    {
        $user = Auth::user();
        $transaction = Transaction::whereKey($id)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if (!empty($user->email)) {
                    $query->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                }
            })
            ->firstOrFail();

        $shareUrl = URL::temporarySignedRoute(
            'account.receipt.shared',
            now()->addDays(30),
            ['id' => $transaction->id]
        );

        return view('account.receipt', compact('transaction', 'shareUrl'));
    }

    public function sharedReceipt($id)
    {
        $transaction = Transaction::with('events')->findOrFail($id);

        $transaction->customer = $this->maskReceiptIdentity($transaction->customer);

        return view('account.receipt', [
            'transaction' => $transaction,
            'shareUrl' => null,
            'shared' => true,
        ]);
    }

    /**
     * Mask an email address or phone/meter number so a shared receipt never
     * reveals the full recipient identity.
     */
    private function maskReceiptIdentity(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return $value;
        }

        if (str_contains($value, '@')) {
            [$local, $domain] = explode('@', $value, 2);
            $visible = substr($local, 0, 2);

            return $visible . str_repeat('*', max(1, strlen($local) - 2)) . '@' . $domain;
        }

        $digits = preg_replace('/\D+/', '', $value);

        if (strlen($digits) >= 7) {
            $start = substr($digits, 0, 3);
            $end = substr($digits, -2);

            return $start . str_repeat('*', max(1, strlen($digits) - 5)) . $end;
        }

        $visible = substr($value, 0, 2);

        return $visible . str_repeat('*', max(1, strlen($value) - 2));
    }

    public function walletStatement()
    {
        $user = Auth::user();
        $transactions = Transaction::query()
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if (!empty($user->email)) {
                    $query->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                }
            });

        return response()->streamDownload(function () use ($transactions) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Date', 'Order ID', 'Description', 'Status', 'Amount (NGN)', 'Channel', 'Recipient', 'Reference'], ',', '"', '\\');

            foreach ($transactions->orderBy('created_at')->cursor() as $transaction) {
                $values = [
                    $transaction->created_at?->toDateTimeString(),
                    $transaction->order_id,
                    $transaction->type,
                    $transaction->status,
                    $transaction->amount,
                    $transaction->channel,
                    $transaction->customer,
                    $transaction->reference,
                ];

                fputcsv($output, array_map(function ($value) {
                    $value = (string) ($value ?? '');
                    return preg_match('/^[=+@]/', $value) || (str_starts_with($value, '-') && !is_numeric($value))
                        ? "'" . $value
                        : $value;
                }, $values), ',', '"', '\\');
            }

            fclose($output);
        }, 'tellar-wallet-statement-' . now()->format('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function accountTransactions(Request $request)
    {
        $validated = $request->validate([
            'transid' => 'nullable|string|max:100',
        ]);
        $search = trim($validated['transid'] ?? '');
        $user = Auth::user();

        $transactions = Transaction::query()
            ->when((int) $user->role !== 2, function ($query) use ($user) {
                $query->where(function ($matches) use ($user) {
                    $matches->where('user_id', $user->id);
                    if ($user->email) {
                        $matches->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                    }
                });
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($matches) use ($search) {
                    $matches->where('order_id', 'like', '%' . $search . '%')
                        ->orWhere('reference', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('created_at');

        $alltransact = $transactions->paginate(25)->withQueryString();

        return view('account.transactions', compact('alltransact'));
    }

    public function transactionTracker()
    {
        $user = Auth::user();
        $transactions = Transaction::query()
            ->with('events')
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if (!empty($user->email)) {
                    $query->orWhere(function ($legacy) use ($user) {
                        $legacy->where('user_id', 0)->where('email', $user->email);
                    });
                }
            })
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('account.tracker', compact('transactions'));
    }

    public function transactionSupport(Request $request, $id)
    {
        $user = Auth::user();
        $transaction = Transaction::query()
            ->whereKey($id)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if (!empty($user->email)) {
                    $query->orWhere(function ($legacy) use ($user) {
                        $legacy->where('user_id', 0)->where('email', $user->email);
                    });
                }
            })
            ->firstOrFail();

        $data = $request->validate([
            'message' => 'required|string|min:10|max:2000',
        ]);

        $priority = (float) $transaction->amount >= 50000 ? 'high' : 'normal';
        $case = SupportCase::create([
            'user_id' => $user->id,
            'transaction_id' => $transaction->id,
            'subject' => 'Transaction support: ' . Str::limit((string) $transaction->order_id, 120, ''),
            'message' => $data['message'],
            'priority' => $priority,
            'due_at' => now()->addHours((int) config('tellar.support_first_response_hours', 24)),
        ]);

        app(\App\Services\NotificationService::class)->send(
            $user,
            'support',
            'Support case #' . $case->id . ' opened',
            'We received your request about ' . ($transaction->order_id ?: 'a transaction') . '. Our team will respond by ' . $case->due_at->format('M d, Y h:i A') . '.',
            route('account.support-cases')
        );

        $mailData = [
            'subject' => 'Transaction support request',
            'name' => trim($user->fName . ' ' . $user->lName),
            'email' => $user->email,
            'mobile' => $user->number,
            'message' => "Support case: #{$case->id}\nTransaction ID: {$transaction->order_id}\nService: {$transaction->type}\nStatus: {$transaction->status}\nAmount: {$transaction->amount}\nProvider reference: " . ($transaction->reference ?: 'N/A') . "\nTrace ID: " . ($transaction->tracking ?: 'N/A') . "\n\nCustomer message:\n" . $data['message'],
        ];

        try {
            Mail::to('support@tellar.ng')->send(new Mailer($mailData, 'template.supportrequest', $mailData['subject'] . ' - ' . Str::limit((string) $transaction->order_id, 40, '')));
        } catch (\Throwable $exception) {
            Log::error('Support case notification email failed', [
                'case_id' => $case->id,
                'exception' => $exception::class,
            ]);

            return back()->with('status', 'Support case #' . $case->id . ' was saved, but we could not send the notification email. Please contact support and quote this case number.');
        }

        return back()->with('status', 'Support case #' . $case->id . ' was opened for transaction ' . $transaction->order_id . '.');
    }

    public function repeatPurchase($id)
    {
        $user = Auth::user();
        $transaction = Transaction::query()
            ->whereKey($id)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if (!empty($user->email)) {
                    $query->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                }
            })
            ->firstOrFail();

        $type = strtolower((string) $transaction->type);
        $service = str_contains($type, 'electricity')
            ? 'electricity'
            : (str_contains($type, 'airtime') ? 'airtime' : (str_contains($type, 'data') ? 'data' : null));

        abort_if($service === null, 422, 'This transaction cannot be repeated from the tracker.');
        abort_if(empty($transaction->customer), 422, 'This transaction has no saved recipient.');

        $provider = null;
        if ($service === 'electricity') {
            $provider = trim((string) preg_replace('/\s*electricity top up.*$/i', '', (string) $transaction->type));
        } elseif ($service === 'airtime') {
            $provider = trim((string) preg_replace('/\s*airtime top up.*$/i', '', (string) $transaction->type));
        } else {
            foreach (['MTN', 'GLO', 'Airtel', '9 Mobile', '9mobile'] as $network) {
                if (stripos((string) $transaction->type, $network) !== false) {
                    $provider = $network;
                    break;
                }
            }
        }

        session(['saved_purchase' => [
            'service' => $service,
            'recipient' => $transaction->customer,
            'provider' => $provider,
        ]]);

        return redirect()->route('home')->with('status', 'Recipient loaded from ' . ($transaction->order_id ?: 'your transaction') . '. Choose the plan and confirm the purchase.');
    }

    public function adminUsers(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
        ]);
        $search = trim($validated['search'] ?? '');
        $searchTerms = preg_split('/\s+/', $search, -1, PREG_SPLIT_NO_EMPTY);

        $users = User::with('wallet')
            ->when($search !== '', function ($query) use ($search, $searchTerms) {
                $query->where(function ($matches) use ($search, $searchTerms) {
                    $matches->where(function ($terms) use ($searchTerms) {
                        foreach ($searchTerms as $term) {
                            $terms->where(function ($termMatches) use ($term) {
                                $termMatches->where('fName', 'like', '%' . $term . '%')
                                    ->orWhere('lName', 'like', '%' . $term . '%')
                                    ->orWhere('email', 'like', '%' . $term . '%')
                                    ->orWhere('number', 'like', '%' . $term . '%');
                            });
                        }
                    });
                    if (ctype_digit($search)) {
                        $matches->orWhere('id', (int) $search);
                    }
                });
            })
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('account.admin-users', compact('users', 'search'));
    }

    public function updatePermissions(Request $request, $id)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $user = User::findOrFail($id);
        $permissions = collect(explode(',', (string) $request->input('permissions', '')))
            ->map(fn ($permission) => trim($permission))
            ->filter()
            ->values()
            ->all();

        $user->update(['admin_permissions' => $permissions ?: null]);

        return back()->with('status', 'Admin permissions updated.');
    }

    public function toggleKyc($id)
    {

        $user = User::findOrFail($id);
        $verified = $user->kyc_status !== 'verified';
        $user->update([
            'kyc_status' => $verified ? 'verified' : 'unverified',
            'kyc_verified_at' => $verified ? now() : null,
        ]);

        return back()->with('status', 'KYC status updated to ' . $user->kyc_status . '.');
    }

    public function toggleReseller($id)
    {

        abort_unless((int) Auth::user()->role === 2, 403);
        $user = User::findOrFail($id);
        $user->update(['is_reseller' => ! $user->is_reseller]);

        return back()->with('status', 'Reseller pricing ' . ($user->is_reseller ? 'enabled' : 'disabled') . ' for ' . ($user->email ?: 'this user') . '.');
    }

    public function adminUserDetails($id)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $user = User::with(['wallet', 'account'])->findOrFail($id);
        $transactions = Transaction::query()
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id);
                if ($user->email) {
                    $query->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                }
            })
            ->latest()
            ->paginate(20, ['*'], 'transactions');
        $supportCases = SupportCase::where('user_id', $user->id)->latest()->paginate(10, ['*'], 'cases');

        return view('account.admin-user-details', compact('user', 'transactions', 'supportCases'));
    }

    public function accountTransactionsDetails($id)
    {
        $user = Auth::user();

        $transaction = Transaction::query()
            ->whereKey($id)
            ->when((int) $user->role !== 2, function ($query) use ($user) {
                $query->where(function ($matches) use ($user) {
                    $matches->where('user_id', $user->id);
                    if (!empty($user->email)) {
                        $matches->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                    }
                });
            })
            ->firstOrFail();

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
            $result = DB::transaction(function () use ($id) {
                $transaction = Transaction::whereKey($id)->lockForUpdate()->firstOrFail();

                if ((int) $transaction->failed_count === 1 || strtolower($transaction->status) === 'refunded') {
                    return ['already_refunded' => true];
                }

                if (!in_array(strtolower($transaction->status), ['cancelled', 'canceled', 'failure', 'failed'], true)) {
                    return ['not_refundable' => true];
                }

                $user = $transaction->user_id ? User::find($transaction->user_id) : null;
                if (!$transaction->user_id || !$user) {
                    return ['user_missing' => true];
                }

                $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();
                if (!$wallet) {
                    return ['wallet_missing' => true];
                }

                $wallet->increment('current_balance', $transaction->amount);
                $transaction->update([
                    'status' => 'Refunded',
                    'failed_count' => 1,
                ]);

                $refundEntry = Transaction::create([
                    'user_id' => $user->id,
                    'order_id' => Str::upper(Str::random(10)),
                    'email' => $user->email,
                    'status' => 'success',
                    'amount' => $transaction->amount,
                    'channel' => 'wallet',
                    'type' => 'Wallet Refund',
                    'reference' => $transaction->order_id,
                    'customer' => $transaction->customer ?? $user->number,
                    'paid_at' => now(),
                ]);

                return [
                    'transaction' => $transaction->fresh(),
                    'user' => $user,
                    'refund_entry' => $refundEntry,
                ];
            });

            if (isset($result['already_refunded'])) {
                return response()->json(['error' => 'This transaction has already been refunded.'], 409);
            }
            if (isset($result['user_missing'])) {
                return response()->json(['error' => 'User not found for this transaction.'], 404);
            }
            if (isset($result['wallet_missing'])) {
                return response()->json(['error' => 'Wallet not found for this user.'], 404);
            }
            if (isset($result['not_refundable'])) {
                return response()->json(['error' => 'Only failed or cancelled transactions can be refunded to a wallet.'], 422);
            }

            $transaction = $result['transaction'];
            $user = $result['user'];
            $mailData = [
                'type' => $transaction->type,
                'amount' => $transaction->amount,
                'reference' => $transaction->order_id,
            ];

            if ($user && !empty($user->whatsappNumber)) {
                app(WhatsAppService::class)->whatsApp(
                    $user->whatsappNumber,
                    view('template.whatsapp.failed', compact('mailData'))->render()
                );
            }
            if (!empty($user?->email ?? $transaction->email)) {
                Mail::to($user?->email ?? $transaction->email)
                    ->send(new Mailer($mailData, 'template.failed', 'Failed Transaction'));
            }
            if ($user && !empty($user->telegram_id)) {
                Telegram::sendMessage([
                    'chat_id' => $user->telegram_id,
                    'text' => view('template.telegram.failed', compact('mailData'))->render(),
                ]);
            }

            app(\App\Services\NotificationService::class)->send(
                $user,
                'transaction',
                'Refund issued',
                'NGN ' . number_format((float) $transaction->amount, 2) . ' has been returned to your wallet for ' . ($transaction->order_id ?: 'your transaction') . '.',
                url('/account/tracker')
            );

            return response()->json(['message' => 'Transaction refunded successfully']);
        } catch (\Throwable $exception) {
            Log::error('Admin transaction refund failed', [
                'transaction_id' => $id,
                'exception' => $exception::class,
            ]);

            return response()->json(['error' => 'Unable to process this refund.'], 500);
        }
    }


    public function accountDatapin()
    {
        return app(DataPinController::class)->index();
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
            $url = config('services.paystack.base_url') . "/customer";
            $authorization = "Bearer " . config('services.paystack.secret_key');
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
                $url = config('services.paystack.base_url') . "/customer/{$customer}";
                $authorization = "Bearer " . config('services.paystack.secret_key');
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

            $virtualurl = config('services.paystack.base_url') . "/dedicated_account";
            $virtualdata = [
                'customer' => $customer,
                'preferred_bank' => config('services.paystack.bank'),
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
            $url = config('services.paystack.base_url') . "/customer/{$customer}";
            $authorization = "Bearer " . config('services.paystack.secret_key');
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
            $virtualurl = config('services.paystack.base_url') . "/dedicated_account";
            $virtualdata = [
                'customer' => $customer,
                'preferred_bank' => config('services.paystack.bank'),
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

    public function loyaltyPage()
    {
        $user = Auth::user();
        return view('account.loyalty', compact('user'));
    }

    public function redeemLoyalty(\Illuminate\Http\Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'points' => ['required', 'integer', 'min:100'],
        ]);

        $points = (int) $data['points'];
        if ($points % 100 !== 0) {
            return back()->withErrors(['points' => 'Points must be in multiples of 100.']);
        }
        if ($user->loyalty_points < $points) {
            return back()->withErrors(['points' => 'You do not have enough loyalty points.']);
        }

        $credit = $points;

        $user->decrement('loyalty_points', $points);
        $wallet = $user->wallet;
        if ($wallet) {
            $wallet->increment('current_balance', $credit);
        }

        \App\Models\Transaction::create([
            'user_id' => $user->id,
            'order_id' => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(10)),
            'email' => $user->email,
            'status' => 'successful',
            'amount' => $credit,
            'channel' => 'loyalty',
            'type' => 'Loyalty Points Redemption',
            'paid_at' => now(),
        ]);

        return redirect()->route('account.loyalty')->with('status', "Redeemed {$points} points for NGN " . number_format($credit, 2) . ".");
    }

    public function referralLeaderboard()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $leaders = \App\Models\User::orderByDesc('referral_count')
            ->limit(20)
            ->get(['id', 'fName', 'lName', 'referral_count', 'referral']);

        $user = Auth::user();
        $rank = \App\Models\User::where('referral_count', '>', (int) ($user->referral_count ?? 0))->count() + 1;

        return view('account.referrals', compact('leaders', 'user', 'rank'));
    }

    public function providerCosts()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $groups = \App\Models\Dataprice::select('network', 'service_id')
            ->selectRaw('MIN(price) as min_price, MAX(price) as max_price, COUNT(*) as plans')
            ->groupBy('network', 'service_id')
            ->orderBy('network')
            ->get();

        $health = app(\App\Services\ProviderHealthService::class)->statuses();

        return view('account.admin-provider-costs', compact('groups', 'health'));
    }

    public function exportTransactions()
    {
        $user = Auth::user();
        $query = \App\Models\Transaction::query();
        if ((int) $user->role !== 2) {
            $query->where('user_id', $user->id);
        }

        $filename = 'transactions-' . now()->format('YmdHis') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Order ID', 'Type', 'Amount', 'Status', 'Channel', 'Customer', 'Created At']);
            $query->orderByDesc('created_at')->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->id,
                        $row->order_id,
                        $row->type,
                        $row->amount,
                        $row->status,
                        $row->channel,
                        $row->customer,
                        $row->created_at,
                    ]);
                }
            });
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}