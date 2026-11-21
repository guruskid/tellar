<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class CheckKycExpiry extends Command
{
    protected $signature = 'app:check-kyc-expiry';

    protected $description = 'Expire KYC verifications that are past their validity period';

    public function handle(NotificationService $notifications): int
    {
        User::where('kyc_status', 'verified')
            ->whereNotNull('kyc_expires_at')
            ->where('kyc_expires_at', '<=', now())
            ->get()
            ->each(function (User $user) use ($notifications) {
                $user->forceFill([
                    'kyc_status' => 'pending',
                    'kyc_verified_at' => null,
                ])->save();

                $notifications->send(
                    $user,
                    'kyc',
                    'KYC re-verification required',
                    'Your identity verification has expired. Please resubmit your KYC to keep your account unrestricted.',
                    url('/account/profile#kyc'),
                    ['in_app', 'email']
                );
            });

        return self::SUCCESS;
    }
}
