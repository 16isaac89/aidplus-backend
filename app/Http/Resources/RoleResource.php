<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'permissions' => $this->whenLoaded('permissions', fn () => $this->permissions->map(fn ($permission) => ['id' => $permission->id, 'title' => $permission->title])),
        ];
    }
}
