<?php

namespace App\Console\Commands;

use App\Models\SupportCase;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\OperationalEventRecorder;
use Illuminate\Console\Command;

class EscalateSupportCases extends Command
{
    protected $signature = 'app:escalate-support-cases';

    protected $description = 'Escalate unresolved support cases that have passed their first-response deadline';

    public function handle(): int
    {
        $cases = SupportCase::whereNull('first_responded_at')
            ->where('status', '!=', 'resolved')
            ->whereNotNull('due_at')
            ->where('due_at', '<', now())
            ->get();

        if ($cases->isEmpty()) {
            return self::SUCCESS;
        }

        $admins = User::where('role', 2)->get();

        foreach ($cases as $case) {
            app(OperationalEventRecorder::class)->recordOnce('support.overdue', 'A support case has exceeded its first-response deadline.', [
                'case_id' => $case->id,
            ], 'warning', $case->user_id);

            foreach ($admins as $admin) {
                app(NotificationService::class)->send(
                    $admin,
                    'support',
                    'Overdue support case #' . $case->id,
                    'This case has not received a first response. Customer: ' . ($case->user?->email ?: 'unknown') . '.',
                    route('admin.support-cases')
                );
            }
        }

        return self::SUCCESS;
    }
}
