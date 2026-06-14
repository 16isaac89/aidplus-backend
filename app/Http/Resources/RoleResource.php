<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $scopeType = match (true) {
            ! empty($this->service_provider_id) => 'service_provider',
            ! empty($this->broker_id) => 'broker',
            ! empty($this->client_id) => 'client',
            default => 'admin',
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
            'title' => $this->title,
            'module' => $this->module ?: 'admin',
            'scope_type' => $scopeType,
            'scope_id' => $scopeUuid,
            'scope_uuid' => $scopeUuid,
            'scope_name' => match ($scopeType) {
                'service_provider' => $this->serviceProvider?->name,
                'broker' => $this->broker?->display_name,
                'client' => $this->client?->display_name,
                default => 'Global admin',
            },
            'permissions' => $this->whenLoaded('permissions', fn () => $this->permissions->map(fn ($permission) => ['id' => $permission->id, 'title' => $permission->title])),
        ];
    }
}
