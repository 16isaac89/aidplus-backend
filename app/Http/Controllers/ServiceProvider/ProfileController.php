<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Organizations\UpdateServiceProviderRequest;

class ProfileController extends Controller
{
    public function show()
    {
        $provider = auth()->user()->serviceProvider()->withCount(['users', 'claims'])->firstOrFail();

        return view('service-providers.profile', compact('provider'));
    }

    public function update(UpdateServiceProviderRequest $request)
    {
        $provider = $request->user()->serviceProvider;
        $provider->update($request->validated() + ['updated_by' => $request->user()->id]);

        return back()->with('message', 'Profile updated successfully.');
    }
}
