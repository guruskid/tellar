<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WalletResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'currency' => 'NGN',
            'balance' => (int) ($this->current_balance ?? 0),
            'previous_balance' => (int) ($this->previous_balance ?? 0),
            'total_balance' => (int) ($this->total_balance ?? $this->current_balance ?? 0),
            'first_deposit' => (int) ($this->first_deposit ?? 0),
            'last_deposit' => (int) ($this->last_deposit ?? 0),
            'last_withdrawal' => (int) ($this->last_withdrawal ?? 0),
            'total_deposits' => (int) ($this->total_deposits ?? 0),
            'total_withdrawals' => (int) ($this->total_withdrawals ?? 0),
            'total_earnings' => (int) ($this->total_earnings ?? 0),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
