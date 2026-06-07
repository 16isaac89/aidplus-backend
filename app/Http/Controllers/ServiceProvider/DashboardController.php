<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Models\Claim;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $claims = Claim::visibleTo(auth()->user());

        $stats = [
            'claims_submitted' => $claims->count(),
            'total_claimed' => (float) $claims->sum('amount_claimed'),
            'total_approved' => (float) $claims->sum('amount_approved'),
            'total_paid' => (float) $claims->where('status', 'paid')->sum('amount_approved'),
            'claims_by_status' => Claim::visibleTo(auth()->user())->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'recent_claims' => Claim::visibleTo(auth()->user())->with(['client', 'broker'])->latest()->take(10)->get(),
        ];

        return view('service-providers.dashboard', compact('stats'));
    }
}
