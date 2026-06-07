<?php

namespace App\Http\Controllers\Broker;

use App\Http\Controllers\Controller;
use App\Models\Claim;

class ClaimsController extends Controller
{
    public function index()
    {
        $claims = Claim::visibleTo(auth()->user())->with(['client', 'serviceProvider'])->latest()->paginate(15);

        return view('brokers.claims', compact('claims'));
    }

    public function show(Claim $claim)
    {
        $this->authorize('view', $claim);
        $claim->load(['client', 'serviceProvider', 'attachments.uploadedBy', 'statusHistories.changedByUser']);

        return view('brokers.claim-show', compact('claim'));
    }
}
