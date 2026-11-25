<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\DataPin;
use App\Models\Dataprice;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Support\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DataPinController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pins = DataPin::where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (DataPin $pin) => $this->pinPayload($pin))
            ->values();

        return ApiResponse::success($pins, 'DataPins retrieved successfully');
    }

    public function sizes(): JsonResponse
    {
        $sizes = Dataprice::query()
            ->select('datasize')
            ->selectRaw('MAX(price) as price')
            ->whereNotNull('datasize')
            ->groupBy('datasize')
            ->orderBy('datasize')
            ->get()
            ->map(fn ($row) => [
                'datasize' => $row->datasize,
                'price' => (float) $row->price,
            ])
            ->values();

        return ApiResponse::success($sizes, 'DataPin sizes retrieved successfully');
    }

    public function purchase(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'datasize' => ['required', 'string', 'max:40'],
            'expires_at' => ['required', 'date', 'after:today'],
            'prefix' => ['nullable', 'string', 'max:6', 'regex:/^[A-Za-z0-9]+$/'],
            'max_redemptions' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $plans = Dataprice::where('datasize', $validated['datasize'])->get();

        if ($plans->isEmpty()) {
            return ApiResponse::error(
                'This data size is unavailable for DataPin purchase.',
                422,
                [],
                'datasize_unavailable'
            );
        }

        $unitPrice = (int) ceil((float) $plans->max('price'));

        if ($unitPrice < 1) {
            return ApiResponse::error(
                'This data size is unavailable for DataPin purchase.',
                422,
                [],
                'datasize_unavailable'
            );
        }

        $prefix = isset($validated['prefix']) ? strtoupper(trim($validated['prefix'])) : '';
        $maxRedemptions = (int) $validated['max_redemptions'];
        $total = $unitPrice * $maxRedemptions;

        $issued = DB::transaction(function () use ($validated, $unitPrice, $total, $prefix, $maxRedemptions) {
            $user = request()->user();
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();

            if (! $wallet || (float) $wallet->current_balance < $total) {
                return null;
            }

            do {
                if ($prefix !== '') {
                    $remaining = max(4, 16 - strlen($prefix));
                    $code = $prefix.str_pad(
                        (string) random_int(0, (10 ** $remaining) - 1),
                        $remaining,
                        '0',
                        STR_PAD_LEFT
                    );
                } else {
                    $code = str_pad((string) random_int(0, 9999999999999999), 16, '0', STR_PAD_LEFT);
                }
                $hash = hash('sha256', $code);
            } while (DataPin::where('token_hash', $hash)->exists());

            $orderId = Str::upper(Str::random(12));

            DataPin::create([
                'user_id' => $user->id,
                'token_hash' => $hash,
                'code_suffix' => substr($code, -4),
                'encrypted_code' => Crypt::encryptString($code),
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
                'expires_at' => Carbon::parse($validated['expires_at'])->endOfDay(),
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'order_id' => $orderId,
                'email' => $user->email,
                'status' => 'success',
                'amount' => $total,
                'channel' => 'wallet',
                'type' => 'DataPin '.$validated['datasize'],
                'reference' => 'PIN-'.substr($code, -4),
                'customer' => 'Gift voucher',
                'paid_at' => now(),
            ]);

            $wallet->decrement('current_balance', $total);

            return ['code' => $code, 'order_id' => $orderId];
        });

        if ($issued === null) {
            return ApiResponse::error(
                'Your wallet balance is not enough for this purchase.',
                422,
                [],
                'insufficient_wallet_balance'
            );
        }

        return ApiResponse::created([
            'pin' => $issued,
            'datasize' => $validated['datasize'],
            'unit_price' => $unitPrice,
            'max_redemptions' => $maxRedemptions,
            'total' => $total,
        ], 'Your DataPin is ready. Copy and share the code now; for security, codes are only shown once.');
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $pin = DataPin::with('redemptions')
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (! $pin) {
            return ApiResponse::error('DataPin not found.', 404, [], 'datapin_not_found');
        }

        $code = null;

        try {
            $code = $pin->encrypted_code
                ? Crypt::decryptString($pin->encrypted_code)
                : null;
        } catch (\Throwable $exception) {
            Log::warning('DataPin code decryption failed', ['pin_id' => $pin->id]);
        }

        $payload = $this->pinPayload($pin);
        $payload['code'] = $code;
        $payload['redemptions'] = $pin->redemptions->map(fn ($redemption) => [
            'id' => $redemption->id,
            'phone' => $redemption->phone,
            'network' => $redemption->network,
            'price' => (float) $redemption->price,
            'order_id' => $redemption->order_id,
            'created_at' => $redemption->created_at?->toIso8601String(),
        ])->values();

        return ApiResponse::success($payload, 'DataPin retrieved successfully');
    }

    public function lookup(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pin' => ['required', 'string', 'regex:/^[A-Za-z0-9]{8,20}$/'],
        ]);

        $pin = DataPin::where('token_hash', hash('sha256', $validated['pin']))->first();

        if (! $pin || $pin->status !== 'unused' || ($pin->expires_at && $pin->expires_at->isPast())) {
            return ApiResponse::error(
                'This DataPin is invalid, expired, or has already been used.',
                422,
                [],
                'invalid_datapin'
            );
        }

        $networks = Dataprice::where('datasize', $pin->datasize)
            ->orderBy('network')
            ->get()
            ->map(fn (Dataprice $plan) => [
                'network' => $plan->network,
                'price' => (int) ceil((float) $plan->price),
            ])
            ->unique('network')
            ->values();

        return ApiResponse::success([
            'pin_id' => $pin->id,
            'datasize' => $pin->datasize,
            'remaining_redemptions' => $pin->remainingRedemptions(),
            'expires_at' => $pin->expires_at?->toIso8601String(),
            'networks' => $networks,
        ], 'DataPin found');
    }

    public function redeem(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pin' => ['required', 'string', 'regex:/^[A-Za-z0-9]{8,20}$/'],
            'phone' => ['required', 'string', 'digits:11'],
            'network' => ['required', 'string', 'max:40'],
        ]);

        $pin = DataPin::where('token_hash', hash('sha256', $validated['pin']))->first();

        if (! $pin || ! $pin->isRedeemable()) {
            return ApiResponse::error(
                'This DataPin is invalid, expired, or has already been used.',
                422,
                [],
                'invalid_datapin'
            );
        }

        if ($pin->remainingRedemptions() <= 0) {
            $pin->update(['status' => 'redeemed', 'redeemed_at' => now()]);

            return ApiResponse::error(
                'This DataPin has reached its redemption limit.',
                422,
                [],
                'redemption_limit_reached'
            );
        }

        if ($pin->hasRedeemedPhone($validated['phone'])) {
            return ApiResponse::error(
                'This phone number has already redeemed this DataPin.',
                422,
                ['phone' => ['This phone number has already redeemed this DataPin.']],
                'phone_already_redeemed'
            );
        }

        $chosenPlan = Dataprice::where('network', $validated['network'])
            ->where('datasize', $pin->datasize)
            ->first();

        if (! $chosenPlan) {
            return ApiResponse::error(
                'The selected network does not offer this data size.',
                422,
                [],
                'network_unavailable'
            );
        }

        $chosenPrice = (int) ceil((float) $chosenPlan->price);

        if ($chosenPrice > (int) $pin->price) {
            return ApiResponse::error(
                'The selected network costs more than this DataPin covers. Choose a cheaper network.',
                422,
                [],
                'network_too_expensive'
            );
        }

        $isFirstRedemption = (int) $pin->redemption_count === 0;

        if (! $isFirstRedemption) {
            $creatorWallet = Wallet::where('user_id', $pin->user_id)->lockForUpdate()->first();

            if (! $creatorWallet || (float) $creatorWallet->current_balance < $chosenPrice) {
                return ApiResponse::error(
                    'The pin creator has insufficient wallet balance for this redemption.',
                    422,
                    [],
                    'creator_insufficient_balance'
                );
            }
        }

        $pin = DB::transaction(function () use ($pin, $validated, $chosenPrice) {
            $lockedPin = DataPin::whereKey($pin->id)->lockForUpdate()->first();

            if (! $lockedPin || ! $lockedPin->isRedeemable()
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
            return ApiResponse::error(
                'This DataPin is already being redeemed or is no longer available.',
                422,
                [],
                'datapin_not_available'
            );
        }

        $pin->refresh();

        try {
            $response = getdata($chosenPlan->service_id, $chosenPlan->productCode, $validated['phone']);

            if (isset($response['statuscode']) && (string) $response['statuscode'] === '100') {
                $this->completeRedemption($pin, $validated, $chosenPrice, $isFirstRedemption, $response);

                $pin->refresh();

                return ApiResponse::success(
                    $this->pinPayload($pin),
                    'Data delivered successfully to '.$validated['phone'].'.'
                );
            }

            Log::warning('DataPin redemption provider did not confirm delivery', [
                'pin_id' => $pin->id,
                'response_status' => $response['statuscode'] ?? null,
            ]);

            return ApiResponse::error(
                'We could not confirm delivery. The PIN is locked for review to prevent duplicate data. Contact support with ID '.$pin->purchase_order_id.'.',
                422,
                [],
                'delivery_unconfirmed'
            );
        } catch (\Throwable $exception) {
            Log::error('DataPin redemption error', [
                'pin_id' => $pin->id,
                'exception' => $exception::class,
            ]);

            return ApiResponse::error(
                'We could not confirm delivery. The PIN is locked for review to prevent duplicate data. Contact support with ID '.$pin->purchase_order_id.'.',
                422,
                [],
                'delivery_uncertain'
            );
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $pin = DataPin::where('user_id', $request->user()->id)->find($id);

        if (! $pin) {
            return ApiResponse::error('DataPin not found.', 404, [], 'datapin_not_found');
        }

        $refund = (int) $pin->price * (int) $pin->max_redemptions;

        $deleted = DB::transaction(function () use ($pin, $refund, $request) {
            $lockedPin = DataPin::whereKey($pin->id)->lockForUpdate()->first();

            if (! $lockedPin || (int) $lockedPin->user_id !== (int) $request->user()->id
                || $lockedPin->status !== 'unused' || (int) $lockedPin->redemption_count > 0) {
                return false;
            }

            if ($refund > 0) {
                $wallet = Wallet::where('user_id', $lockedPin->user_id)->lockForUpdate()->first();

                if (! $wallet) {
                    return false;
                }

                $wallet->increment('current_balance', $refund);

                Transaction::create([
                    'user_id' => $lockedPin->user_id,
                    'order_id' => 'DPDEL-'.Str::upper(Str::random(8)),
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
            return ApiResponse::error(
                'Only unused DataPins can be deleted.',
                422,
                [],
                'datapin_not_deletable'
            );
        }

        return ApiResponse::message('DataPin deleted and refunded successfully.');
    }

    private function completeRedemption(
        DataPin $pin,
        array $validated,
        int $chosenPrice,
        bool $isFirstRedemption,
        array $response
    ): void {
        if ($isFirstRedemption) {
            $refund = (int) $pin->price - $chosenPrice;

            if ($refund > 0 && $pin->user_id) {
                $creatorWallet = Wallet::where('user_id', $pin->user_id)->lockForUpdate()->first();

                if ($creatorWallet) {
                    $creatorWallet->increment('current_balance', $refund);

                    Transaction::create([
                        'user_id' => $pin->user_id,
                        'order_id' => 'DPREF-'.Str::upper(Str::random(8)),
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
                    'order_id' => 'DPCHG-'.Str::upper(Str::random(8)),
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
            'type' => $pin->datasize.' '.$validated['network'].' DataPin Redemption',
            'reference' => $response['orderid'] ?? $pin->purchase_order_id,
            'customer' => $validated['phone'],
            'paid_at' => now(),
        ]);
    }

    private function pinPayload(DataPin $pin): array
    {
        return [
            'id' => $pin->id,
            'datasize' => $pin->datasize,
            'price' => (float) $pin->price,
            'max_redemptions' => (int) $pin->max_redemptions,
            'redemption_count' => (int) $pin->redemption_count,
            'remaining_redemptions' => $pin->remainingRedemptions(),
            'status' => $pin->status,
            'code_suffix' => $pin->code_suffix,
            'purchase_order_id' => $pin->purchase_order_id,
            'redeemed_phone' => $pin->redeemed_phone,
            'redeemed_network' => $pin->redeemed_network,
            'expires_at' => $pin->expires_at?->toIso8601String(),
            'redeemed_at' => $pin->redeemed_at?->toIso8601String(),
            'created_at' => $pin->created_at?->toIso8601String(),
        ];
    }
}
