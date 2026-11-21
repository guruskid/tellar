<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\TransactionResource;
use App\Models\Transaction;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'status' => ['nullable', 'string', 'max:40'],
            'type' => ['nullable', 'string', 'max:120'],
            'search' => ['nullable', 'string', 'max:120'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $user = $request->user();

        $query = Transaction::query()
            ->where(function ($matches) use ($user) {
                $matches->where('user_id', $user->id);

                if (! empty($user->email)) {
                    $matches->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                }
            })
            ->when($data['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($data['type'] ?? null, fn ($query, $type) => $query->where('type', 'like', '%'.$type.'%'))
            ->when($data['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($data['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->when($data['search'] ?? null, function ($query, $search) {
                $query->where(function ($matches) use ($search) {
                    $matches->where('order_id', 'like', '%'.$search.'%')
                        ->orWhere('reference', 'like', '%'.$search.'%')
                        ->orWhere('customer', 'like', '%'.$search.'%')
                        ->orWhere('type', 'like', '%'.$search.'%');
                });
            })
            ->latest();

        $paginator = $query->paginate((int) ($data['per_page'] ?? 20));

        return ApiResponse::paginated($paginator, TransactionResource::class, 'Transactions retrieved successfully');
    }

    public function show(Request $request, string $identifier): JsonResponse
    {
        $user = $request->user();

        $transaction = Transaction::query()
            ->with('events')
            ->where(function ($matches) use ($user) {
                $matches->where('user_id', $user->id);

                if (! empty($user->email)) {
                    $matches->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                }
            })
            ->where(function ($query) use ($identifier) {
                if (ctype_digit($identifier)) {
                    $query->where('id', (int) $identifier);
                }
                $query->orWhere('order_id', $identifier)->orWhere('reference', $identifier);
            })
            ->first();

        if (! $transaction) {
            return ApiResponse::error('Transaction not found.', 404, [], 'transaction_not_found');
        }

        return ApiResponse::success(new TransactionResource($transaction), 'Transaction retrieved successfully');
    }
}
