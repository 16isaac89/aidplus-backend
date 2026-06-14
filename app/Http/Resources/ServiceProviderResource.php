<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceProviderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'uuid' => $this->uuid,
            'internal_id' => $this->id,
            'name' => $this->name,
            'provider_type' => $this->provider_type,
            'ownership_type' => $this->ownership_type,
            'registration_number' => $this->registration_number,
            'license_issuing_authority' => $this->license_issuing_authority,
            'has_practicing_license' => $this->hasPracticingLicense(),
            'practicing_license_name' => $this->practicing_license_original_name,
            'owner_qualifications' => $this->owner_qualifications ?? [],
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'district' => $this->district,
            'city' => $this->city,
            'status' => $this->status,
            'notes' => $this->notes,
            'created_by_internal' => $this->created_by,
            'created_by_uuid' => $this->createdBy?->uuid,
            'created_by_name' => $this->createdBy?->name,
            'users_count' => $this->whenCounted('users'),
            'claims_count' => $this->whenCounted('claims'),
            'created_at' => $this->created_at,
        ];
    }
}
