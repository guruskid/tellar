<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SupportCaseResource;
use App\Models\SupportCase;
use App\Models\Transaction;
use App\Services\NotificationService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'status' => ['nullable', 'in:open,in_progress,resolved'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $paginator = SupportCase::with('transaction')
            ->where('user_id', $request->user()->id)
            ->when($data['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate((int) ($data['per_page'] ?? 20));

        return ApiResponse::paginated($paginator, SupportCaseResource::class, 'Support cases retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'transaction_id' => ['nullable', 'integer'],
        ]);

        $user = $request->user();
        $transaction = null;

        if (! empty($data['transaction_id'])) {
            $transaction = Transaction::where('id', $data['transaction_id'])
                ->where(function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->orWhere(fn ($legacy) => $legacy->where('user_id', 0)->where('email', $user->email));
                })
                ->first();

            if (! $transaction) {
                return ApiResponse::error('Transaction not found.', 404, [], 'transaction_not_found');
            }
        }

        $priority = $transaction && (float) $transaction->amount >= 50000 ? 'high' : 'normal';

        $case = SupportCase::create([
            'user_id' => $user->id,
            'transaction_id' => $transaction?->id,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'open',
            'priority' => $priority,
            'due_at' => now()->addHours((int) config('tellar.support_first_response_hours', 24)),
        ]);

        app(NotificationService::class)->send(
            $user,
            'support',
            'Support case #'.$case->id.' opened',
            'We received your message and will respond within '.(int) config('tellar.support_first_response_hours', 24).' hours. Reference: '.Str::limit($case->subject, 60, ''),
            url('/account/support-cases')
        );

        return ApiResponse::created(
            new SupportCaseResource($case->load('transaction')),
            'Support case opened successfully'
        );
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $case = SupportCase::with('transaction')
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (! $case) {
            return ApiResponse::error('Support case not found.', 404, [], 'support_case_not_found');
        }

        return ApiResponse::success(new SupportCaseResource($case), 'Support case retrieved successfully');
    }
}
