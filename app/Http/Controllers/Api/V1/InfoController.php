<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class InfoController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return ApiResponse::success([
            'api_version' => 'v1',
            'application' => config('app.name', 'Tellar'),
            'status' => 'online',
            'server_time' => now()->toIso8601String(),
            'authentication' => [
                'type' => 'Bearer',
                'header' => 'Authorization: Bearer <token>',
                'token_endpoint' => url('/api/v1/auth/login'),
            ],
            'legacy_api' => url('/api'),
        ], 'Tellar API is online');
    }
}
