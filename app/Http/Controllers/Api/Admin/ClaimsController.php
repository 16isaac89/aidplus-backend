<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Claims\ApproveClaimRequest;
use App\Http\Requests\Api\Claims\ClaimAttachmentUploadRequest;
use App\Http\Requests\Api\Claims\RejectClaimRequest;
use App\Http\Requests\Api\Claims\ReviewClaimRequest;
use App\Http\Requests\Api\Claims\StoreClaimRequest;
use App\Http\Requests\Api\Claims\UpdateClaimRequest;
use App\Http\Resources\ClaimAttachmentResource;
use App\Http\Resources\ClaimResource;
use App\Http\Resources\ClaimStatusHistoryResource;
use App\Models\Claim;
use App\Models\ClaimAttachment;
use App\Services\Claims\ClaimWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClaimsController extends ApiController
{
    public function __construct(private readonly ClaimWorkflowService $workflowService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('claim_access');

        $claims = Claim::with(['serviceProvider', 'client', 'broker'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('service_provider_id'), fn ($query) => $query->where('service_provider_id', $request->integer('service_provider_id')))
            ->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->integer('client_id')))
            ->when($request->filled('broker_id'), fn ($query) => $query->where('broker_id', $request->integer('broker_id')))
            ->latest()
            ->paginate();

        return $this->paginated($claims, ClaimResource::collection($claims), 'Claims list.');
    }

    public function store(StoreClaimRequest $request): JsonResponse
    {
        Gate::authorize('claim_create');

        $claim = $this->workflowService->create($request->validated(), $request->user());

        return $this->success(new ClaimResource($claim->load(['serviceProvider', 'client', 'broker'])), 'Claim created successfully.', 201);
    }

    public function show(Claim $claim): JsonResponse
    {
        Gate::authorize('claim_show');

        return $this->success(new ClaimResource($claim->load(['serviceProvider', 'client', 'broker', 'attachments.uploadedBy', 'statusHistories.changedByUser'])), 'Claim details.');
    }

    public function update(UpdateClaimRequest $request, Claim $claim): JsonResponse
    {
        Gate::authorize('claim_edit');

        $claim = $this->workflowService->update($claim, $request->validated(), $request->user());

        return $this->success(new ClaimResource($claim->load(['serviceProvider', 'client', 'broker'])), 'Claim updated successfully.');
    }

    public function destroy(Claim $claim): JsonResponse
    {
        Gate::authorize('claim_delete');
        $claim->delete();

        return $this->success(null, 'Claim deleted successfully.');
    }

    public function review(ReviewClaimRequest $request, Claim $claim): JsonResponse
    {
        Gate::authorize('claim_review');

        $claim = $this->workflowService->review($claim, $request->user(), $request->validated('review_notes'));

        return $this->success(new ClaimResource($claim), 'Claim moved to under review.');
    }

    public function approve(ApproveClaimRequest $request, Claim $claim): JsonResponse
    {
        Gate::authorize('claim_approve');

        $claim = $this->workflowService->approve($claim, $request->user(), (float) $request->validated('amount_approved'), $request->validated('review_notes'));

        return $this->success(new ClaimResource($claim), 'Claim approved successfully.');
    }

    public function partialApprove(ApproveClaimRequest $request, Claim $claim): JsonResponse
    {
        Gate::authorize('claim_approve');

        $claim = $this->workflowService->partialApprove($claim, $request->user(), (float) $request->validated('amount_approved'), (string) ($request->validated('review_notes') ?? ''));

        return $this->success(new ClaimResource($claim), 'Claim partially approved successfully.');
    }

    public function reject(RejectClaimRequest $request, Claim $claim): JsonResponse
    {
        Gate::authorize('claim_reject');

        $claim = $this->workflowService->reject($claim, $request->user(), $request->validated('rejection_reason'), $request->validated('review_notes'));

        return $this->success(new ClaimResource($claim), 'Claim rejected successfully.');
    }

    public function markPaid(Claim $claim): JsonResponse
    {
        Gate::authorize('claim_mark_paid');

        $claim = $this->workflowService->markPaid($claim, request()->user());

        return $this->success(new ClaimResource($claim), 'Claim marked as paid successfully.');
    }

    public function attachments(Claim $claim): JsonResponse
    {
        Gate::authorize('claim_show');

        return $this->success(ClaimAttachmentResource::collection($claim->attachments()->with('uploadedBy')->latest()->get()), 'Claim attachments.');
    }

    public function storeAttachment(ClaimAttachmentUploadRequest $request, Claim $claim): JsonResponse
    {
        Gate::authorize('claim_upload_attachment');

        $attachment = $this->workflowService->storeAttachment($claim, $request->file('file'), $request->validated('attachment_type'), $request->user());

        return $this->success(new ClaimAttachmentResource($attachment->load('uploadedBy')), 'Attachment uploaded successfully.', 201);
    }

    public function destroyAttachment(Claim $claim, ClaimAttachment $attachment): JsonResponse
    {
        Gate::authorize('claim_delete_attachment');
        abort_unless($attachment->claim_id === $claim->id, 404);

        $this->workflowService->deleteAttachment($attachment);

        return $this->success(null, 'Attachment deleted successfully.');
    }

    public function timeline(Claim $claim): JsonResponse
    {
        Gate::authorize('claim_show');

        return $this->success(ClaimStatusHistoryResource::collection($claim->statusHistories()->with('changedByUser')->get()), 'Claim timeline.');
    }
}
