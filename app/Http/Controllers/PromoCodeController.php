<?php

namespace App\Http\Controllers;

use App\Models\CashbackRule;
use App\Models\PromoCode;
use App\Models\PromoRedemption;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PromoCodeController extends Controller
{
    public function adminIndex()
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        return view('account.admin-promo-codes', [
            'promoCodes' => PromoCode::latest()->paginate(30),
            'cashbackRules' => CashbackRule::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate([
            'code' => 'required|string|max:40|unique:promo_codes,code',
            'description' => 'nullable|string|max:255',
            'kind' => 'required|in:wallet_bonus,checkout',
            'service' => 'required|in:all,airtime,data,electricity',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0.01',
            'min_amount' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0.01',
            'first_purchase_only' => 'nullable|boolean',
            'max_uses' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:now',
        ]);

        if ($data['type'] === 'percent' && (float) $data['value'] > 100) {
            return back()->withErrors(['value' => 'A percentage promo cannot be greater than 100%.'])->withInput();
        }

        $promo = PromoCode::create(array_merge($data, [
            'code' => strtoupper(trim($data['code'])),
            'kind' => $data['kind'],
            'service' => $data['service'],
            'first_purchase_only' => (bool) ($data['first_purchase_only'] ?? false),
            'per_user_limit' => $data['per_user_limit'] ?? 1,
            'created_by' => Auth::id(),
        ]));

        app(\App\Services\OperationalEventRecorder::class)->record(
            'promo.created',
            'A promo code was created.',
            ['promo_code_id' => $promo->id, 'code' => $promo->code, 'kind' => $promo->kind, 'admin_id' => Auth::id()],
            'info',
            Auth::id()
        );

        return back()->with('status', 'Promo code created.');
    }

    public function toggle($id)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $promoCode = PromoCode::findOrFail($id);
        $promoCode->update(['active' => ! $promoCode->active]);

        app(\App\Services\OperationalEventRecorder::class)->record(
            'promo.toggled',
            'A promo code was ' . ($promoCode->active ? 'activated' : 'deactivated') . '.',
            ['promo_code_id' => $promoCode->id, 'code' => $promoCode->code, 'admin_id' => Auth::id()],
            'info',
            Auth::id()
        );

        return back()->with('status', 'Promo code ' . ($promoCode->active ? 'activated' : 'deactivated') . '.');
    }

    public function storeCashbackRule(Request $request)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'min_transactions' => 'required|integer|min:1',
            'rate' => 'required|numeric|min:0.0001|max:1',
        ]);

        CashbackRule::create($data + ['created_by' => Auth::id(), 'active' => true]);

        return back()->with('status', 'Cashback rule created.');
    }

    public function toggleCashbackRule($id)
    {
        abort_unless((int) Auth::user()->role === 2, 403);

        $rule = CashbackRule::findOrFail($id);
        $rule->update(['active' => ! $rule->active]);

        return back()->with('status', 'Cashback rule ' . ($rule->active ? 'activated' : 'deactivated') . '.');
    }

    public function index()
    {
        $redemptions = PromoRedemption::with('promoCode')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('account.promo', compact('redemptions'));
    }

    public function redeem(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:40',
            'amount' => 'nullable|numeric|min:100',
        ]);

        $promoCode = PromoCode::where('code', strtoupper(trim($data['code'])))->first();
        if (! $promoCode || ! $promoCode->isValid()) {
            return back()->withErrors(['code' => 'This promo code is invalid or expired.'])->withInput();
        }

        if ($promoCode->isCheckout()) {
            return back()->withErrors(['code' => 'This code is applied at checkout, not as a wallet bonus.'])->withInput();
        }

        if (PromoRedemption::where('promo_code_id', $promoCode->id)->where('user_id', Auth::id())->exists()) {
            return back()->withErrors(['code' => 'You have already redeemed this promo code.'])->withInput();
        }

        $bonus = (float) $promoCode->value;
        if ($promoCode->type === 'percent') {
            $baseAmount = (float) ($data['amount'] ?? 0);
            if ($baseAmount < 100) {
                return back()->withErrors(['amount' => 'Enter the purchase amount for a percentage promo code.'])->withInput();
            }
            $bonus = round($baseAmount * ((float) $promoCode->value / 100), 2);
        }

        if ($bonus <= 0) {
            return back()->withErrors(['code' => 'This promo code has no value.'])->withInput();
        }

        DB::transaction(function () use ($promoCode, $bonus) {
            PromoRedemption::create([
                'promo_code_id' => $promoCode->id,
                'user_id' => Auth::id(),
                'bonus_amount' => $bonus,
            ]);

            $promoCode->increment('used_count');

            $wallet = Wallet::firstOrCreate(['user_id' => Auth::id()], ['current_balance' => 0]);
            $wallet->increment('current_balance', $bonus);

            Transaction::create([
                'user_id' => Auth::id(),
                'order_id' => 'PROMO-' . Str::upper(Str::random(8)),
                'email' => Auth::user()->email,
                'status' => 'success',
                'amount' => $bonus,
                'channel' => 'promo',
                'type' => 'Promo Bonus',
                'reference' => $promoCode->code,
                'customer' => Auth::user()->number,
                'paid_at' => now(),
            ]);
        });

        app(\App\Services\NotificationService::class)->send(
            Auth::user(),
            'promo',
            'Promo code redeemed',
            'NGN ' . number_format($bonus, 2) . ' has been added to your wallet from promo code ' . $promoCode->code . '.',
            route('account')
        );

        return back()->with('status', 'Promo code redeemed. NGN ' . number_format($bonus, 2) . ' added to your wallet.');
    }
}
