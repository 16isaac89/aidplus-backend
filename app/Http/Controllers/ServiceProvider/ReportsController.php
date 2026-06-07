<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Models\Claim;

class ReportsController extends Controller
{
    public function index()
    {
        $claims = Claim::visibleTo(auth()->user())->with(['client', 'broker'])->latest()->paginate(20);
        $paidClaims = Claim::visibleTo(auth()->user())->where('status', 'paid')->sum('amount_approved');

        return view('service-providers.reports', compact('claims', 'paidClaims'));
    }
}
