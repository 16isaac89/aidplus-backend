<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;
use App\Models\Area;
use App\Models\Zone;

class ProfileController extends Controller
{
    public function show()
    {
        $client = auth()->user()->client()->with(['broker', 'zone', 'area'])->firstOrFail();
        $zones = Zone::with(['areas' => fn ($query) => $query->orderBy('name')])->orderBy('name')->get();

        return view('clients.profile', compact('client', 'zones'));
    }

    public function update(UpdateClientRequest $request)
    {
        $client = $request->user()->client;
        $payload = $request->validated();
        $payload['district'] = Area::find($payload['area_id'] ?? null)?->name ?? ($payload['district'] ?? null);

        $client->update($payload + ['broker_id' => $client->broker_id, 'updated_by' => $request->user()->id]);

        return back()->with('message', 'Profile updated successfully.');
    }
}
