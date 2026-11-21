<?php

namespace App\Console\Commands;

use App\Models\PaymentReceipt;
use App\Services\OperationalEventRecorder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReconcileWallets extends Command
{
    protected $signature = 'app:reconcile-wallets';
    protected $description = 'Find payment receipts that do not match the wallet ledger';

    public function handle(): int
    {
        $events = app(OperationalEventRecorder::class);
        PaymentReceipt::where('status', 'credited')->chunkById(100, function ($receipts) use ($events) {
            foreach ($receipts as $receipt) {
                $transaction = $receipt->transaction_id ? DB::table('transactions')->where('id', $receipt->transaction_id)->first() : null;
                $valid = $transaction
                    && (int) $transaction->user_id === (int) $receipt->user_id
                    && abs((float) $transaction->amount - (float) $receipt->amount) < 0.01
                    && (string) $transaction->reference === (string) $receipt->external_reference
                    && $receipt->credited_at;
                if (!$valid) {
                    $events->record('payment.reconciliation_mismatch', 'A credited receipt does not match its wallet ledger transaction.', [
                        'receipt_id' => $receipt->id, 'provider' => $receipt->provider,
                        'reference' => $receipt->external_reference, 'transaction_id' => $receipt->transaction_id,
                        'amount' => $receipt->amount,
                    ], 'critical', $receipt->user_id);
                }
            }
        });

        DB::table('payment_receipts')->where('status', 'processing')->where('created_at', '<', now()->subMinutes(5))
            ->orderBy('id')->limit(500)->get()->each(function ($receipt) use ($events) {
                $events->record('payment.reconciliation_stale', 'A payment receipt is still processing after five minutes; verify it with the provider before any manual credit.', [
                    'receipt_id' => $receipt->id, 'provider' => $receipt->provider,
                    'reference' => $receipt->external_reference, 'amount' => $receipt->amount,
                ], 'critical', $receipt->user_id);
            });

        $this->info('Wallet receipt reconciliation completed.');
        return self::SUCCESS;
    }
}
