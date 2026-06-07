<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Broker;
use App\Models\Claim;
use App\Models\Client;
use App\Models\ServiceProvider;

class HomeController extends Controller
{
    public function index()
    {
        $totalServiceProviders = ServiceProvider::count();
        $totalBrokers = Broker::count();
        $totalClients = Client::count();
        $totalClaims = Claim::count();
        $pendingClaims = Claim::whereIn('status', ['draft', 'submitted', 'under_review'])->count();
        $approvedClaims = Claim::whereIn('status', ['approved', 'partially_approved'])->count();
        $rejectedClaims = Claim::where('status', 'rejected')->count();
        $paidClaims = Claim::where('status', 'paid')->count();
        $totalAmountClaimed = Claim::sum('amount_claimed');
        $totalAmountApproved = Claim::sum('amount_approved');
        $totalAmountPaid = Claim::where('status', 'paid')->sum('amount_approved');
        $recentClaims = Claim::with(['serviceProvider', 'client'])->latest()->take(10)->get();

        return view('home', compact(
            'totalServiceProviders',
            'totalBrokers',
            'totalClients',
            'totalClaims',
            'pendingClaims',
            'approvedClaims',
            'rejectedClaims',
            'paidClaims',
            'totalAmountClaimed',
            'totalAmountApproved',
            'totalAmountPaid',
            'recentClaims'
        ));
    }

    public function reports()
    {
        $claims = Claim::with(['serviceProvider', 'client', 'broker'])->latest()->paginate(20);
        $providers = ServiceProvider::withCount('claims')->latest()->take(8)->get();
        $brokers = Broker::withCount('claims')->latest()->take(8)->get();
        $clients = Client::withCount('claims')->latest()->take(8)->get();

        return view('admin.reports.index', compact('claims', 'providers', 'brokers', 'clients'));
    }
}
