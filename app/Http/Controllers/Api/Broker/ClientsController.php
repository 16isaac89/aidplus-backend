<?php

namespace App\Http\Controllers\Api\Broker;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\StoreClientRequest;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Area;
use App\Models\Client;
use Illuminate\Http\JsonResponse;

class ClientsController extends ApiController
{
    public function index(): JsonResponse
    {
        $clients = Client::visibleTo(request()->user())->with(['broker', 'zone', 'area'])->withCount('claims')->latest()->paginate();

        return $this->paginated($clients, ClientResource::collection($clients), 'Clients list.');
    }

    public function store(StoreClientRequest $request): JsonResponse
    {
        $payload = $request->validated();
        $payload['district'] = Area::find($payload['area_id'] ?? null)?->name ?? ($payload['district'] ?? null);
        $client = Client::create($payload + [
            'broker_id' => $request->user()->broker_id,
            'created_by' => $request->user()->id,
        ]);

        return $this->success(new ClientResource($client->load(['broker', 'zone', 'area'])), 'Client created successfully.', 201);
    }

    public function show(Client $client): JsonResponse
    {
        $this->authorize('view', $client);

        return $this->success(new ClientResource($client->load(['broker', 'zone', 'area'])->loadCount('claims')), 'Client details.');
    }

    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        $this->authorize('update', $client);
        $payload = $request->validated();
        $payload['district'] = Area::find($payload['area_id'] ?? null)?->name ?? ($payload['district'] ?? null);
        $client->update($payload + ['broker_id' => $request->user()->broker_id, 'updated_by' => $request->user()->id]);

        return $this->success(new ClientResource($client->fresh(['broker', 'zone', 'area'])), 'Client updated successfully.');
    }

    public function destroy(Client $client): JsonResponse
    {
        $this->authorize('delete', $client);
        $client->delete();

        return $this->success(null, 'Client deleted successfully.');
    }
}
