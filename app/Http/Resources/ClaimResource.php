<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClaimResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'uuid' => $this->uuid,
            'internal_id' => $this->id,
            'claim_number' => $this->claim_number,
            'service_provider_id' => $this->service_provider_id,
            'client_id' => $this->client_id,
            'broker_id' => $this->broker_id,
            'service_provider_uuid' => $this->serviceProvider?->uuid,
            'client_uuid' => $this->client?->uuid,
            'broker_uuid' => $this->broker?->uuid,
            'service_date' => $this->service_date,
            'claim_date' => $this->claim_date,
            'service_description' => $this->service_description,
            'diagnosis_notes' => $this->diagnosis,
            'amount_claimed' => $this->amount_claimed,
            'amount_approved' => $this->amount_approved,
            'status' => $this->status,
            'rejection_reason' => $this->rejection_reason,
            'review_notes' => $this->review_notes,
            'submitted_at' => $this->submitted_at,
            'reviewed_at' => $this->reviewed_at,
            'approved_at' => $this->approved_at,
            'paid_at' => $this->paid_at,
            'service_provider' => new ServiceProviderResource($this->whenLoaded('serviceProvider')),
            'client' => new ClientResource($this->whenLoaded('client')),
            'broker' => new BrokerResource($this->whenLoaded('broker')),
            'attachments' => ClaimAttachmentResource::collection($this->whenLoaded('attachments')),
            'timeline' => ClaimStatusHistoryResource::collection($this->whenLoaded('statusHistories')),
            'created_at' => $this->created_at,
        ];
    }
}
