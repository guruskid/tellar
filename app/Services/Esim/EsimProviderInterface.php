<?php

namespace App\Services\Esim;

use App\Models\EsimPlan;
use App\Models\User;

interface EsimProviderInterface
{
    /**
     * Provision a new eSIM for the given plan and user.
     *
     * @return array{iccid: string, msisdn: string, activation_code: string, qr_code_url: string, metadata: array}
     */
    public function provision(EsimPlan $plan, User $user): array;
}
