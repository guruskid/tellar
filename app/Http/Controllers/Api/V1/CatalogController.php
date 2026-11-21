<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\EsimPlanResource;
use App\Models\Airtimeprice;
use App\Models\Dataprice;
use App\Models\Electricity;
use App\Models\EsimPlan;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function networks(): JsonResponse
    {
        $networks = Airtimeprice::query()
            ->select('id', 'network', 'service_id', 'service_type')
            ->orderBy('network')
            ->get();

        return ApiResponse::success($networks, 'Airtime networks retrieved successfully');
    }

    public function dataPlans(Request $request): JsonResponse
    {
        $data = $request->validate([
            'network' => ['nullable', 'string', 'max:64'],
            'search' => ['nullable', 'string', 'max:80'],
        ]);

        $query = Dataprice::query()
            ->when($data['network'] ?? null, function ($query, $network) {
                $query->where(function ($matches) use ($network) {
                    $matches->where('network', $network)->orWhere('service_id', $network);
                });
            })
            ->when($data['search'] ?? null, function ($query, $search) {
                $query->where(function ($matches) use ($search) {
                    $matches->where('datasize', 'like', '%'.$search.'%')
                        ->orWhere('productCode', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('network')
            ->orderBy('price');

        $plans = $query->get()->map(fn (Dataprice $plan) => [
            'id' => $plan->id,
            'network' => $plan->network,
            'service_id' => $plan->service_id,
            'data_size' => $plan->datasize,
            'product_code' => $plan->productCode,
            'price' => (float) $plan->price,
            'original_price' => (float) ($plan->originalPrice ?? $plan->price),
            'agent_price' => (float) ($plan->agentPrice ?? $plan->price),
            'validity' => $plan->validity,
            'currency' => 'NGN',
        ])->values();

        $grouped = $plans->groupBy('network')->map->values();

        return ApiResponse::success([
            'plans' => $plans,
            'by_network' => $grouped,
        ], 'Data plans retrieved successfully');
    }

    public function electricityProviders(): JsonResponse
    {
        $providers = Electricity::query()
            ->select('id', 'provider', 'service_id', 'region')
            ->orderBy('provider')
            ->get();

        return ApiResponse::success($providers, 'Electricity providers retrieved successfully');
    }

    public function validateMeter(Request $request): JsonResponse
    {
        $data = $request->validate([
            'meter_number' => ['required', 'string', 'max:64'],
            'provider' => ['required', 'string', 'max:100'],
        ]);

        $electricity = Electricity::where('service_id', $data['provider'])
            ->orWhere('provider', $data['provider'])
            ->first();

        if (! $electricity) {
            return ApiResponse::error('That electricity provider is not available.', 422, [], 'provider_not_found');
        }

        $response = getelect($data['meter_number'], $electricity->service_id);

        return ApiResponse::success([
            'valid' => is_array($response) && ! empty($response['content']),
            'provider' => $electricity->provider,
            'meter_number' => $data['meter_number'],
            'customer' => $response['content']['Customer_Name'] ?? $response['customerName'] ?? null,
            'address' => $response['content']['Address'] ?? $response['address'] ?? null,
            'raw' => $response,
        ], 'Meter validation completed');
    }

    public function esimPlans(Request $request): JsonResponse
    {
        $data = $request->validate([
            'country' => ['nullable', 'string', 'max:80'],
            'region' => ['nullable', 'string', 'max:80'],
        ]);

        $plans = EsimPlan::where('active', true)
            ->when($data['country'] ?? null, fn ($query, $country) => $query->where('country', $country))
            ->when($data['region'] ?? null, fn ($query, $region) => $query->where('region', $region))
            ->orderBy('country')
            ->orderBy('price')
            ->get();

        return ApiResponse::success(
            EsimPlanResource::collection($plans)->resolve(),
            'eSIM plans retrieved successfully'
        );
    }
}
