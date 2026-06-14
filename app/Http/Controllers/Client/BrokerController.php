<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;

class BrokerController extends Controller
{
    public function show()
    {
        $client = auth()->user()->client()->with('broker.clients')->firstOrFail();

        return view('clients.broker', [
            'client' => $client,
            'broker' => $client->broker,
        ]);
    }
}
