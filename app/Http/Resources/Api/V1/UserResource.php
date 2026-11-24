<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->fName,
            'last_name' => $this->lName,
            'name' => trim(($this->fName ?? '').' '.($this->lName ?? '')),
            'email' => $this->email,
            'phone' => $this->number,
            'whatsapp_number' => $this->whatsappNumber,
            'telegram_username' => $this->telegram_username,
            'role' => (int) $this->role,
            'status' => $this->status,
            'email_verified' => $this->email_verified_at !== null,
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            'two_factor_enabled' => (bool) $this->two_factor_enabled,
            'is_agent' => $this->isAgent(),
            'is_reseller' => (bool) $this->is_reseller,
            'kyc_status' => $this->kyc_status,
            'kyc_verified_at' => $this->kyc_verified_at?->toIso8601String(),
            'kyc_expires_at' => $this->kyc_expires_at?->toIso8601String(),
            'referral_code' => $this->referral,
            'referred_by' => $this->referred_by,
            'referral_count' => (int) ($this->referral_count ?? 0),
            'loyalty_points' => (int) ($this->loyalty_points ?? 0),
            'team_id' => $this->team_id,
            'date_of_birth' => $this->date_of_birth?->toDateString(),
            'transaction_pin_set' => (bool) $this->transaction_pin_set,
            'notification_preferences' => [
                'email' => (bool) $this->notify_email,
                'whatsapp' => (bool) $this->notify_whatsapp,
                'telegram' => (bool) $this->notify_telegram,
                'low_balance' => (bool) $this->notify_low_balance,
            ],
            'wallet' => $this->whenLoaded('wallet', fn () => $this->wallet ? new WalletResource($this->wallet) : null),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
