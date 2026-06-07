<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Claims\ClaimAttachmentUploadRequest;
use App\Http\Requests\Api\Claims\StoreClaimRequest;
use App\Http\Requests\Api\Claims\UpdateClaimRequest;
use App\Models\Claim;
use App\Models\Client;
use App\Services\Claims\ClaimWorkflowService;

class ClaimsController extends Controller
{
    public function __construct(private readonly ClaimWorkflowService $workflowService)
    {
    }

    public function index()
    {
        $claims = Claim::visibleTo(auth()->user())->with(['client', 'broker'])->latest()->get();

        return view('service-providers.claims.index', compact('claims'));
    }

    public function create()
    {
        $clients = Client::visibleTo(auth()->user())->orderBy('first_name')->get();

        return view('service-providers.claims.create', compact('clients'));
    }

    public function store(StoreClaimRequest $request)
    {
        $claim = $this->workflowService->create($request->validated() + ['service_provider_id' => $request->user()->service_provider_id], $request->user());

        return redirect()->route('service-provider.claims.show', $claim)->with('message', 'Claim created successfully.');
    }

    public function show(Claim $claim)
    {
        $this->authorize('view', $claim);
        $claim->load(['client', 'broker', 'attachments.uploadedBy', 'statusHistories.changedByUser']);

        return view('service-providers.claims.show', compact('claim'));
    }

    public function update(UpdateClaimRequest $request, Claim $claim)
    {
        $this->authorize('update', $claim);
        $this->workflowService->update($claim, $request->validated(), $request->user());

        return back()->with('message', 'Claim updated successfully.');
    }

    public function submit(Claim $claim)
    {
        $this->authorize('submit', $claim);
        $this->workflowService->submit($claim, request()->user());

        return back()->with('message', 'Claim submitted successfully.');
    }

    public function uploadAttachment(ClaimAttachmentUploadRequest $request, Claim $claim)
    {
        $this->authorize('update', $claim);
        $this->workflowService->storeAttachment($claim, $request->file('file'), $request->validated('attachment_type'), $request->user());

        return back()->with('message', 'Attachment uploaded successfully.');
    }
}
