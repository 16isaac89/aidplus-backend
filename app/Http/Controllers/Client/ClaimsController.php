<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Claim;

class ClaimsController extends Controller
{
    public function index()
    {
        $claims = Claim::visibleTo(auth()->user())->with(['serviceProvider', 'broker'])->latest()->paginate(15);

        return view('clients.claims', compact('claims'));
    }

    public function show(Claim $claim)
    {
        $this->authorize('view', $claim);
        $claim->load(['serviceProvider', 'broker', 'attachments.uploadedBy', 'statusHistories.changedByUser']);

        return view('clients.claim-show', compact('claim'));
    }
}
