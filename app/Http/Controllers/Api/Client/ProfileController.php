<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use Illuminate\Http\JsonResponse;

class ProfileController extends ApiController
{
    public function show(): JsonResponse
    {
        return $this->success(new ClientResource(request()->user()->client()->with('broker')->firstOrFail()), 'Client profile.');
    }

    public function update(UpdateClientRequest $request): JsonResponse
    {
        $client = $request->user()->client;
        $client->update($request->validated() + ['broker_id' => $client->broker_id, 'updated_by' => $request->user()->id]);

        return $this->success(new ClientResource($client->fresh('broker')), 'Client profile updated successfully.');
    }
}
