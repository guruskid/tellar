<?php

namespace App\Http\Controllers;

use App\Models\DataPin;
use App\Models\Dataprice;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\OperationalEventRecorder;
use Illuminate\Support\Str;

class DataPinController extends Controller
{
    public function index()
    {
        $pins = DataPin::where('user_id', Auth::id())->latest()->paginate(15);
        $plans = Dataprice::orderBy('network')->orderBy('price')->get();
        $datasizes = Dataprice::distinct()->orderBy('datasize')->pluck('datasize');

        return view('account.datapin', compact('pins', 'plans', 'datasizes'));
    }

    public function show(DataPin $pin)
    {
        abort_unless(Auth::check() && (int) $pin->user_id === (int) Auth::id(), 403);

        $pin->load(['redemptions', 'user']);
        $code = $pin->encrypted_code ? \Illuminate\Support\Facades\Crypt::decryptString($pin->encrypted_code) : null;

        return view('account.datapin-show', compact('pin', 'code'));
    }

    public function destroy(DataPin $pin)
    {
        abort_unless(Auth::check() && (int) $pin->user_id === (int) Auth::id(), 403);

        $deleted = DB::transaction(function () use ($pin) {
            $lockedPin = DataPin::whereKey($pin->id)->lockForUpdate()->first();

            if (! $lockedPin || (int) $lockedPin->user_id !== (int) Auth::id()
                || $lockedPin->status !== 'unused' || (int) $lockedPin->redemption_count > 0) {
                return false;
            }

            $refund = (int) $lockedPin->price * (int) $lockedPin->max_redemptions;
            if ($refund > 0 && $lockedPin->user_id) {
                $wallet = Wallet::where('user_id', $lockedPin->user_id)->lockForUpdate()->first();
                if (! $wallet) {
                    return false;
                }

                $wallet->increment('current_balance', $refund);
                Transaction::create([
                    'user_id' => $lockedPin->user_id,
                    'order_id' => 'DPDEL-' . Str::upper(Str::random(8)),
                    'email' => $lockedPin->user?->email ?? '',
                    'status' => 'success',
                    'amount' => $refund,
                    'channel' => 'datapin',
                    'type' => 'DataPin deletion refund',
                    'reference' => $lockedPin->purchase_order_id,
                    'customer' => 'DataPin refund',
                    'paid_at' => now(),
                ]);
            }

            $lockedPin->delete();

            return true;
        });

        if (! $deleted) {
            return back()->withErrors(['pin' => 'Only unused DataPins can be deleted.']);
        }

        return redirect()->route('account.datapin')->with('status', 'DataPin deleted and refunded successfully.');
    }

    public function purchase(Request $request)
    {
        $validated = $request->validate([
            'datasize' => 'required|string|max:40',
            'expires_at' => 'required|date|after:today',
            'prefix' => 'nullable|string|max:6|regex:/^[A-Za-z0-9]+$/',
            'max_redemptions' => 'required|integer|min:1|max:100',
        ]);

        $plans = Dataprice::where('datasize', $validated['datasize'])->get();
        abort_if($plans->isEmpty(), 422, 'This data size is unavailable for DataPin purchase.');

        $unitPrice = (int) ceil((float) $plans->max('price'));
        abort_if($unitPrice < 1, 422, 'This data size is unavailable for DataPin purchase.');

        $prefix = isset($validated['prefix']) ? strtoupper(trim($validated['prefix'])) : '';
        $maxRedemptions = $validated['max_redemptions'];
        $total = $unitPrice * $maxRedemptions;

        $issuedPins = DB::transaction(function () use ($validated, $unitPrice, $total, $prefix, $maxRedemptions) {
            $user = Auth::user();
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->firstOrFail();

            if ((int) $wallet->current_balance < $total) {
                return null;
            }

            $pins = [];
            do {
                if ($prefix !== '') {
                    $remaining = max(4, 16 - strlen($prefix));
                    $code = $prefix . str_pad((string) random_int(0, (10 ** $remaining) - 1), $remaining, '0', STR_PAD_LEFT);
                } else {
                    $code = str_pad((string) random_int(0, 9999999999999999), 16, '0', STR_PAD_LEFT);
                }
                $hash = hash('sha256', $code);
            } while (DataPin::where('token_hash', $hash)->exists());

            $orderId = Str::upper(Str::random(12));
            $pins[] = ['code' => $code, 'order_id' => $orderId];

            DataPin::create([
                'user_id' => $user->id,
                'token_hash' => $hash,
                'code_suffix' => substr($code, -4),
                'encrypted_code' => \Illuminate\Support\Facades\Crypt::encryptString($code),
                'dataprice_id' => null,
                'network' => null,
                'datasize' => $validated['datasize'],
                'datasize_key' => $validated['datasize'],
                'product_code' => null,
                'service_id' => null,
                'price' => $unitPrice,
                'max_redemptions' => $maxRedemptions,
                'redemption_count' => 0,
                'status' => 'unused',
                'purchase_order_id' => $orderId,
                'expires_at' => \Carbon\Carbon::parse($validated['expires_at'])->endOfDay(),
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'order_id' => $orderId,
                'email' => $user->email,
                'status' => 'success',
                'amount' => $unitPrice * $maxRedemptions,
                'channel' => 'wallet',
                'type' => 'DataPin ' . $validated['datasize'],
                'reference' => 'PIN-' . substr($code, -4),
                'customer' => 'Gift voucher',
                'paid_at' => now(),
            ]);

            $wallet->decrement('current_balance', $total);
            return $pins;
        });

        if ($issuedPins === null) {
            return redirect()->route('insufficient')->with('error', 'Your wallet balance is not enough for this purchase.');
        }

        return redirect()->route('account.datapin')->with('generated_pins', $issuedPins)
            ->with('status', 'Your DataPin is ready. Copy and share the code now; for security, codes are only shown once.');
    }

