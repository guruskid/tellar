<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\ProviderUnavailableException;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\TransactionResource;
use App\Models\Airtimeprice;
use App\Models\Dataprice;
use App\Models\Electricity;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\ProviderHealthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class PurchaseController extends Controller
{
    public function airtime(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required_without:number', 'digits:11'],
            'number' => ['required_without:phone', 'digits:11'],
            'network' => ['required', 'string', 'max:64'],
            'amount' => ['required', 'numeric', 'min:50', 'max:500000'],
            'email' => ['nullable', 'email', 'max:191'],
        ]);

        $number = $data['phone'] ?? $data['number'];
        $user = $request->user();

        if ($guard = $this->kycGuard($user)) {
            return $guard;
        }

        $network = Airtimeprice::where('service_id', $data['network'])
            ->orWhere('network', $data['network'])
            ->first();

        if (! $network) {
            return ApiResponse::error('That network is not available right now.', 422, [], 'network_unavailable');
        }

        $amount = (float) $data['amount'];
        $charged = (int) round($amount * ($user->isAgent() ? 0.985 : 0.995));

        $reservation = $this->reserve($user, $charged, [
            'order_id' => 'AIR-'.Str::upper(Str::random(10)),
            'amount' => $amount,
            'type' => $network->network.' Airtime Top Up',
            'customer' => $number,
            'email' => $data['email'] ?? $user->email,
        ]);

        if ($reservation instanceof JsonResponse) {
            return $reservation;
        }

        $transaction = $reservation['transaction'];

        try {
            $provider = dataArtime('phoneNumber', $number, $amount, $network->service_id, $network->service_type);
        } catch (Throwable $exception) {
            Log::error('API v1 airtime provider error', ['transaction' => $transaction->id, 'exception' => $exception->getMessage()]);

            return $this->failAndRefund($transaction, $charged, 'The provider did not respond. Your wallet has been refunded.');
        }

        $providerStatus = strtolower(trim((string) ($provider['details']['status'] ?? '')));
        $acceptedStatuses = ['approved', 'processing', 'success', 'successful', 'delivered', 'completed'];
        $accepted = is_array($provider)
            && strtolower((string) ($provider['message'] ?? '')) === 'success'
            && in_array($providerStatus, $acceptedStatuses, true);

        if (! $accepted) {
            $this->refund($transaction, $charged);

            $transaction->forceFill([
                'status' => 'failed',
                'reference' => $provider['details']['trans_id'] ?? null,
            ])->save();

            return ApiResponse::error(
                $provider['message'] ?? 'The airtime purchase failed. Your wallet has been refunded.',
                422,
                [],
                'purchase_failed',
                ['transaction' => (new TransactionResource($transaction->fresh()))->resolve()]
            );
        }

        $isProcessing = $providerStatus === 'processing';
        $transaction->forceFill([
            'status' => $isProcessing ? 'Processing' : 'successful',
            'reference' => $provider['details']['trans_id'] ?? null,
        ])->save();

        return ApiResponse::success([
            'transaction' => new TransactionResource($transaction->fresh()),
            'wallet' => $this->walletPayload($user),
        ], $isProcessing ? 'Airtime purchase is processing' : 'Airtime purchase successful', $isProcessing ? 202 : 200);
    }

    public function data(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required_without:number', 'digits:11'],
            'number' => ['required_without:phone', 'digits:11'],
            'network' => ['nullable', 'string', 'max:64'],
            'plan_id' => ['nullable', 'integer'],
            'plan' => ['nullable', 'string', 'max:120'],
            'dataplan' => ['nullable', 'string', 'max:120'],
            'product_code' => ['nullable', 'string', 'max:120'],
            'productCode' => ['nullable', 'string', 'max:120'],
            'datasize' => ['nullable', 'string', 'max:64'],
            'data_size' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:191'],
        ]);

        $number = $data['phone'] ?? $data['number'];
        $user = $request->user();

        if ($guard = $this->kycGuard($user)) {
            return $guard;
        }

        $planCode = trim((string) ($data['plan'] ?? $data['dataplan'] ?? $data['product_code'] ?? $data['productCode'] ?? ''));
        $dataSize = trim((string) ($data['datasize'] ?? $data['data_size'] ?? ''));

        if (empty($data['plan_id']) && $planCode === '' && $dataSize === '') {
            return ApiResponse::error(
                'Choose a data plan with plan_id, product_code or data_size.',
                422,
                ['plan_id' => ['A plan is required.']],
                'plan_required'
            );
        }

        $plan = Dataprice::query()
            ->when($data['plan_id'] ?? null, fn ($query, $id) => $query->whereKey($id))
            ->when($planCode !== '', fn ($query) => $query->where('productCode', $planCode))
            ->when($dataSize !== '', fn ($query) => $query->where('datasize', $dataSize))
            ->when($data['network'] ?? null, function ($query, $network) {
                $query->where(function ($matches) use ($network) {
                    $matches->where('network', $network)->orWhere('service_id', $network);
                });
            })
            ->orderBy('price')
            ->first();

        if (! $plan) {
            return ApiResponse::error('The selected data plan is not available.', 422, [], 'plan_unavailable');
        }

        $gross = (float) $plan->price;
        $charged = (int) round($gross);

        $reservation = $this->reserve($user, $charged, [
            'order_id' => 'DATA-'.Str::upper(Str::random(10)),
            'amount' => $gross,
            'type' => $plan->datasize.' '.$plan->network.' Data Top Up',
            'customer' => $number,
            'email' => $data['email'] ?? $user->email,
        ]);

        if ($reservation instanceof JsonResponse) {
            return $reservation;
        }

        $transaction = $reservation['transaction'];
        $health = app(ProviderHealthService::class);
        $primary = config('tellar.provider_failover.data.primary', 'clubkonnect');

        try {
            $provider = $health->run($primary, 'data', fn () => getdata($plan->service_id, $plan->productCode, $number));
        } catch (ProviderUnavailableException $exception) {
            return $this->failAndRefund($transaction, $charged, 'The data provider is temporarily unavailable. Your wallet has been refunded.', 503);
        } catch (Throwable $exception) {
            Log::error('API v1 data provider error', ['transaction' => $transaction->id, 'exception' => $exception->getMessage()]);

            return $this->failAndRefund($transaction, $charged, 'The data provider did not respond. Your wallet has been refunded.', 502);
        }

        $successful = is_array($provider) && (string) ($provider['statuscode'] ?? '') === '100';

        if (! $successful) {
            $health->recordFailure($primary, 'data', 'Provider returned status code '.($provider['statuscode'] ?? 'unknown'));
            $this->refund($transaction, $charged);

            $transaction->forceFill([
                'status' => 'failed',
                'tracking' => $provider['orderid'] ?? null,
            ])->save();

            return ApiResponse::error(
                'The data purchase failed. Your wallet has been refunded.',
                422,
                [],
                'purchase_failed',
                ['transaction' => (new TransactionResource($transaction->fresh()))->resolve()]
            );
        }

        $transaction->forceFill([
            'status' => 'successful',
            'tracking' => $provider['orderid'] ?? null,
            'reference' => $provider['orderid'] ?? null,
        ])->save();

        return ApiResponse::success([
            'transaction' => new TransactionResource($transaction->fresh()),
            'wallet' => $this->walletPayload($user),
        ], 'Data purchase successful');
    }

    public function electricity(Request $request): JsonResponse
    {
        $data = $request->validate([
            'meter_number' => ['required_without:meternumber', 'string', 'digits_between:8,20'],
            'meternumber' => ['required_without:meter_number', 'string', 'digits_between:8,20'],
            'provider' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:100', 'max:1000000'],
            'phone' => ['required_without:mobile', 'digits:11'],
            'mobile' => ['required_without:phone', 'digits:11'],
            'email' => ['nullable', 'email', 'max:191'],
        ]);

        $meter = $data['meter_number'] ?? $data['meternumber'];
        $phone = $data['phone'] ?? $data['mobile'];
        $user = $request->user();

        if ($guard = $this->kycGuard($user)) {
            return $guard;
        }

        $provider = Electricity::where('service_id', $data['provider'])
            ->orWhere('provider', $data['provider'])
            ->first();

        if (! $provider) {
            return ApiResponse::error('That electricity provider is not available.', 422, [], 'provider_not_found');
        }

        $amount = (float) $data['amount'];
        $charged = (int) round($amount);

        $reservation = $this->reserve($user, $charged, [
            'order_id' => 'ELEC-'.Str::upper(Str::random(10)),
            'amount' => $amount,
            'type' => $provider->provider.' Electricity Top Up',
            'customer' => $meter,
            'email' => $data['email'] ?? $user->email,
        ]);

        if ($reservation instanceof JsonResponse) {
            return $reservation;
        }

        $transaction = $reservation['transaction'];

        try {
            $response = payelect($provider->service_id, $meter, $amount, $phone);
        } catch (Throwable $exception) {
            Log::error('API v1 electricity provider error', ['transaction' => $transaction->id, 'exception' => $exception->getMessage()]);

            return $this->failAndRefund($transaction, $charged, 'The electricity provider did not respond. Your wallet has been refunded.', 502);
        }

        $transactionData = $response['content']['transactions'] ?? null;

        if (! is_array($response) || ! is_array($transactionData) || ! isset($transactionData['transactionId'])) {
            return $this->failAndRefund($transaction, $charged, 'The electricity provider returned an invalid response. Your wallet has been refunded.', 502);
        }

        $status = $this->electricityStatus($response, $transactionData);

        if ($status === 'failed') {
            $this->refund($transaction, $charged);
            $transaction->forceFill([
                'status' => 'failed',
                'reference' => $transactionData['transactionId'],
            ])->save();

            return ApiResponse::error(
                'The electricity purchase failed. Your wallet has been refunded.',
                422,
                [],
                'purchase_failed',
                ['transaction' => (new TransactionResource($transaction->fresh()))->resolve()]
            );
        }

        $transaction->forceFill([
            'status' => $status,
            'reference' => $transactionData['transactionId'],
            'customer' => $response['customerNumber'] ?? $transactionData['unique_element'] ?? $meter,
        ])->save();

        return ApiResponse::success([
            'transaction' => new TransactionResource($transaction->fresh()),
            'wallet' => $this->walletPayload($user),
            'provider_status' => $transactionData['status'] ?? null,
        ], $status === 'pending'
            ? 'Electricity purchase is processing'
            : 'Electricity purchase successful', $status === 'pending' ? 202 : 200);
    }

    private function kycGuard(User $user): ?JsonResponse
    {
        if (! $user->requiresKyc()) {
            return null;
        }

        return ApiResponse::error(
            'Complete your identity verification before making purchases.',
            403,
            [],
            'kyc_required',
            [
                'kyc_required' => true,
                'kyc_status' => $user->kyc_status,
            ]
        );
    }

    /**
     * Debit the wallet and create a pending transaction before calling a
     * provider. The reservation is refunded if the provider fails.
     */
    private function reserve(User $user, int $charged, array $attributes): array|JsonResponse
    {
        return DB::transaction(function () use ($user, $charged, $attributes) {
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();

            if (! $wallet) {
                return ApiResponse::error('No wallet is attached to this account.', 404, [], 'wallet_not_found');
            }

            if ((int) $wallet->current_balance < $charged) {
                return ApiResponse::error(
                    'Your wallet balance is not enough for this purchase.',
                    402,
                    [],
                    'insufficient_funds',
                    ['balance' => (int) $wallet->current_balance, 'required' => $charged]
                );
            }

            $wallet->decrement('current_balance', $charged);

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'order_id' => $attributes['order_id'],
                'email' => $attributes['email'],
                'status' => 'processing',
                'amount' => $attributes['amount'],
                'channel' => 'api',
                'type' => $attributes['type'],
                'reference' => null,
                'customer' => $attributes['customer'],
                'paid_at' => now(),
            ]);

            return ['transaction' => $transaction, 'wallet' => $wallet];
        });
    }

    private function failAndRefund(Transaction $transaction, int $charged, string $message, int $status = 422): JsonResponse
    {
        $this->refund($transaction, $charged);
        $transaction->forceFill(['status' => 'failed'])->save();

        return ApiResponse::error(
            $message,
            $status,
            [],
            'purchase_failed',
            ['transaction' => (new TransactionResource($transaction->fresh()))->resolve()]
        );
    }

    private function refund(Transaction $transaction, int $charged): void
    {
        DB::transaction(function () use ($transaction, $charged) {
            $wallet = Wallet::where('user_id', $transaction->user_id)->lockForUpdate()->first();

            if ($wallet) {
                $wallet->increment('current_balance', $charged);
            }

            $transaction->recordEvent(
                'refunded',
                'Wallet refunded',
                'The purchase did not complete, so the reserved amount was returned to the wallet.'
            );
        });
    }

    private function walletPayload(User $user): ?array
    {
        $wallet = $user->wallet()->first();

        return $wallet ? [
            'balance' => (int) $wallet->current_balance,
            'currency' => 'NGN',
        ] : null;
    }

    private function electricityStatus(array $response, array $transactionData): string
    {
        $code = (string) ($response['code'] ?? '');
        $status = strtolower(trim((string) ($transactionData['status'] ?? '')));

        if ($code === '000' && $status === 'delivered') {
            return 'delivered';
        }

        if ($code === '099' && $status === 'pending') {
            return 'pending';
        }

        return 'failed';
    }
}
