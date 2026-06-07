<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $brokerId = auth()->user()->broker_id;
        $stats = [
            'total_clients' => Client::where('broker_id', $brokerId)->count(),
            'active_clients' => Client::where('broker_id', $brokerId)->where('status', 'active')->count(),
            'claims_by_status' => Claim::where('broker_id', $brokerId)->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'recent_clients' => Client::where('broker_id', $brokerId)->latest()->take(8)->get(),
            'recent_claims' => Claim::visibleTo(auth()->user())->with(['client', 'serviceProvider'])->latest()->take(8)->get(),
        ];

        return view('brokers.dashboard', compact('stats'));
    }
}
