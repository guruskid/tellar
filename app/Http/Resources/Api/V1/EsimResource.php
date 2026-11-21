<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EsimResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'provider' => $this->provider,
            'order_id' => $this->order_id,
            'transaction_id' => $this->transaction_id,
            'iccid' => $this->iccid,
            'msisdn' => $this->msisdn,
            'activation_code' => $this->activation_code,
            'qr_code_url' => $this->qr_code_url,
            'status' => $this->status,
            'price' => (float) $this->price,
            'currency' => 'NGN',
            'plan' => $this->whenLoaded('plan', fn () => $this->plan ? new EsimPlanResource($this->plan) : null),
            'activated_at' => $this->activated_at?->toIso8601String(),
            'expires_at' => $this->expires_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
