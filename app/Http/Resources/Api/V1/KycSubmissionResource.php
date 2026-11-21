<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class KycSubmissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'id_type' => $this->id_type,
            'id_number' => $this->id_number,
            'address' => $this->address,
            'document_url' => $this->document_path ? Storage::disk('public')->url($this->document_path) : null,
            'status' => $this->status,
            'admin_notes' => $this->admin_notes,
            'rejection_reasons' => $this->rejection_reasons,
            'submitted_at' => $this->submitted_at?->toIso8601String(),
            'reviewed_at' => $this->reviewed_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
