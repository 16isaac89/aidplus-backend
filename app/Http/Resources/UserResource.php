<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $scopeType = match (true) {
            ! empty($this->service_provider_id) => 'service_provider',
            ! empty($this->broker_id) => 'broker',
            ! empty($this->client_id) => 'client',
            default => 'admin',
        };

        $scopeName = match ($scopeType) {
            'service_provider' => $this->serviceProvider?->name,
            'broker' => $this->broker?->display_name,
            'client' => $this->client?->display_name,
            default => 'Global admin',
        };

        $scopeUuid = match ($scopeType) {
            'service_provider' => $this->serviceProvider?->uuid,
            'broker' => $this->broker?->uuid,
            'client' => $this->client?->uuid,
            default => null,
        };

        return [
            'id' => $this->uuid,
            'uuid' => $this->uuid,
            'internal_id' => $this->id,
            'name' => $this->name,
            'second_name' => $this->second_name,
            'email' => $this->email,
            'username' => $this->username,
            'phonenumber' => $this->phonenumber,
            'phone' => $this->phonenumber,
            'status' => $this->status,
            'user_type' => $this->user_type,
            'scope_type' => $scopeType,
            'scope_name' => $scopeName,
            'scope_uuid' => $scopeUuid,
            'primary_role' => $this->whenLoaded('roles', fn () => optional($this->roles->first())->title),
            'roles' => $this->whenLoaded('roles', fn () => $this->roles->map(fn ($role) => ['id' => $role->uuid, 'uuid' => $role->uuid, 'internal_id' => $role->id, 'title' => $role->title])),
            'service_provider_id' => $this->service_provider_id,
            'broker_id' => $this->broker_id,
            'client_id' => $this->client_id,
            'service_provider_uuid' => $this->serviceProvider?->uuid,
            'broker_uuid' => $this->broker?->uuid,
            'client_uuid' => $this->client?->uuid,
            'service_provider_name' => $this->serviceProvider?->name,
            'broker_name' => $this->broker?->display_name,
            'client_name' => $this->client?->display_name,
            'created_at' => $this->created_at,
        ];
    }
}
