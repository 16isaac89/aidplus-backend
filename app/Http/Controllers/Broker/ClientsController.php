<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Organizations\StoreClientRequest;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Models\Area;
use App\Models\Client;
use App\Models\Zone;

class ClientsController extends Controller
{
    public function index()
    {
        $clients = Client::visibleTo(auth()->user())->with('zone')->withCount('claims')->latest()->paginate(15);
        $zones = Zone::with(['areas' => fn ($query) => $query->orderBy('name')])->orderBy('name')->get();

        return view('brokers.clients', compact('clients', 'zones'));
    }

    public function store(StoreClientRequest $request)
    {
        $payload = $request->validated();
        $payload['district'] = Area::find($payload['area_id'] ?? null)?->name ?? ($payload['district'] ?? null);

        Client::create($payload + ['broker_id' => $request->user()->broker_id, 'created_by' => $request->user()->id]);

        return back()->with('message', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        $this->authorize('view', $client);
        $client->load(['broker', 'zone', 'area', 'claims.serviceProvider']);
        $zones = Zone::with(['areas' => fn ($query) => $query->orderBy('name')])->orderBy('name')->get();

        return view('brokers.client-show', compact('client', 'zones'));
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $this->authorize('update', $client);
        $payload = $request->validated();
        $payload['district'] = Area::find($payload['area_id'] ?? null)?->name ?? ($payload['district'] ?? null);

        $client->update($payload + ['broker_id' => $request->user()->broker_id, 'updated_by' => $request->user()->id]);

        return back()->with('message', 'Client updated successfully.');
    }
}