    public function lookup(Request $request)
    {
        $validated = $request->validate([
            'pin' => 'required|string|regex:/^[A-Za-z0-9]{8,20}$/',
        ]);

        $hash = hash('sha256', $validated['pin']);
        $pin = DataPin::where('token_hash', $hash)->first();

        if (! $pin || $pin->status !== 'unused' || ($pin->expires_at && $pin->expires_at->isPast())) {
            return back()->withErrors(['pin' => 'This DataPin is invalid, expired, or has already been used.'])->withInput();
        }

        return redirect()->route('datapin.details', ['token' => \Illuminate\Support\Facades\Crypt::encryptString((string) $pin->id)]);
    }

    public function details(string $token)
    {
        try {
            $pinId = (int) \Illuminate\Support\Facades\Crypt::decryptString($token);
        } catch (\Throwable $e) {
            return redirect()->route('datapin')->withErrors(['pin' => 'This DataPin link is invalid or has expired.']);
        }

        $pin = DataPin::with('user')->find($pinId);

        if (! $pin || $pin->status !== 'unused' || ($pin->expires_at && $pin->expires_at->isPast())) {
            return redirect()->route('datapin')->withErrors(['pin' => 'This DataPin is invalid, expired, or has already been used.']);
        }

        $networks = Dataprice::distinct()->orderBy('network')->pluck('network');

        return view('datapin-details', compact('pin', 'networks', 'token'));
    }

