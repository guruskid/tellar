<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VirtualAccountController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $account = Account::where('user_id', $request->user()->id)->first();

        return ApiResponse::success(
            $account ? $this->payload($account) : null,
            $account ? 'Virtual account retrieved successfully' : 'No virtual account yet'
        );
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $existing = Account::where('user_id', $user->id)->first();

        if ($existing) {
            return ApiResponse::success(
                $this->payload($existing),
                'Virtual account already exists'
            );
        }

        try {
            $customer = $this->ensureCustomer($user);
            $account = $this->createDedicatedAccount($user, $customer);
        } catch (\RuntimeException $exception) {
            return ApiResponse::error($exception->getMessage(), 422, [], 'virtual_account_failed');
        } catch (\Throwable $exception) {
            Log::error('Virtual account creation failed', [
                'user_id' => $user->id,
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return ApiResponse::error(
                'We could not create your account number. Please try again.',
                502,
                [],
                'virtual_account_failed'
            );
        }

        return ApiResponse::created(
            $this->payload($account),
            'Your dedicated account number is ready'
        );
    }

    private function ensureCustomer(User $user): string
    {
        $existing = Transaction::where('email', $user->email)
            ->whereNotNull('customer')
            ->where('customer', '!=', '')
            ->latest()
            ->value('customer');

        if (is_string($existing) && str_starts_with($existing, 'CUS_')) {
            return $existing;
        }

        $base = rtrim((string) config('services.paystack.base_url'), '/');
        $secret = (string) config('services.paystack.secret_key');

        if ($secret === '') {
            throw new \RuntimeException('Payments are not configured yet. Please try again later.');
        }

        try {
            $response = Http::withToken($secret)
                ->acceptJson()
                ->post($base.'/customer', [
                    'email' => $user->email,
                    'first_name' => $user->fName,
                    'last_name' => $user->lName,
                    'phone' => $user->number,
                ]);
        } catch (RequestException $exception) {
            throw new \RuntimeException('Could not reach the payment provider.');
        }

        $body = $response->json();
        $customer = $body['data']['customer_code'] ?? null;

        if (! $response->successful() || ! is_string($customer) || $customer === '') {
            // The customer may already exist at Paystack (for example after a
            // previous partial attempt). Reuse it instead of failing.
            try {
                $lookup = Http::withToken($secret)
                    ->acceptJson()
                    ->get($base.'/customer', ['email' => $user->email]);
                $customer = $lookup->json()['data'][0]['customer_code'] ?? null;
            } catch (\Throwable $exception) {
                $customer = null;
            }
        }

        if (! is_string($customer) || $customer === '') {
            Log::warning('Paystack customer creation failed', ['status' => $response->status()]);

            throw new \RuntimeException('Could not create a payment profile for your account.');
        }

        if (($body['data']['phone'] ?? null) === null && $user->number) {
            try {
                Http::withToken($secret)
                    ->acceptJson()
                    ->put($base.'/customer/'.$customer, ['phone' => $user->number]);
            } catch (\Throwable $exception) {
                Log::warning('Paystack customer phone update failed', [
                    'customer' => $customer,
                ]);
            }
        }

        return $customer;
    }

    private function createDedicatedAccount(User $user, string $customer): Account
    {
        $base = rtrim((string) config('services.paystack.base_url'), '/');
        $secret = (string) config('services.paystack.secret_key');
        $bank = (string) config('services.paystack.bank');

        try {
            $response = Http::withToken($secret)
                ->acceptJson()
                ->post($base.'/dedicated_account', [
                    'customer' => $customer,
                    'preferred_bank' => $bank,
                ]);
        } catch (RequestException $exception) {
            throw new \RuntimeException('Could not reach the payment provider.');
        }

        $body = $response->json();
        $data = $body['data'] ?? [];

        if (! $response->successful() || ! isset($data['account_number'])) {
            // Reuse an account that was created at Paystack but never saved
            // locally (for example after a timeout).
            try {
                $lookup = Http::withToken($secret)
                    ->acceptJson()
                    ->get($base.'/dedicated_account', ['customer' => $customer]);
                $data = $lookup->json()['data'][0] ?? $data;
            } catch (\Throwable $exception) {
                // Keep the original response.
            }
        }

        $accountNumber = $data['account_number'] ?? null;
        $bankName = $data['bank']['name'] ?? null;
        $accountName = $data['account_name'] ?? null;

        if (! $response->successful() || ! $accountNumber || ! $bankName) {
            Log::warning('Paystack dedicated account creation failed', [
                'status' => $response->status(),
            ]);

            throw new \RuntimeException('The payment provider could not create an account number right now.');
        }

        return Account::updateOrCreate(
            ['user_id' => $user->id],
            [
                'email' => $user->email,
                'bank_name' => $bankName,
                'account_number' => (string) $accountNumber,
                'account_name' => (string) ($accountName ?? $user->fName.' '.$user->lName),
                'customer' => $customer,
            ]
        );
    }

    private function payload(Account $account): array
    {
        return [
            'bank_name' => $account->bank_name,
            'account_number' => $account->account_number,
            'account_name' => $account->account_name,
        ];
    }
}
