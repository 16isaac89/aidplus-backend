<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Claim;

class ServiceHistoryController extends Controller
{
    public function index()
    {
        $claims = Claim::visibleTo(auth()->user())->with('serviceProvider')->latest('service_date')->paginate(20);

        return view('clients.service-history', compact('claims'));
    }
}
