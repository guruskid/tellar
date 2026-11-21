<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\TransactionResource;
use App\Http\Resources\Api\V1\WalletResource;
use App\Models\Transaction;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WalletController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $wallet = $user->wallet;

        if (! $wallet) {
            return ApiResponse::error('No wallet is attached to this account.', 404, [], 'wallet_not_found');
        }

        return ApiResponse::success(new WalletResource($wallet), 'Wallet retrieved successfully');
    }

    public function statement(Request $request): JsonResponse
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $user = $request->user();

        $query = $this->ownedTransactions($user)
            ->when($data['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($data['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->latest();

        $paginator = $query->paginate((int) ($data['per_page'] ?? 20));

        $wallet = $user->wallet;

        return ApiResponse::paginated($paginator, TransactionResource::class, 'Wallet statement retrieved successfully', [
            'wallet' => $wallet ? (new WalletResource($wallet))->resolve() : null,
        ]);
    }

    public function topUp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:100', 'max:10000000'],
        ]);

        $user = $request->user();
        $amount = (float) $data['amount'];
        $orderId = 'WALLET-'.Str::upper(Str::random(10));

        $paymentUrl = redirectToPayment($amount, $user->email, [
            'order_id' => $orderId,
            'subject' => 'Wallet Top Up',
            'channel' => 'wallet',
            'email' => $user->email,
            'user_id' => $user->id,
            'wallet_amount' => $amount,
        ]);

        if (! is_string($paymentUrl) || $paymentUrl === '') {
            return ApiResponse::error('We could not start the payment. Please try again.', 502, [], 'payment_initialization_failed');
        }

        return ApiResponse::success([
            'payment_url' => $paymentUrl,
            'order_id' => $orderId,
            'amount' => $amount,
            'currency' => 'NGN',
        ], 'Proceed to the payment page to fund your wallet.');
    }

    private function ownedTransactions($user)
    {
        return Transaction::query()->where(function ($query) use ($user) {
            $query->where('user_id', $user->id);

            if (! empty($user->email)) {
                $query->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
            }
        });
    }
}
