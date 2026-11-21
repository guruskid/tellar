<?php

namespace App\Http\Controllers;

use App\Models\DataPin;
use App\Models\OperationalEvent;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminOperationsController extends Controller
{
    public function index()
    {
        $vendorReliability = Transaction::where('created_at', '>=', now()->subDays(30))
            ->orderByDesc('created_at')->limit(5000)->get(['type', 'status'])
            ->groupBy('type')->map(function ($transactions, $type) {
                $successful = $transactions->filter(fn ($transaction) => in_array(strtolower((string) $transaction->status), ['success', 'approved', 'delivered', 'completed'], true))->count();
                return [
                    'service' => $type,
                    'total' => $transactions->count(),
                    'successful' => $successful,
                    'failed' => $transactions->filter(fn ($transaction) => in_array(strtolower((string) $transaction->status), ['failed', 'failure', 'cancelled', 'canceled'], true))->count(),
                    'success_rate' => $transactions->isEmpty() ? 0 : round(($successful / $transactions->count()) * 100, 1),
                ];
            })->sortBy('success_rate')->values();

        return view('account.admin-operations', [
            'events' => OperationalEvent::latest('occurred_at')->paginate(25, ['*'], 'events'),
            'pins' => DataPin::with('user')->whereIn('status', ['processing', 'failed'])->latest()->paginate(25, ['*'], 'pins'),
            'receipts' => DB::table('payment_receipts')->latest()->limit(20)->get(),
            'vendorReliability' => $vendorReliability,
        ]);
    }

    public function reconciliation()
    {
        $receiptSummary = DB::table('payment_receipts')
            ->selectRaw('provider, status, COUNT(*) as total, SUM(amount) as amount')
            ->groupBy('provider', 'status')
            ->orderBy('provider')
            ->orderBy('status')
            ->get();

        $recentReceipts = DB::table('payment_receipts')
            ->latest()
            ->limit(25)
            ->get();

        $unmatchedTransactions = Transaction::query()
            ->where('type', 'like', '%Wallet Top Up%')
            ->whereNotIn('reference', DB::table('payment_receipts')->select('external_reference'))
            ->latest()
            ->limit(25)
            ->get();

        return view('account.admin-reconciliation', compact('receiptSummary', 'recentReceipts', 'unmatchedTransactions'));
    }

    public function resolveEvent($id)
    {
        $event = OperationalEvent::findOrFail($id);
        $event->update(['resolved_by' => Auth::id(), 'resolved_at' => now()]);

        return back()->with('status', 'Alert marked as resolved.');
    }

    public function recoverPin(Request $request, $id)
    {
        $data = $request->validate(['action' => 'required|in:refund,confirm_redeemed']);
        $result = DB::transaction(function () use ($id, $data) {
            $pin = DataPin::whereKey($id)->lockForUpdate()->firstOrFail();
            if (!in_array($pin->status, ['processing', 'failed'], true)) return 'already_handled';

            if ($data['action'] === 'refund') {
                $wallet = Wallet::where('user_id', $pin->user_id)->lockForUpdate()->firstOrFail();
                $wallet->increment('current_balance', (int) $pin->price);
                $pin->update(['status' => 'refunded']);
                Transaction::create([
                    'user_id' => $pin->user_id, 'order_id' => 'PINR-' . $pin->id . '-' . now()->format('ymdHis'),
                    'email' => $pin->user?->email ?? '', 'status' => 'success', 'amount' => $pin->price,
                    'channel' => 'wallet', 'type' => 'DataPin recovery refund', 'reference' => $pin->purchase_order_id,
                    'customer' => 'DataPin recovery', 'paid_at' => now(),
                ]);
            } else {
                $pin->update(['status' => 'redeemed', 'redeemed_at' => $pin->redeemed_at ?? now()]);
            }
            return $pin->fresh();
        });

        if ($result === 'already_handled') return back()->withErrors(['action' => 'This DataPin has already been handled.']);
        app(\App\Services\OperationalEventRecorder::class)->record('datapin.admin_recovery', 'An administrator recovered a DataPin.', [
            'pin_id' => $id, 'action' => $data['action'], 'admin_id' => Auth::id(),
        ], 'info', $result->user_id);

        return back()->with('status', $data['action'] === 'refund' ? 'DataPin refunded to the customer wallet.' : 'DataPin marked as redeemed.');
    }
}
