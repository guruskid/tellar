<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\EsimResource;
use App\Models\Esim;
use App\Models\EsimPlan;
use App\Models\Transaction;
use App\Services\EsimService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class EsimController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $esims = Esim::with('plan')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return ApiResponse::success(
            EsimResource::collection($esims)->resolve(),
            'eSIMs retrieved successfully'
        );
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $esim = Esim::with('plan')
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (! $esim) {
            return ApiResponse::error('eSIM not found.', 404, [], 'esim_not_found');
        }

        return ApiResponse::success(new EsimResource($esim), 'eSIM retrieved successfully');
    }

    public function purchase(Request $request, EsimPlan $plan): JsonResponse
    {
        if (! $plan->active) {
            return ApiResponse::error('This eSIM plan is no longer available.', 422, [], 'plan_unavailable');
        }

        try {
            $esim = app(EsimService::class)->purchase($request->user(), $plan, null, 'api');
        } catch (RuntimeException $exception) {
            return ApiResponse::error($exception->getMessage(), 422, [], 'purchase_failed');
        }

        return ApiResponse::created(
            new EsimResource($esim->load('plan')),
            'eSIM purchased successfully'
        );
    }

    public function suspend(Request $request, int $id): JsonResponse
    {
        $esim = $this->owned($request, $id);
        if (! $esim) {
            return ApiResponse::error('eSIM not found.', 404, [], 'esim_not_found');
        }

        if ($esim->status !== 'active') {
            return ApiResponse::error('Only an active eSIM can be suspended.', 422, [], 'invalid_esim_state');
        }

        $esim->update(['status' => 'suspended']);

        return ApiResponse::success(new EsimResource($esim->fresh()->load('plan')), 'eSIM suspended');
    }

    public function resume(Request $request, int $id): JsonResponse
    {
        $esim = $this->owned($request, $id);
        if (! $esim) {
            return ApiResponse::error('eSIM not found.', 404, [], 'esim_not_found');
        }

        if ($esim->status !== 'suspended') {
            return ApiResponse::error('Only a suspended eSIM can be resumed.', 422, [], 'invalid_esim_state');
        }

        $esim->update(['status' => 'active']);

        return ApiResponse::success(new EsimResource($esim->fresh()->load('plan')), 'eSIM resumed');
    }

    public function renew(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $esim = $this->owned($request, $id);

        if (! $esim) {
            return ApiResponse::error('eSIM not found.', 404, [], 'esim_not_found');
        }

        $plan = $esim->plan;
        if (! $plan) {
            return ApiResponse::error('This eSIM has no plan to renew.', 422, [], 'plan_unavailable');
        }

        $wallet = $user->wallet;
        if (! $wallet || (int) $wallet->current_balance < (int) round((float) $plan->price)) {
            return ApiResponse::error('Your wallet balance is not enough to renew this eSIM.', 402, [], 'insufficient_funds');
        }

        DB::transaction(function () use ($user, $esim, $plan) {
            $lockedWallet = $user->wallet()->lockForUpdate()->firstOrFail();

            if ((int) $lockedWallet->current_balance < (int) round((float) $plan->price)) {
                throw new RuntimeException('Your wallet balance is not enough to renew this eSIM.');
            }

            $lockedWallet->decrement('current_balance', (int) round((float) $plan->price));

            Transaction::create([
                'user_id' => $user->id,
                'order_id' => 'ESIMR-'.Str::upper(Str::random(8)),
                'email' => $user->email,
                'status' => 'successful',
                'amount' => $plan->price,
                'channel' => 'api',
                'type' => 'eSIM renewal - '.$plan->name,
                'customer' => $user->email,
                'paid_at' => now(),
            ]);

            $base = $esim->expires_at && $esim->expires_at->isFuture() ? $esim->expires_at : now();
            $esim->update([
                'status' => 'active',
                'expires_at' => $base->copy()->addDays((int) $plan->validity_days),
            ]);
        });

        return ApiResponse::success(
            new EsimResource($esim->fresh()->load('plan')),
            'eSIM renewed for another '.(int) $plan->validity_days.' days'
        );
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $esim = $this->owned($request, $id);

        if (! $esim) {
            return ApiResponse::error('eSIM not found.', 404, [], 'esim_not_found');
        }

        $esim->delete();

        return ApiResponse::message('eSIM deleted successfully.');
    }

    private function owned(Request $request, int $id): ?Esim
    {
        return Esim::where('user_id', $request->user()->id)->find($id);
    }
}
