<?php

namespace App\Services\Esim;

use App\Models\EsimPlan;
use App\Models\User;
use Illuminate\Support\Str;

class SandboxEsimProvider implements EsimProviderInterface
{
    public function provision(EsimPlan $plan, User $user): array
    {
        $iccid = '89' . Str::random(18);
        $iccid = preg_replace('/[^0-9]/', '0', $iccid);
        $iccid = substr($iccid, 0, 20);

        $countryCode = $this->countryCode($plan->country);
        $msisdn = '+' . $countryCode . '7' . random_int(100000000, 999999999);

        $activationCode = 'LPA:1$' . Str::lower(Str::random(8)) . '.example$' . Str::upper(Str::random(24));
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' . urlencode($activationCode);

        return [
            'iccid' => $iccid,
            'msisdn' => $msisdn,
            'activation_code' => $activationCode,
            'qr_code_url' => $qrUrl,
            'metadata' => [
                'provider' => 'sandbox',
                'plan_code' => $plan->code,
                'issued_to' => $user->email,
            ],
        ];
    }

    private function countryCode(string $country): string
    {
        $map = [
            'United Kingdom' => '44',
            'United States' => '1',
            'Canada' => '1',
            'Nigeria' => '234',
            'Germany' => '49',
            'France' => '33',
        ];

        return $map[$country] ?? '44';
    }
}
