<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ApiTokenResource;
use App\Http\Resources\Api\V1\WebhookResource;
use App\Models\ApiUsageLog;
use App\Models\Webhook;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApiAccessController extends Controller
{
    public function tokens(Request $request): JsonResponse
    {
        $tokens = $request->user()->tokens()->latest()->get();

        return ApiResponse::success(
            ApiTokenResource::collection($tokens)->resolve(),
            'API tokens retrieved successfully'
        );
    }

    public function createToken(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'abilities' => ['nullable'],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $abilities = $this->normaliseAbilities($data['abilities'] ?? null);
        $expiresAt = isset($data['expires_in_days'])
            ? now()->addDays((int) $data['expires_in_days'])
            : null;

        $token = $request->user()->createToken($data['name'], $abilities, $expiresAt);

        return ApiResponse::created([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'api_token' => new ApiTokenResource($token->accessToken),
            'notice' => 'Copy this token now. It will not be shown again.',
        ], 'API token created successfully');
    }

    public function destroyToken(Request $request, int $id): JsonResponse
    {
        $token = $request->user()->tokens()->whereKey($id)->first();

        if (! $token) {
            return ApiResponse::error('API token not found.', 404, [], 'token_not_found');
        }

        $token->delete();

        return ApiResponse::message('API token revoked');
    }

    public function usage(Request $request): JsonResponse
    {
        $data = $request->validate([
            'days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $days = (int) ($data['days'] ?? 30);
        $tokenIds = $request->user()->tokens()->pluck('id');
        $since = now()->subDays($days);

        $logs = ApiUsageLog::whereIn('token_id', $tokenIds)
            ->where('created_at', '>=', $since);

        $summary = (clone $logs)
            ->selectRaw('COUNT(*) as requests, COUNT(DISTINCT endpoint) as endpoints, MAX(created_at) as last_request_at')
            ->first();

        $byEndpoint = (clone $logs)
            ->selectRaw('endpoint, method, COUNT(*) as requests, MAX(created_at) as last_request_at')
            ->groupBy('endpoint', 'method')
            ->orderByDesc('requests')
            ->get();

        $byToken = (clone $logs)
            ->selectRaw('token_id, COUNT(*) as requests, MAX(created_at) as last_request_at')
            ->groupBy('token_id')
            ->get()
            ->keyBy('token_id');

        $tokens = $request->user()->tokens()->latest()->get()->map(fn ($token) => [
            'id' => $token->id,
            'name' => $token->name,
            'requests' => (int) ($byToken[$token->id]->requests ?? 0),
            'last_request_at' => $byToken[$token->id]->last_request_at ?? null,
            'last_used_at' => $token->last_used_at?->toIso8601String(),
        ]);

        return ApiResponse::success([
            'period_days' => $days,
            'summary' => [
                'requests' => (int) ($summary->requests ?? 0),
                'endpoints' => (int) ($summary->endpoints ?? 0),
                'last_request_at' => $summary->last_request_at ?? null,
            ],
            'by_endpoint' => $byEndpoint,
            'tokens' => $tokens,
        ], 'API usage retrieved successfully');
    }

    public function webhooks(Request $request): JsonResponse
    {
        $webhooks = Webhook::where('user_id', $request->user()->id)->latest()->get();

        return ApiResponse::success(
            WebhookResource::collection($webhooks)->resolve(),
            'Webhooks retrieved successfully'
        );
    }

    public function createWebhook(Request $request): JsonResponse
    {
        $data = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
            'events' => ['nullable', 'array'],
            'events.*' => ['string', 'max:80'],
        ]);

        $webhook = Webhook::create([
            'user_id' => $request->user()->id,
            'url' => $data['url'],
            'secret' => Str::random(48),
            'events' => $data['events'] ?? ['transaction.status_changed'],
            'active' => true,
        ]);

        return ApiResponse::created([
            'webhook' => new WebhookResource($webhook),
            'secret' => $webhook->secret,
            'notice' => 'Copy this signing secret now. It will not be shown again.',
        ], 'Webhook created successfully');
    }

    public function destroyWebhook(Request $request, int $id): JsonResponse
    {
        $webhook = Webhook::where('user_id', $request->user()->id)->find($id);

        if (! $webhook) {
            return ApiResponse::error('Webhook not found.', 404, [], 'webhook_not_found');
        }

        $webhook->delete();

        return ApiResponse::message('Webhook removed');
    }

    /**
     * @return array<int, string>
     */
    private function normaliseAbilities(mixed $abilities): array
    {
        if (is_string($abilities)) {
            $abilities = explode(',', $abilities);
        }

        if (! is_array($abilities)) {
            return ['*'];
        }

        $abilities = collect($abilities)
            ->map(fn ($ability) => trim((string) $ability))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return $abilities ?: ['*'];
    }
}
