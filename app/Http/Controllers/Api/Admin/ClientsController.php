<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\StoreClientRequest;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Area;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class ClientsController extends ApiController
{
    public function index(): JsonResponse
    {
        Gate::authorize('client_access');

        $clients = Client::with(['insuranceCategory', 'zone', 'area', 'createdBy'])->withCount('claims')->latest()->paginate();

        return $this->paginated($clients, ClientResource::collection($clients), 'Clients list.');
    }

    public function store(StoreClientRequest $request): JsonResponse
    {
        Gate::authorize('client_create');

        $payload = $request->validated();
        unset($payload['broker_id']);
        $payload['district'] = Area::find($payload['area_id'] ?? null)?->name ?? ($payload['district'] ?? null);
        $client = Client::create($payload + ['created_by' => $request->user()->id]);

        return $this->success(new ClientResource($client->load(['insuranceCategory', 'zone', 'area'])), 'Client created successfully.', 201);
    }

    public function show(Client $client): JsonResponse
    {
        Gate::authorize('client_show');

        return $this->success(new ClientResource($client->load(['insuranceCategory', 'zone', 'area', 'createdBy'])->loadCount('claims')), 'Client details.');
    }

    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        Gate::authorize('client_edit');

        $payload = $request->validated();
        unset($payload['broker_id']);
        $payload['district'] = Area::find($payload['area_id'] ?? null)?->name ?? ($payload['district'] ?? null);
        $client->update($payload + ['updated_by' => $request->user()->id]);

        return $this->success(new ClientResource($client->fresh(['insuranceCategory', 'zone', 'area', 'createdBy'])), 'Client updated successfully.');
    }

    public function destroy(Client $client): JsonResponse
    {
        Gate::authorize('client_delete');
        $client->delete();

        return $this->success(null, 'Client deleted successfully.');
    }
}
