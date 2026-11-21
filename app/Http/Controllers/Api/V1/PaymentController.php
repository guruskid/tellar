<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\transactController;
use App\Models\Transaction;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Verify a Paystack payment and make sure the order is fulfilled.
     *
     * The app calls this after the customer returns from checkout. Paystack
     * only redirects the browser to the callback; if the user closes the
     * checkout early the callback may not run, so we verify the reference and
     * run the existing fulfilment flow ourselves (idempotently).
     */
    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:190'],
        ]);

        $reference = trim($validated['reference']);
        $verification = verifyPaystackPayment($reference);

        if (! ($verification['status'] ?? false)) {
            return ApiResponse::error(
                $verification['message'] ?? 'Payment was not successful.',
                422,
                [],
                'payment_not_successful',
                [
                    'status' => $verification['data']['status'] ?? 'failed',
                    'reference' => $reference,
                ]
            );
        }

        $existing = Transaction::where('reference', $reference)->latest('id')->first();

        if (! $existing) {
            try {
                $callback = Request::create('/payment/check', 'GET', [
                    'trxref' => $reference,
                    'reference' => $reference,
                ]);

                app(transactController::class)->handleGatewayCallback($callback);
            } catch (\Throwable $exception) {
                Log::error('Payment verification fulfilment failed', [
                    'reference' => $reference,
                    'exception' => $exception::class,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        $transaction = Transaction::where('reference', $reference)->latest('id')->first();

        if (! $transaction) {
            return ApiResponse::success([
                'status' => 'pending',
                'reference' => $reference,
                'message' => 'Payment received. Your order is being processed.',
            ], 'Payment received and is being processed');
        }

        $status = strtolower((string) $transaction->status);
        $normalized = match (true) {
            in_array($status, ['success', 'successful', 'approved', 'delivered'], true) => 'success',
            in_array($status, ['failed', 'failure', 'cancelled', 'refunded'], true) => 'failed',
            default => 'pending',
        };

        return ApiResponse::success([
            'status' => $normalized,
            'gateway_status' => $transaction->status,
            'reference' => $reference,
            'transaction' => [
                'id' => $transaction->id,
                'order_id' => $transaction->order_id,
                'type' => $transaction->type,
                'amount' => (float) $transaction->amount,
                'status' => $transaction->status,
            ],
        ], $normalized === 'success'
            ? 'Payment confirmed'
            : 'Payment is being processed');
    }
}