    public function redeem(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|digits:11',
            'network' => 'required|string|max:40',
            'token' => 'required|string',
        ]);

        try {
            $pinId = (int) \Illuminate\Support\Facades\Crypt::decryptString($validated['token']);
        } catch (\Throwable $e) {
            return redirect()->route('datapin')->withErrors(['pin' => 'This DataPin link is invalid or has expired.']);
        }

        $pin = DataPin::find($pinId);

        if (! $pin || $pin->status !== 'unused' || ($pin->expires_at && $pin->expires_at->isPast())) {
            return redirect()->route('datapin')->withErrors(['pin' => 'This DataPin is invalid, expired, or has already been used.']);
        }

        if ($pin->remainingRedemptions() <= 0) {
            $pin->update(['status' => 'redeemed', 'redeemed_at' => now()]);
            return redirect()->route('datapin')->withErrors(['pin' => 'This DataPin has reached its redemption limit.']);
        }

        if ($pin->hasRedeemedPhone($validated['phone'])) {
            return back()->withErrors(['phone' => 'This phone number has already redeemed this DataPin.'])->withInput();
        }

        $chosenPlan = Dataprice::where('network', $validated['network'])
            ->where('datasize', $pin->datasize)
            ->first();

        if (! $chosenPlan) {
            return back()->withErrors(['network' => 'The selected network does not offer this data size.'])->withInput();
        }

        $chosenPrice = (int) ceil((float) $chosenPlan->price);
        if ($chosenPrice > (int) $pin->price) {
            return back()->withErrors(['network' => 'The selected network costs more than this DataPin covers. Choose a cheaper network.'])->withInput();
        }

        $isFirstRedemption = ((int) $pin->redemption_count === 0);

        if (! $isFirstRedemption) {
            $creatorWallet = Wallet::where('user_id', $pin->user_id)->lockForUpdate()->first();
            if (! $creatorWallet || (float) $creatorWallet->current_balance < $chosenPrice) {
                return back()->withErrors(['network' => 'The pin creator has insufficient wallet balance for this redemption.'])->withInput();
            }
        }

        $pin = DB::transaction(function () use ($pin, $validated, $chosenPrice) {
            $lockedPin = DataPin::whereKey($pin->id)->lockForUpdate()->first();

            // Recheck under the lock: another request may have reserved or redeemed this PIN.
            if (! $lockedPin || $lockedPin->status !== 'unused'
                || ($lockedPin->expires_at && $lockedPin->expires_at->isPast())
                || $lockedPin->remainingRedemptions() <= 0
                || $lockedPin->hasRedeemedPhone($validated['phone'])) {
                return null;
            }

            $lockedPin->update([
                'status' => 'processing',
                'redeemed_phone' => $validated['phone'],
                'redeemed_network' => $validated['network'],
                'redeemed_price' => $chosenPrice,
                'redemption_order_id' => Str::upper(Str::random(12)),
            ]);

            return $lockedPin->fresh();
        });

        if (! $pin) {
            return redirect()->route('datapin')->withErrors(['pin' => 'This PIN is already being redeemed or is no longer available.']);
        }

        $pin->refresh();

        try {
            $response = getdata($chosenPlan->service_id, $chosenPlan->productCode, $validated['phone']);
            if (isset($response['statuscode']) && (string) $response['statuscode'] === '100') {
                if ($isFirstRedemption) {
                    $refund = (int) $pin->price - $chosenPrice;
                    if ($refund > 0 && $pin->user_id) {
                        $creatorWallet = Wallet::where('user_id', $pin->user_id)->lockForUpdate()->first();
                        if ($creatorWallet) {
                            $creatorWallet->increment('current_balance', $refund);
                            Transaction::create([
                                'user_id' => $pin->user_id,
                                'order_id' => 'DPREF-' . Str::upper(Str::random(8)),
                                'email' => $pin->user?->email ?? '',
                                'status' => 'success',
                                'amount' => $refund,
                                'channel' => 'datapin',
                                'type' => 'DataPin network refund',
                                'reference' => $pin->purchase_order_id,
                                'customer' => 'DataPin refund',
                                'paid_at' => now(),
                            ]);
                        }
                    }
                } else {
                    $creatorWallet = Wallet::where('user_id', $pin->user_id)->lockForUpdate()->first();
                    if ($creatorWallet) {
                        $creatorWallet->decrement('current_balance', $chosenPrice);
                        Transaction::create([
                            'user_id' => $pin->user_id,
                            'order_id' => 'DPCHG-' . Str::upper(Str::random(8)),
                            'email' => $pin->user?->email ?? '',
                            'status' => 'success',
                            'amount' => $chosenPrice,
                            'channel' => 'datapin',
                            'type' => 'DataPin redemption charge',
                            'reference' => $pin->purchase_order_id,
                            'customer' => 'DataPin charge',
                            'paid_at' => now(),
                        ]);
                    }
                }

                $pin->redemptions()->create([
                    'phone' => $validated['phone'],
                    'network' => $validated['network'],
                    'price' => $chosenPrice,
                    'order_id' => $pin->redemption_order_id,
                ]);

                $pin->increment('redemption_count');
                $pin->refresh();

                if ($pin->remainingRedemptions() <= 0) {
                    $pin->update(['status' => 'redeemed', 'redeemed_at' => now()]);
                } else {
                    $pin->update(['status' => 'unused']);
                }
                Transaction::create([
                    'user_id' => $pin->user_id,
                    'order_id' => $pin->redemption_order_id,
                    'email' => $pin->user?->email ?? '',
                    'status' => 'Approved',
                    'amount' => $chosenPrice,
                    'channel' => 'datapin',
                    'type' => $pin->datasize . ' ' . $validated['network'] . ' DataPin Redemption',
                    'reference' => $response['orderid'] ?? $pin->purchase_order_id,
                    'customer' => $validated['phone'],
                    'paid_at' => now(),
                ]);


                return redirect()->route('datapin')->with('redeem_status', 'Data delivered successfully to ' . $validated['phone'] . '.');
            }

            $pin->update(['status' => 'unused']);
            Log::warning('DataPin redemption provider did not confirm delivery', [
                'pin_id' => $pin->id,
                'response_status' => $response['statuscode'] ?? null,
            ]);
            app(OperationalEventRecorder::class)->record('datapin.delivery_unconfirmed', 'The provider did not confirm DataPin delivery; the voucher is locked pending review.', [
                'pin_id' => $pin->id,
                'purchase_order_id' => $pin->purchase_order_id,
                'response_status' => $response['statuscode'] ?? null,
            ], 'warning', $pin->user_id);
        } catch (\Throwable $exception) {
            Log::error('DataPin redemption error', ['pin_id' => $pin->id, 'exception' => $exception::class]);
            app(OperationalEventRecorder::class)->record('datapin.delivery_uncertain', 'DataPin delivery ended with an uncertain provider response; the voucher remains locked.', [
                'pin_id' => $pin->id,
                'purchase_order_id' => $pin->purchase_order_id,
                'exception' => $exception::class,
            ], 'critical', $pin->user_id);
        }

        return redirect()->route('datapin')->withErrors(['pin' => 'We could not confirm delivery. The PIN is locked for review to prevent duplicate data. Contact support with ID ' . $pin->purchase_order_id . '.']);
    }
}
