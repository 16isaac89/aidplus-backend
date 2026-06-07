<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'uuid' => $this->uuid,
            'internal_id' => $this->id,
            'client_type' => $this->client_type,
            'display_name' => $this->display_name,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth,
            'national_id' => $this->national_id,
            'company_name' => $this->company_name,
            'registration_number' => $this->registration_number,
            'contact_person_name' => $this->contact_person_name,
            'contact_person_phone' => $this->contact_person_phone,
            'contact_person_email' => $this->contact_person_email,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'district' => $this->district,
            'city' => $this->city,
            'status' => $this->status,
            'notes' => $this->notes,
            'broker_uuid' => $this->broker?->uuid,
            'broker' => new BrokerResource($this->whenLoaded('broker')),
            'claims_count' => $this->whenCounted('claims'),
            'created_at' => $this->created_at,
        ];
    }
}
