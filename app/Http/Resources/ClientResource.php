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
            'insurance_category_uuid' => $this->insuranceCategory?->uuid,
            'insurance_category_name' => $this->insuranceCategory?->name,
            'zone_uuid' => $this->zone?->uuid,
            'zone_name' => $this->zone?->name,
            'area_uuid' => $this->area?->uuid,
            'area_name' => $this->area?->name,
            'district' => $this->district,
            'city' => $this->city,
            'status' => $this->status,
            'notes' => $this->notes,
            'created_by_internal' => $this->created_by,
            'created_by_uuid' => $this->createdBy?->uuid,
            'created_by_name' => $this->createdBy?->name,
            'broker_uuid' => $this->whenLoaded('broker', fn () => $this->broker?->uuid),
            'broker' => $this->whenLoaded('broker', fn () => new BrokerResource($this->broker)),
            'zone' => [
                'id' => $this->zone?->uuid,
                'name' => $this->zone?->name,
            ],
            'area' => [
                'id' => $this->area?->uuid,
                'name' => $this->area?->name,
            ],
            'claims_count' => $this->whenCounted('claims'),
            'created_at' => $this->created_at,
        ];
    }
}
