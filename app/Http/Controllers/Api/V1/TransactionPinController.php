<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\TransactionPinService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionPinController extends Controller
{
    public function __construct(private TransactionPinService $pins) {}

    public function status(Request $request): JsonResponse
    {
        return ApiResponse::success([
            'is_set' => $this->pins->isSet($request->user()),
        ], 'Transaction PIN status retrieved');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pin' => ['required', 'digits:4'],
            'pin_confirmation' => ['required', 'same:pin'],
            'current_pin' => ['nullable', 'digits:4'],
        ]);

        $user = $request->user();
        $hadPin = $this->pins->isSet($user);

        if ($hadPin) {
            if (empty($data['current_pin'])) {
                return ApiResponse::error(
                    'Enter your current transaction PIN to change it.',
                    422,
                    code: 'current_pin_required'
                );
            }

            $result = $this->pins->verify($user, $data['current_pin']);
            if (! $result['ok']) {
                return ApiResponse::error(
                    $result['message'],
                    $result['status'],
                    code: $result['code']
                );
            }
        }

        $this->pins->set($user, $data['pin']);

        return ApiResponse::success(
            ['is_set' => true],
            $hadPin ? 'Transaction PIN updated.' : 'Transaction PIN created.'
        );
    }

    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pin' => ['required', 'digits:4'],
        ]);

        $result = $this->pins->verify($request->user(), $data['pin']);

        if (! $result['ok']) {
            return ApiResponse::error(
                $result['message'],
                $result['status'],
                code: $result['code']
            );
        }

        return ApiResponse::success(null, $result['message']);
    }
}
