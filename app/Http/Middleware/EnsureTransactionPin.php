<?php

namespace App\Http\Middleware;

use App\Services\TransactionPinService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTransactionPin
{
    public function __construct(private TransactionPinService $pins) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user() ?? Auth::guard('sanctum')->user();

        // Guests are not required to set a transaction PIN.
        if (! $user) {
            return $next($request);
        }

        if (! $this->pins->isSet($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Create a transaction PIN to continue.',
                'code' => 'transaction_pin_not_set',
            ], 428);
        }

        $pin = (string) ($request->input('transaction_pin') ?: $request->header('X-Transaction-PIN', ''));

        if ($pin === '') {
            return response()->json([
                'success' => false,
                'message' => 'Enter your transaction PIN to continue.',
                'code' => 'transaction_pin_required',
            ], 428);
        }

        $result = $this->pins->verify($user, $pin);

        if (! $result['ok']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'code' => $result['code'],
            ], $result['status']);
        }

        return $next($request);
    }
}
