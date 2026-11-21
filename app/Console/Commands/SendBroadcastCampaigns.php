<?php

namespace App\Console\Commands;

use App\Models\BroadcastCampaign;
use App\Models\BroadcastRecipient;
use App\Services\BroadcastService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendBroadcastCampaigns extends Command
{
    protected $signature = 'app:send-broadcasts {--limit=0 : Maximum campaigns to process this run}';

    protected $description = 'Deliver queued broadcasts in small, rate-limited batches';

    public function handle(BroadcastService $service): int
    {
        $limit = (int) $this->option('limit');
        $maxCampaigns = $limit > 0 ? $limit : (int) config('tellar.broadcast.max_campaigns_per_run', 3);
        $timeBudget = (int) config('tellar.broadcast.time_budget_seconds', 45);
        $maxAttempts = (int) config('tellar.broadcast.max_attempts', 3);
        $backoff = (int) config('tellar.broadcast.retry_backoff_minutes', 15);

        $startedAt = microtime(true);
        $processed = 0;

        // Promote due scheduled campaigns.
        BroadcastCampaign::where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->update(['status' => 'queued']);

        BroadcastCampaign::whereIn('status', ['queued'])
            ->orderBy('id')
            ->limit($maxCampaigns)
            ->get()
            ->each(function (BroadcastCampaign $campaign) use ($service, &$processed, $startedAt, $timeBudget, $maxAttempts, $backoff) {
                if (microtime(true) - $startedAt >= $timeBudget) {
                    return false;
                }

                // Do not message during quiet hours for chat channels.
                if (in_array($campaign->channel, ['whatsapp', 'telegram'], true) && $service->inQuietHours()) {
                    return;
                }

                $campaign->update(['status' => 'sending', 'started_at' => $campaign->started_at ?: now()]);

                $dailyLimit = $campaign->daily_limit ?: ($service->channelConfig($campaign->channel)['daily_limit'] ?? null);
                $sentToday = BroadcastRecipient::where('channel', $campaign->channel)
                    ->where('status', 'sent')
                    ->where('sent_at', '>=', now()->startOfDay())
                    ->count();

                $batchSize = max(1, (int) $campaign->batch_size);
                $batch = BroadcastRecipient::where('campaign_id', $campaign->id)
                    ->where('status', 'pending')
                    ->where(function ($query) {
                        $query->whereNull('next_attempt_at')
                            ->orWhere('next_attempt_at', '<=', now());
                    })
                    ->orderBy('id')
                    ->limit($batchSize)
                    ->get();

                $stop = false;
                foreach ($batch as $recipient) {
                    if (microtime(true) - $startedAt >= $timeBudget) {
                        $stop = true;
                        break;
                    }

                    if ($dailyLimit && $sentToday >= $dailyLimit) {
                        $campaign->update(['last_error' => 'Daily limit reached for ' . $campaign->channel . '.']);
                        $stop = true;
                        break;
                    }

                    $recipient->increment('attempts');
                    $recipient->update(['status' => 'sending']);

                    try {
                        $service->sendOne($campaign, $recipient);
                        $recipient->update(['status' => 'sent', 'sent_at' => now(), 'last_error' => null]);
                        $sentToday++;
                    } catch (\Throwable $exception) {
                        $attempts = (int) $recipient->fresh()->attempts;
                        if ($attempts < $maxAttempts) {
                            $recipient->update([
                                'status' => 'pending',
                                'next_attempt_at' => now()->addMinutes($backoff * $attempts),
                                'last_error' => $exception->getMessage(),
                            ]);
                        } else {
                            $recipient->update([
                                'status' => 'failed',
                                'last_error' => $exception->getMessage(),
                            ]);
                        }

                        Log::warning('Broadcast delivery failed', [
                            'campaign_id' => $campaign->id,
                            'recipient_id' => $recipient->id,
                            'channel' => $campaign->channel,
                            'exception' => $exception::class,
                            'message' => $exception->getMessage(),
                        ]);
                    }

                    $this->refreshCounts($campaign);

                    $delayMin = max(0, (int) $campaign->delay_min_ms);
                    $delayMax = max($delayMin, (int) $campaign->delay_max_ms);
                    $delay = $delayMin === $delayMax ? $delayMin : random_int($delayMin, $delayMax);

                    if ($delay > 0) {
                        usleep($delay * 1000);
                    }
                }

                if ($stop) {
                    $this->refreshCounts($campaign);
                    $campaign->update(['status' => 'queued']);
                    return false;
                }

                $this->refreshCounts($campaign);

                $pending = BroadcastRecipient::where('campaign_id', $campaign->id)
                    ->where('status', 'pending')
                    ->exists();

                if (! $pending) {
                    $campaign->update(['status' => 'completed', 'completed_at' => now()]);
                } else {
                    $campaign->update(['status' => 'queued']);
                }

                $processed++;
            });

        $this->info("Processed {$processed} broadcast campaign(s).");

        return self::SUCCESS;
    }

    private function refreshCounts(BroadcastCampaign $campaign): void
    {
        $counts = BroadcastRecipient::where('campaign_id', $campaign->id)
            ->selectRaw("status, COUNT(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        $campaign->update([
            'sent_count' => (int) ($counts['sent'] ?? 0),
            'failed_count' => (int) ($counts['failed'] ?? 0),
            'skipped_count' => (int) ($counts['skipped'] ?? 0),
        ]);
    }
}
