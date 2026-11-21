<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'type' => $this->type,
            'description' => $this->type,
            'status' => $this->status,
            'amount' => (float) $this->amount,
            'currency' => 'NGN',
            'channel' => $this->channel,
            'reference' => $this->reference,
            'recipient' => $this->customer,
            'email' => $this->email,
            'risk_score' => (int) ($this->risk_score ?? 0),
            'paid_at' => $this->paid_at,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'events' => $this->whenLoaded('events', fn () => TransactionEventResource::collection($this->events)->resolve()),
        ];
    }
}
