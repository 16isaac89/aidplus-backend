<?php

namespace App\Services\Claims;

use App\Models\Claim;
use App\Models\ClaimAttachment;
use App\Models\ClaimStatusHistory;
use App\Models\Client;
use App\Models\User;
use App\Services\ServiceProviders\ServiceProviderWalletService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ClaimWorkflowService
{
    public function __construct(private readonly ServiceProviderWalletService $walletService)
    {
    }

    public function create(array $data, User $actor): Claim
    {
        return DB::transaction(function () use ($data, $actor) {
            $client = Client::findOrFail($data['client_id']);

            $claim = Claim::create([
                'claim_number' => Claim::generateClaimNumber(),
                'service_provider_id' => $data['service_provider_id'] ?? $actor->service_provider_id,
                'client_id' => $client->id,
                'broker_id' => $data['broker_id'] ?? $client->broker_id,
                'service_date' => $data['service_date'],
                'claim_date' => $data['claim_date'],
                'service_description' => $data['service_description'],
                'diagnosis' => $data['diagnosis_notes'] ?? null,
                'amount_claimed' => $data['amount_claimed'],
                'status' => 'draft',
                'created_by' => $actor->id,
            ]);

            $this->recordHistory($claim, null, 'draft', 'Claim created', $actor);

            return $claim->refresh();
        });
    }

    public function update(Claim $claim, array $data, User $actor): Claim
    {
        if (! in_array($claim->status, ['draft', 'rejected'], true)) {
            throw ValidationException::withMessages(['status' => ['Only draft or rejected claims can be edited.']]);
        }

        return DB::transaction(function () use ($claim, $data, $actor) {
            $client = Client::findOrFail($data['client_id']);

            $claim->update([
                'client_id' => $client->id,
                'broker_id' => $data['broker_id'] ?? $client->broker_id,
                'service_date' => $data['service_date'],
                'claim_date' => $data['claim_date'],
                'service_description' => $data['service_description'],
                'diagnosis' => $data['diagnosis_notes'] ?? null,
                'amount_claimed' => $data['amount_claimed'],
                'updated_by' => $actor->id,
            ]);

            return $claim->refresh();
        });
    }

    public function submit(Claim $claim, User $actor): Claim
    {
        return $this->transition($claim, 'draft', 'submitted', 'Claim submitted for review', $actor, [
            'submitted_at' => now(),
            'submitted_by' => $actor->id,
        ]);
    }

    public function review(Claim $claim, User $actor, ?string $reviewNotes = null): Claim
    {
        return $this->transition($claim, ['submitted'], 'under_review', $reviewNotes ?: 'Claim is under review', $actor, [
            'reviewed_at' => now(),
            'reviewed_by' => $actor->id,
            'review_notes' => $reviewNotes,
        ]);
    }

    public function approve(Claim $claim, User $actor, float $amountApproved, ?string $reviewNotes = null): Claim
    {
        return $this->transition($claim, ['submitted', 'under_review'], 'approved', $reviewNotes ?: 'Claim approved', $actor, [
            'amount_approved' => $amountApproved,
            'review_notes' => $reviewNotes,
            'approved_at' => now(),
            'approved_by' => $actor->id,
        ]);
    }

    public function partialApprove(Claim $claim, User $actor, float $amountApproved, string $reviewNotes): Claim
    {
        if ($reviewNotes === '') {
            throw ValidationException::withMessages(['review_notes' => ['Review notes are required for partial approvals.']]);
        }

        return $this->transition($claim, ['submitted', 'under_review'], 'partially_approved', $reviewNotes, $actor, [
            'amount_approved' => $amountApproved,
            'review_notes' => $reviewNotes,
            'approved_at' => now(),
            'approved_by' => $actor->id,
        ]);
    }

    public function reject(Claim $claim, User $actor, string $reason, ?string $reviewNotes = null): Claim
    {
        return $this->transition($claim, ['submitted', 'under_review'], 'rejected', $reason, $actor, [
            'rejection_reason' => $reason,
            'review_notes' => $reviewNotes,
            'reviewed_at' => now(),
            'reviewed_by' => $actor->id,
        ]);
    }

    public function markPaid(Claim $claim, User $actor): Claim
    {
        return DB::transaction(function () use ($claim, $actor) {
            $paidClaim = $this->transition($claim, ['approved', 'partially_approved'], 'paid', 'Claim marked as paid', $actor, [
                'paid_at' => now(),
                'paid_by' => $actor->id,
            ]);

            $this->walletService->creditClaim($paidClaim, $actor);

            return $paidClaim;
        });
    }

    public function storeAttachment(Claim $claim, UploadedFile $file, string $attachmentType, User $actor): ClaimAttachment
    {
        return DB::transaction(function () use ($claim, $file, $attachmentType, $actor) {
            $fileName = (string) str()->uuid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('claims/'.$claim->id, $fileName, 'private');

            return ClaimAttachment::create([
                'claim_id' => $claim->id,
                'file_name' => $fileName,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'attachment_type' => $attachmentType,
                'uploaded_by' => $actor->id,
            ]);
        });
    }

    public function deleteAttachment(ClaimAttachment $attachment): void
    {
        DB::transaction(function () use ($attachment) {
            Storage::disk('private')->delete($attachment->file_path);
            $attachment->delete();
        });
    }

    protected function transition(Claim $claim, array|string $allowedFrom, string $to, string $notes, User $actor, array $payload = []): Claim
    {
        $allowed = (array) $allowedFrom;

        if (! in_array($claim->status, $allowed, true)) {
            throw ValidationException::withMessages(['status' => ['This claim cannot move to '.$to.' from '.$claim->status.'.']]);
        }

        return DB::transaction(function () use ($claim, $to, $notes, $actor, $payload) {
            $oldStatus = $claim->status;

            $claim->update(array_merge($payload, [
                'status' => $to,
                'updated_by' => $actor->id,
            ]));

            $this->recordHistory($claim, $oldStatus, $to, $notes, $actor);

            return $claim->refresh();
        });
    }

    protected function recordHistory(Claim $claim, ?string $oldStatus, string $newStatus, string $notes, User $actor): void
    {
        ClaimStatusHistory::create([
            'claim_id' => $claim->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $notes,
            'changed_by' => $actor->id,
        ]);
    }
}
