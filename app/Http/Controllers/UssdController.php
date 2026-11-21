<?php

namespace App\Http\Controllers;

use App\Models\Airtimeprice;
use App\Models\Dataprice;
use App\Models\Electricity as ElectricityModel;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class UssdController extends Controller
{
    public function handle(Request $request)
    {
        $sessionId = (string) $request->input('sessionId', $request->input('session_id', 'test-session'));
        $phone = (string) $request->input('phoneNumber', $request->input('phone', ''));
        $text = trim((string) $request->input('text', ''));

        $parts = $text === '' ? [] : explode('*', $text);
        $input = $parts === [] ? '' : (string) end($parts);

        $state = Cache::get('ussd:' . $sessionId, [
            'step' => 'menu',
            'data' => [],
        ]);

        $result = $this->process($state, $input, $phone, $sessionId);
        Cache::put('ussd:' . $sessionId, $state, now()->addMinutes(3));

        return response($result, 200)->header('Content-Type', 'text/plain');
    }

    private function process(array &$state, string $input, string $phone, string $sessionId): string
    {
        $step = $state['step'] ?? 'menu';

        if ($step === 'menu') {
            if ($input === '') {
                return "CON Welcome to Tellar\n1. Buy Airtime\n2. Buy Data\n3. Pay Electricity\n4. Wallet Balance\n5. Recent Transactions\n0. Exit";
            }

            return match ($input) {
                '1' => $this->move($state, 'airtime_phone', "CON Enter recipient phone number (11 digits):"),
                '2' => $this->move($state, 'data_phone', "CON Enter recipient phone number (11 digits):"),
                '3' => $this->move($state, 'electricity_meter', "CON Enter meter number:"),
                '4' => $this->walletBalance($phone),
                '5' => $this->recentTransactions($phone),
                '0' => "END Thank you for using Tellar.",
                default => "END Invalid option.",
            };
        }

        if ($step === 'airtime_phone') {
            if (! preg_match('/^0\d{10}$/', $input)) {
                return "END Invalid phone number.";
            }
            $state['data']['recipient'] = $input;
            $state['step'] = 'airtime_amount';

            return "CON Enter amount in Naira:";
        }

        if ($step === 'airtime_amount') {
            if (! is_numeric($input) || (float) $input < 50) {
                return "END Invalid amount. Minimum is 50.";
            }
            $state['data']['amount'] = (float) $input;
            $state['step'] = 'airtime_network';

            return "CON Select network:\n1. MTN\n2. GLO\n3. Airtel\n4. 9mobile";
        }

        if ($step === 'airtime_network') {
            $networks = ['1' => 'MTN', '2' => 'GLO', '3' => 'Airtel', '4' => '9mobile'];
            if (! isset($networks[$input])) {
                return "END Invalid network.";
            }
            $state['data']['network'] = $networks[$input];
            $state['step'] = 'airtime_confirm';

            $data = $state['data'];

            return "CON Confirm purchase:\nPhone: {$data['recipient']}\nAmount: NGN " . number_format($data['amount'], 2) . "\nNetwork: {$data['network']}\n1. Yes\n2. No";
        }

        if ($step === 'airtime_confirm') {
            if ($input === '2') {
                $state['step'] = 'menu';
                $state['data'] = [];

                return "END Purchase cancelled.";
            }

            if ($input !== '1') {
                return "END Invalid option.";
            }

            $result = $this->buyAirtime($phone, $state['data']);
            $state['step'] = 'menu';
            $state['data'] = [];

            return $result;
        }

        if ($step === 'data_phone') {
            if (! preg_match('/^0\d{10}$/', $input)) {
                return "END Invalid phone number.";
            }
            $state['data']['recipient'] = $input;
            $state['step'] = 'data_network';

            return "CON Select network:\n1. MTN\n2. GLO\n3. Airtel\n4. 9mobile";
        }

        if ($step === 'data_network') {
            $networks = ['1' => 'MTN', '2' => 'GLO', '3' => 'Airtel', '4' => '9mobile'];
            if (! isset($networks[$input])) {
                return "END Invalid network.";
            }
            $state['data']['network'] = $networks[$input];
            $plans = Dataprice::where('network', 'like', '%' . $networks[$input] . '%')->orderBy('price')->limit(5)->get();
            if ($plans->isEmpty()) {
                $state['step'] = 'menu';
                $state['data'] = [];

                return "END No data plans available for this network.";
            }
            $state['data']['plans'] = $plans->map(fn ($plan) => [
                'service_id' => $plan->service_id,
                'product_code' => $plan->productCode,
                'label' => $plan->datasize . ' - NGN ' . number_format((float) $plan->price, 2),
                'price' => (float) $plan->price,
            ])->all();
            $state['step'] = 'data_plan';

            $lines = collect($state['data']['plans'])->map(fn ($plan, $index) => ($index + 1) . '. ' . $plan['label'])->implode("\n");

            return "CON Select a data plan:\n" . $lines;
        }

        if ($step === 'data_plan') {
            $plans = $state['data']['plans'] ?? [];
            $index = ((int) $input) - 1;
            if (! isset($plans[$index])) {
                return "END Invalid plan.";
            }
            $state['data']['plan'] = $plans[$index];
            $state['step'] = 'data_confirm';

            $data = $state['data'];
            $plan = $data['plan'];

            return "CON Confirm purchase:\nPhone: {$data['recipient']}\nPlan: {$plan['label']}\n1. Yes\n2. No";
        }

        if ($step === 'data_confirm') {
            if ($input === '2') {
                $state['step'] = 'menu';
                $state['data'] = [];

                return "END Purchase cancelled.";
            }

            if ($input !== '1') {
                return "END Invalid option.";
            }

            $result = $this->buyData($phone, $state['data']);
            $state['step'] = 'menu';
            $state['data'] = [];

            return $result;
        }

        if ($step === 'electricity_meter') {
            if (trim($input) === '') {
                return "END Invalid meter number.";
            }
            $state['data']['meter'] = $input;
            $state['step'] = 'electricity_amount';

            return "CON Enter amount in Naira:";
        }

        if ($step === 'electricity_amount') {
            if (! is_numeric($input) || (float) $input < 100) {
                return "END Invalid amount. Minimum is 100.";
            }
            $state['data']['amount'] = (float) $input;
            $providers = ElectricityModel::orderBy('provider')->limit(5)->get();
            if ($providers->isEmpty()) {
                $state['step'] = 'menu';
                $state['data'] = [];

                return "END Electricity providers are unavailable.";
            }
            $state['data']['providers'] = $providers->map(fn ($provider) => [
                'service_id' => $provider->service_id,
                'provider' => $provider->provider,
            ])->all();
            $state['step'] = 'electricity_provider';

            $lines = collect($state['data']['providers'])->map(fn ($provider, $index) => ($index + 1) . '. ' . $provider['provider'])->implode("\n");

            return "CON Select provider:\n" . $lines;
        }

        if ($step === 'electricity_provider') {
            $providers = $state['data']['providers'] ?? [];
            $index = ((int) $input) - 1;
            if (! isset($providers[$index])) {
                return "END Invalid provider.";
            }
            $state['data']['provider'] = $providers[$index];
            $state['step'] = 'electricity_confirm';

            $data = $state['data'];
            $provider = $data['provider'];

            return "CON Confirm payment:\nMeter: {$data['meter']}\nAmount: NGN " . number_format($data['amount'], 2) . "\nProvider: {$provider['provider']}\n1. Yes\n2. No";
        }

        if ($step === 'electricity_confirm') {
            if ($input === '2') {
                $state['step'] = 'menu';
                $state['data'] = [];

                return "END Payment cancelled.";
            }

            if ($input !== '1') {
                return "END Invalid option.";
            }

            $result = $this->payElectricity($phone, $state['data']);
            $state['step'] = 'menu';
            $state['data'] = [];

            return $result;
        }

        $state['step'] = 'menu';
        $state['data'] = [];

        return "END Session expired. Dial again.";
    }

    private function move(array &$state, string $step, string $message): string
    {
        $state['step'] = $step;
        $state['data'] = [];

        return $message;
    }

    private function walletBalance(string $phone): string
    {
        $user = $this->findUser($phone);
        if (! $user || ! $user->wallet) {
            return "END Account not found. Register at tellar.ng first.";
        }

        return "END Wallet balance: NGN " . number_format((float) $user->wallet->current_balance, 2);
    }

    private function recentTransactions(string $phone): string
    {
        $user = $this->findUser($phone);
        if (! $user) {
            return "END Account not found. Register at tellar.ng first.";
        }

        $transactions = $user->transactions()->latest()->limit(3)->get();
        if ($transactions->isEmpty()) {
            return "END No recent transactions.";
        }

        $lines = $transactions->map(fn ($transaction) => $transaction->order_id . ' - ' . $transaction->type . ' - ' . $transaction->status)->implode("\n");

        return "END Recent transactions:\n" . $lines;
    }

    private function buyAirtime(string $phone, array $data): string
    {
        $user = $this->findUser($phone);
        if (! $user || ! $user->wallet) {
            return "END Account not found. Register at tellar.ng first.";
        }

        $wallet = $user->wallet;
        $amount = (float) $data['amount'];
        if ((float) $wallet->current_balance < $amount) {
            return "END Insufficient wallet balance.";
        }

        $airtime = Airtimeprice::where('network', 'like', '%' . $data['network'] . '%')->first();
        if (! $airtime) {
            return "END Selected network is unavailable.";
        }

        $response = dataArtime('phoneNumber', $data['recipient'], $amount, $airtime->service_id, $airtime->service_type);
        if (! is_array($response) || ! isset($response['details']['status'])) {
            return "END Provider is unavailable. Please try again later.";
        }

        $status = (string) $response['details']['status'];
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'order_id' => Str::random(10),
            'email' => $user->email,
            'status' => $status,
            'amount' => $amount,
            'channel' => 'ussd',
            'type' => $airtime->network . ' Airtime Top Up',
            'reference' => $response['details']['trans_id'] ?? Str::random(10),
            'customer' => $data['recipient'],
            'paid_at' => now(),
        ]);

        if (in_array(strtolower($status), ['approved', 'processing'], true)) {
            $wallet->decrement('current_balance', $amount);

            return "END Airtime purchase successful. Ref: " . $transaction->order_id;
        }

        $transaction->update(['status' => 'Failed']);

        return "END Airtime purchase failed. Please try again.";
    }

    private function buyData(string $phone, array $data): string
    {
        $user = $this->findUser($phone);
        if (! $user || ! $user->wallet) {
            return "END Account not found. Register at tellar.ng first.";
        }

        $wallet = $user->wallet;
        $plan = $data['plan'];
        $amount = (float) $plan['price'];
        if ((float) $wallet->current_balance < $amount) {
            return "END Insufficient wallet balance.";
        }

        $response = getdata($plan['service_id'], $plan['product_code'], $data['recipient']);
        if (! is_array($response) || ! isset($response['statuscode'])) {
            return "END Provider is unavailable. Please try again later.";
        }

        $status = ((string) $response['statuscode'] === '100') ? 'Approved' : 'Failed';
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'order_id' => Str::random(10),
            'email' => $user->email,
            'status' => $status,
            'amount' => $amount,
            'channel' => 'ussd',
            'type' => $plan['label'] . ' Data Top Up',
            'reference' => $response['orderid'] ?? Str::random(10),
            'tracking' => $response['orderid'] ?? null,
            'customer' => $data['recipient'],
            'paid_at' => now(),
        ]);

        if ($status === 'Approved') {
            $wallet->decrement('current_balance', $amount);

            return "END Data purchase successful. Ref: " . $transaction->order_id;
        }

        return "END Data purchase failed. Please try again.";
    }

    private function payElectricity(string $phone, array $data): string
    {
        $user = $this->findUser($phone);
        if (! $user || ! $user->wallet) {
            return "END Account not found. Register at tellar.ng first.";
        }

        $wallet = $user->wallet;
        $amount = (float) $data['amount'];
        if ((float) $wallet->current_balance < $amount) {
            return "END Insufficient wallet balance.";
        }

        $provider = $data['provider'];
        $response = payelect($provider['service_id'], $data['meter'], $amount, $user->number ?: $phone);
        if (! is_array($response) || isset($response['error'])) {
            return "END Provider is unavailable. Please try again later.";
        }

        $transactionData = $response['content']['transactions'] ?? [];
        $status = $transactionData['status'] ?? 'Processing';
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'order_id' => Str::random(10),
            'email' => $user->email,
            'status' => $status,
            'amount' => $amount,
            'channel' => 'ussd',
            'type' => $provider['provider'] . ' Electricity Top Up',
            'reference' => $transactionData['transactionId'] ?? Str::random(10),
            'customer' => $data['meter'],
            'paid_at' => now(),
        ]);

        if (in_array(strtolower($status), ['delivered', 'successful', 'approved'], true)) {
            $wallet->decrement('current_balance', $amount);

            return "END Electricity payment successful. Token: " . ($response['token'] ?? 'N/A') . ". Ref: " . $transaction->order_id;
        }

        return "END Electricity payment is processing. Ref: " . $transaction->order_id;
    }

    private function findUser(string $phone): ?User
    {
        $normalized = preg_replace('/^\+?234/', '0', $phone);

        return User::where('number', $normalized)
            ->orWhere('whatsappNumber', $normalized)
            ->first();
    }
}
