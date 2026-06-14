<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrokerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'uuid' => $this->uuid,
            'internal_id' => $this->id,
            'broker_type' => $this->broker_type,
            'name' => $this->name,
            'company_name' => $this->company_name,
            'registration_number' => $this->registration_number,
            'national_id' => $this->national_id,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'district' => $this->district,
            'city' => $this->city,
            'status' => $this->status,
            'notes' => $this->notes,
            'clients_count' => $this->whenCounted('clients'),
            'clients' => ClientResource::collection($this->whenLoaded('clients')),
            'created_at' => $this->created_at,
        ];
    }
}
