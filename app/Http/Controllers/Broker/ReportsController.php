<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use App\Models\Client;

class ReportsController extends Controller
{
    public function index()
    {
        $clients = Client::visibleTo(auth()->user())->withCount('claims')->paginate(10);
        $claims = Claim::visibleTo(auth()->user())->with(['client', 'serviceProvider'])->paginate(10);

        return view('brokers.reports', compact('clients', 'claims'));
    }
}
