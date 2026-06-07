<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Organizations\UpdateBrokerRequest;

class ProfileController extends Controller
{
    public function show()
    {
        $broker = auth()->user()->broker()->withCount(['clients', 'claims'])->firstOrFail();

        return view('brokers.profile', compact('broker'));
    }

    public function update(UpdateBrokerRequest $request)
    {
        $broker = $request->user()->broker;
        $broker->update($request->validated() + ['updated_by' => $request->user()->id]);

        return back()->with('message', 'Profile updated successfully.');
    }
}
