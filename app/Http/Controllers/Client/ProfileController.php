<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Organizations\UpdateClientRequest;

class ProfileController extends Controller
{
    public function show()
    {
        $client = auth()->user()->client()->with('broker')->firstOrFail();

        return view('clients.profile', compact('client'));
    }

    public function update(UpdateClientRequest $request)
    {
        $client = $request->user()->client;
        $client->update($request->validated() + ['broker_id' => $client->broker_id, 'updated_by' => $request->user()->id]);

        return back()->with('message', 'Profile updated successfully.');
    }
}
