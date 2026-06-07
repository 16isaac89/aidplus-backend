<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $claims = Claim::visibleTo(auth()->user());

        $stats = [
            'claims_by_status' => Claim::visibleTo(auth()->user())->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'recent_claims' => $claims->with(['serviceProvider', 'broker'])->latest()->take(10)->get(),
            'client' => auth()->user()->client()->with('broker')->first(),
        ];

        return view('clients.dashboard', compact('stats'));
    }
}
