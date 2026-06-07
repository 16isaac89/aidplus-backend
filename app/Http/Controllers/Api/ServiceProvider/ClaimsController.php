<?php

namespace App\Http\Controllers\Api\ServiceProvider;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Claims\ClaimAttachmentUploadRequest;
use App\Http\Requests\Api\Claims\StoreClaimRequest;
use App\Http\Requests\Api\Claims\UpdateClaimRequest;
use App\Http\Resources\ClaimAttachmentResource;
use App\Http\Resources\ClaimResource;
use App\Http\Resources\ClaimStatusHistoryResource;
use App\Models\Claim;
use App\Models\ClaimAttachment;
use App\Services\Claims\ClaimWorkflowService;
use Illuminate\Http\JsonResponse;

class ClaimsController extends ApiController
{
    public function __construct(private readonly ClaimWorkflowService $workflowService)
    {
    }

    public function index(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->with(['client', 'broker'])->latest()->paginate();

        return $this->paginated($claims, ClaimResource::collection($claims), 'Claims list.');
    }

    public function store(StoreClaimRequest $request): JsonResponse
    {
        $claim = $this->workflowService->create($request->validated() + ['service_provider_id' => $request->user()->service_provider_id], $request->user());

        return $this->success(new ClaimResource($claim->load(['client', 'broker'])), 'Claim created successfully.', 201);
    }

    public function show(Claim $claim): JsonResponse
    {
        $this->authorize('view', $claim);

        return $this->success(new ClaimResource($claim->load(['client', 'broker', 'attachments.uploadedBy', 'statusHistories.changedByUser'])), 'Claim details.');
    }

    public function update(UpdateClaimRequest $request, Claim $claim): JsonResponse
    {
        $this->authorize('update', $claim);
        $claim = $this->workflowService->update($claim, $request->validated(), $request->user());

        return $this->success(new ClaimResource($claim->load(['client', 'broker'])), 'Claim updated successfully.');
    }

    public function destroy(Claim $claim): JsonResponse
    {
        $this->authorize('delete', $claim);
        $claim->delete();

        return $this->success(null, 'Claim deleted successfully.');
    }

    public function submit(Claim $claim): JsonResponse
    {
        $this->authorize('submit', $claim);
        $claim = $this->workflowService->submit($claim, request()->user());

        return $this->success(new ClaimResource($claim), 'Claim submitted successfully.');
    }

    public function attachments(Claim $claim): JsonResponse
    {
        $this->authorize('view', $claim);

        return $this->success(ClaimAttachmentResource::collection($claim->attachments()->with('uploadedBy')->latest()->get()), 'Claim attachments.');
    }

    public function storeAttachment(ClaimAttachmentUploadRequest $request, Claim $claim): JsonResponse
    {
        $this->authorize('update', $claim);

        $attachment = $this->workflowService->storeAttachment($claim, $request->file('file'), $request->validated('attachment_type'), $request->user());

        return $this->success(new ClaimAttachmentResource($attachment->load('uploadedBy')), 'Attachment uploaded successfully.', 201);
    }

    public function destroyAttachment(Claim $claim, ClaimAttachment $attachment): JsonResponse
    {
        $this->authorize('update', $claim);
        abort_unless($attachment->claim_id === $claim->id, 404);
        $this->workflowService->deleteAttachment($attachment);

        return $this->success(null, 'Attachment deleted successfully.');
    }

    public function timeline(Claim $claim): JsonResponse
    {
        $this->authorize('view', $claim);

        return $this->success(ClaimStatusHistoryResource::collection($claim->statusHistories()->with('changedByUser')->get()), 'Claim timeline.');
    }
}
