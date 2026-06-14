<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentTransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'uuid' => $this->uuid,
            'internal_id' => $this->id,
            'reference_number' => $this->reference_number,
            'client_uuid' => $this->client?->uuid,
            'client_name' => $this->client?->display_name,
            'client' => $this->whenLoaded('client', fn () => new ClientResource($this->client)),
            'insurance_category_uuid' => $this->insuranceCategory?->uuid,
            'insurance_category_name' => $this->insuranceCategory?->name,
            'payment_method' => $this->payment_method,
            'amount' => (float) $this->amount,
            'currency' => $this->currency,
            'phone_number' => $this->phone_number,
            'status' => $this->status,
            'transaction_reference' => $this->transaction_reference,
            'provider_reference' => $this->provider_reference,
            'notes' => $this->notes,
            'failure_reason' => $this->failure_reason,
            'paid_at' => $this->paid_at,
            'created_at' => $this->created_at,
            'created_by' => $this->createdBy?->name,
            'updated_by' => $this->updatedBy?->name,
        ];
    }
}
