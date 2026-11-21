<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EsimPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'provider' => $this->provider,
            'code' => $this->code,
            'name' => $this->name,
            'country' => $this->country,
            'region' => $this->region,
            'data_mb' => (int) $this->data_mb,
            'data_label' => $this->data_mb >= 1024
                ? rtrim(rtrim(number_format($this->data_mb / 1024, 1), '0'), '.').' GB'
                : $this->data_mb.' MB',
            'voice_minutes' => (int) $this->voice_minutes,
            'sms_count' => (int) $this->sms_count,
            'validity_days' => (int) $this->validity_days,
            'price' => (float) $this->price,
            'currency' => 'NGN',
            'active' => (bool) $this->active,
        ];
    }
}
