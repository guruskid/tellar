<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoyaltyController extends Controller
{
    private const MINIMUM_POINTS = 100;

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $history = Transaction::where('user_id', $user->id)
            ->where('channel', 'loyalty')
            ->latest()
            ->limit(25)
            ->get(['id', 'order_id', 'type', 'amount', 'status', 'created_at']);

        return ApiResponse::success([
            'points' => (int) $user->loyalty_points,
            'minimum_redeemable' => self::MINIMUM_POINTS,
            'step' => self::MINIMUM_POINTS,
            'history' => $history,
        ], 'Loyalty points retrieved successfully');
    }

    public function redeem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'points' => ['required', 'integer', 'min:'.self::MINIMUM_POINTS],
        ]);

        $points = (int) $data['points'];

        if ($points % self::MINIMUM_POINTS !== 0) {
            return ApiResponse::error(
                'Points must be redeemed in multiples of '.self::MINIMUM_POINTS.'.',
                422,
                [],
                'invalid_loyalty_points'
            );
        }

        $user = $request->user();

        if ((int) $user->loyalty_points < $points) {
            return ApiResponse::error(
                'You do not have enough loyalty points.',
                422,
                [],
                'insufficient_loyalty_points'
            );
        }

        $result = DB::transaction(function () use ($user, $points) {
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ((int) $locked->loyalty_points < $points) {
                return null;
            }

            $wallet = Wallet::firstOrCreate(
                ['user_id' => $locked->id],
                [
                    'current_balance' => 0,
                    'previous_balance' => 0,
                    'first_deposit' => 0,
                    'last_deposit' => 0,
                    'last_withdrawal' => 0,
                    'total_deposits' => 0,
                    'total_withdrawals' => 0,
                    'total_earnings' => 0,
                    'total_balance' => 0,
                ]
            );

            $locked->decrement('loyalty_points', $points);
            $wallet->increment('current_balance', $points);

            $transaction = Transaction::create([
                'user_id' => $locked->id,
                'order_id' => 'LOYALTY-'.Str::upper(Str::random(8)),
                'email' => $locked->email,
                'status' => 'successful',
                'amount' => $points,
                'channel' => 'loyalty',
                'type' => 'Loyalty Points Redemption',
                'reference' => 'LOYALTY-'.Str::upper(Str::random(8)),
                'customer' => 'Wallet credit',
                'paid_at' => now(),
            ]);

            return [
                'points' => (int) $locked->fresh()->loyalty_points,
                'balance' => (float) $wallet->fresh()->current_balance,
                'credited' => (float) $points,
                'transaction' => $transaction,
            ];
        });

        if ($result === null) {
            return ApiResponse::error(
                'You do not have enough loyalty points.',
                422,
                [],
                'insufficient_loyalty_points'
            );
        }

        return ApiResponse::success(
            $result,
            $points.' points redeemed for ₦'.number_format($points, 2).' wallet credit.'
        );
    }
}
