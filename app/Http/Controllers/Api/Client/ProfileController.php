<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Area;
use Illuminate\Http\JsonResponse;

class ProfileController extends ApiController
{
    public function show(): JsonResponse
    {
        return $this->success(new ClientResource(request()->user()->client()->with(['broker', 'zone', 'area'])->firstOrFail()), 'Client profile.');
    }

    public function update(UpdateClientRequest $request): JsonResponse
    {
        $client = $request->user()->client;
        $payload = $request->validated();
        $payload['district'] = Area::find($payload['area_id'] ?? null)?->name ?? ($payload['district'] ?? null);
        $client->update($payload + ['broker_id' => $client->broker_id, 'updated_by' => $request->user()->id]);

        return $this->success(new ClientResource($client->fresh(['broker', 'zone', 'area'])), 'Client profile updated successfully.');
    }
}
