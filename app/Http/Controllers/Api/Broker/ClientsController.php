<?php

namespace App\Http\Controllers\Api\Broker;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\StoreClientRequest;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\JsonResponse;

class ClientsController extends ApiController
{
    public function index(): JsonResponse
    {
        $clients = Client::visibleTo(request()->user())->with('broker')->withCount('claims')->latest()->paginate();

        return $this->paginated($clients, ClientResource::collection($clients), 'Clients list.');
    }

    public function store(StoreClientRequest $request): JsonResponse
    {
        $client = Client::create($request->validated() + [
            'broker_id' => $request->user()->broker_id,
            'created_by' => $request->user()->id,
        ]);

        return $this->success(new ClientResource($client->load('broker')), 'Client created successfully.', 201);
    }

    public function show(Client $client): JsonResponse
    {
        $this->authorize('view', $client);

        return $this->success(new ClientResource($client->load('broker')->loadCount('claims')), 'Client details.');
    }

    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        $this->authorize('update', $client);
        $client->update($request->validated() + ['broker_id' => $request->user()->broker_id, 'updated_by' => $request->user()->id]);

        return $this->success(new ClientResource($client->fresh('broker')), 'Client updated successfully.');
    }

    public function destroy(Client $client): JsonResponse
    {
        $this->authorize('delete', $client);
        $client->delete();

        return $this->success(null, 'Client deleted successfully.');
    }
}
