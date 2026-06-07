<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Organizations\StoreClientRequest;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Models\Client;

class ClientsController extends Controller
{
    public function index()
    {
        $clients = Client::visibleTo(auth()->user())->withCount('claims')->latest()->paginate(15);

        return view('brokers.clients', compact('clients'));
    }

    public function store(StoreClientRequest $request)
    {
        Client::create($request->validated() + ['broker_id' => $request->user()->broker_id, 'created_by' => $request->user()->id]);

        return back()->with('message', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        $this->authorize('view', $client);
        $client->load(['broker', 'claims.serviceProvider']);

        return view('brokers.client-show', compact('client'));
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $this->authorize('update', $client);
        $client->update($request->validated() + ['broker_id' => $request->user()->broker_id, 'updated_by' => $request->user()->id]);

        return back()->with('message', 'Client updated successfully.');
    }
}
