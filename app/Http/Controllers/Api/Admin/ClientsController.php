<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\StoreClientRequest;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class ClientsController extends ApiController
{
    public function index(): JsonResponse
    {
        Gate::authorize('client_access');

        $clients = Client::with(['broker'])->withCount('claims')->latest()->paginate();

        return $this->paginated($clients, ClientResource::collection($clients), 'Clients list.');
    }

    public function store(StoreClientRequest $request): JsonResponse
    {
        Gate::authorize('client_create');

        $client = Client::create($request->validated() + ['created_by' => $request->user()->id]);

        return $this->success(new ClientResource($client->load('broker')), 'Client created successfully.', 201);
    }

    public function show(Client $client): JsonResponse
    {
        Gate::authorize('client_show');

        return $this->success(new ClientResource($client->load('broker')->loadCount('claims')), 'Client details.');
    }

    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        Gate::authorize('client_edit');

        $client->update($request->validated() + ['updated_by' => $request->user()->id]);

        return $this->success(new ClientResource($client->fresh('broker')), 'Client updated successfully.');
    }

    public function destroy(Client $client): JsonResponse
    {
        Gate::authorize('client_delete');
        $client->delete();

        return $this->success(null, 'Client deleted successfully.');
    }
}
